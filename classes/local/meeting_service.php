<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace mod_googlemeet\local;

use mod_googlemeet\local\google\api;
use mod_googlemeet\local\google\api_exception;
use mod_googlemeet\local\google\system_client;

/**
 * Orchestrates the life cycle of a meeting in system account mode.
 *
 * @package     mod_googlemeet
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class meeting_service {

    /** @var api */
    protected $api;

    /**
     * Constructor.
     *
     * @param api|null $api Injected for tests.
     */
    public function __construct(?api $api = null) {
        $this->api = $api ?? new api();
    }

    /**
     * Create space, co-hosts and calendar event for a new activity (called from client::create_meeting_event()).
     *
     * Returns a Calendar event object shaped like the teacher-mode one (hangoutLink, htmlLink,
     * summary, creator->email) so googlemeet_add_instance() needs no special case, and sets on
     * $googlemeet: spacename, meetingcode, autorecord, syncparticipants and the transient
     * pendingmembers (saved after the insert by {@see self::save_members()}).
     *
     * @param \stdClass $googlemeet Form data (name, intro, course, eventdate, starthour, ...).
     * @return \stdClass Calendar event.
     */
    public function create_for_instance(\stdClass $googlemeet): \stdClass {
        global $USER;

        $googlemeet->autorecord = (int) self::flag($googlemeet, 'autorecord');
        $googlemeet->syncparticipants = (int) self::flag($googlemeet, 'syncparticipants');
        $context = \context_course::instance((int) $googlemeet->course);
        $timezone = \core_date::get_user_timezone($USER);

        $spacepayload = api::build_space_payload((bool) $googlemeet->autorecord, false, self::access_type());
        $space = $this->api->meet_create_space($spacepayload);

        $desired = $googlemeet->syncparticipants ? participants::get_desired($context) : [];
        $body = calendar_sync::build_event_body($googlemeet, $timezone);
        if (empty($body['recurrence'])) {
            unset($body['recurrence']);
        }
        $body = array_merge($body, self::extra_event_fields($googlemeet, $context, array_keys($desired)));
        $notify = (bool) get_config('googlemeet', 'sendinvites');

        // Plan A: Calendar event pointing to the space we created (keeps our config and co-hosts).
        $event = null;
        try {
            $event = $this->api->calendar_insert_event(array_merge($body,
                self::conference_for_space($space->meetingUri, $space->meetingCode)), $notify);
            if (($event->conferenceData->conferenceId ?? '') !== $space->meetingCode) {
                // Calendar accepted the event but attached another room: drop it and use plan B.
                $this->safe(function() use ($event) {
                    $this->api->calendar_delete_event($event->id, false);
                });
                $event = null;
            }
        } catch (api_exception $e) {
            debugging('mod_googlemeet: plan A (event linked to Meet space) failed, using plan B: ' .
                $e->getMessage(), DEBUG_DEVELOPER);
            $event = null;
        }

        // Plan B: let Calendar create the room, then configure it through the Meet API.
        if ($event === null) {
            $body['conferenceData'] = ['createRequest' => [
                'requestId' => 'mgm-' . random_string(20),
                'conferenceSolutionKey' => ['type' => 'hangoutsMeet'],
            ]];
            $event = $this->api->calendar_insert_event($body, $notify);
            $code = (string) ($event->conferenceData->conferenceId ?? '');
            $space = $this->api->meet_get_space($code);
            $this->api->meet_patch_space($space->name, $spacepayload,
                'config.accessType,config.moderation,config.artifactConfig.recordingConfig.autoRecordingGeneration');
        }

        $googlemeet->spacename = $space->name;
        $googlemeet->meetingcode = $space->meetingCode;
        $googlemeet->pendingmembers = $this->add_cohosts($space->name, $desired);

        if (empty($event->hangoutLink)) {
            $event->hangoutLink = $space->meetingUri;
        }
        if (empty($event->creator->email)) {
            $event->creator = (object) ['email' => system_client::get_account_email()];
        }
        return $event;
    }

    /**
     * Register co-hosts on the space; failures are left for the sync task to retry.
     *
     * @param string $spacename
     * @param array $desired [email => ['userid', 'role']]
     * @return array [email => ['userid', 'role', 'membername']]
     */
    protected function add_cohosts(string $spacename, array $desired): array {
        $members = [];
        foreach ($desired as $email => $info) {
            $membername = null;
            if ($info['role'] === participants::ROLE_COHOST) {
                $member = $this->safe(function() use ($spacename, $email) {
                    return $this->api->meet_create_member($spacename, $email, api::ROLE_COHOST);
                });
                $membername = $member->name ?? null;
                if ($membername === null) {
                    // Not stored as co-host, so the next sync tries again.
                    $info['role'] = participants::ROLE_ATTENDEE;
                }
            }
            $members[$email] = ['userid' => $info['userid'], 'role' => $info['role'], 'membername' => $membername];
        }
        return $members;
    }

    /**
     * Event fields added on top of calendar_sync::build_event_body().
     *
     * @param \stdClass $googlemeet
     * @param \context_course $context
     * @param string[] $emails Attendees.
     * @return array
     */
    public static function extra_event_fields(\stdClass $googlemeet, \context_course $context, array $emails): array {
        return [
            'description' => self::event_description($googlemeet, $context),
            'attendees' => api::build_attendees($emails),
            'guestsCanInviteOthers' => false,
            'guestsCanSeeOtherGuests' => false,
        ];
    }

    /**
     * conferenceData linking a Calendar event to an existing space (plan A).
     *
     * @param string $uri
     * @param string $code
     * @return array
     */
    public static function conference_for_space(string $uri, string $code): array {
        return [
            'location' => $uri,
            'conferenceData' => [
                'conferenceId' => $code,
                'conferenceSolution' => ['key' => ['type' => 'hangoutsMeet']],
                'entryPoints' => [[
                    'entryPointType' => 'video',
                    'uri' => $uri,
                    'label' => preg_replace('~^https?://~', '', $uri),
                ]],
            ],
        ];
    }

    /**
     * Meet access type from settings (OPEN, TRUSTED or RESTRICTED).
     *
     * @return string
     */
    public static function access_type(): string {
        $value = (string) get_config('googlemeet', 'accesstype');
        return in_array($value, ['OPEN', 'TRUSTED', 'RESTRICTED'], true) ? $value : 'TRUSTED';
    }

    /**
     * Bring Google attendees and co-hosts in line with the course.
     *
     * @param \stdClass $googlemeet Instance record (needs id, course, spacename, eventid, creatoremail).
     * @return array Diff applied (see {@see participants::diff()}).
     */
    public function sync_participants(\stdClass $googlemeet): array {
        global $DB;

        $context = \context_course::instance($googlemeet->course);
        $desired = participants::get_desired($context);

        $current = [];
        foreach ($DB->get_records('googlemeet_members', ['googlemeetid' => $googlemeet->id]) as $row) {
            $current[$row->email] = ['role' => $row->role, 'id' => $row->id, 'membername' => $row->membername];
        }
        $diff = participants::diff($desired, $current);
        if (!$diff['add'] && !$diff['remove'] && !$diff['change']) {
            return $diff;
        }

        // Calendar: the attendee list is replaced as a whole.
        $eventid = calendar_sync::decode_event_id((string) ($googlemeet->eventid ?? ''));
        if ($eventid !== '') {
            $this->api->calendar_patch_event(calendar_sync::series_id($eventid),
                ['attendees' => api::build_attendees(array_keys($desired))],
                (bool) get_config('googlemeet', 'sendinvites'));
        }

        $now = time();
        // Removed users and demoted co-hosts.
        foreach ($diff['remove'] + $diff['change'] as $email => $unused) {
            $row = $current[$email];
            if ($row['role'] === participants::ROLE_COHOST && !empty($row['membername'])) {
                $this->safe(function() use ($row) {
                    $this->api->meet_delete_member($row['membername']);
                });
            }
            if (isset($diff['remove'][$email])) {
                $DB->delete_records('googlemeet_members', ['id' => $row['id']]);
            }
        }
        // New users and promotions.
        foreach ($diff['add'] + $diff['change'] as $email => $role) {
            $membername = null;
            if ($role === participants::ROLE_COHOST && !empty($googlemeet->spacename)) {
                $member = $this->safe(function() use ($googlemeet, $email) {
                    return $this->api->meet_create_member($googlemeet->spacename, $email, api::ROLE_COHOST);
                });
                $membername = $member->name ?? null;
            }
            $record = (object) [
                'googlemeetid' => $googlemeet->id,
                'userid' => $desired[$email]['userid'],
                'email' => $email,
                'role' => $role,
                'membername' => $membername,
                'timesynced' => $now,
            ];
            if (isset($current[$email])) {
                $record->id = $current[$email]['id'];
                $DB->update_record('googlemeet_members', $record);
            } else {
                $DB->insert_record('googlemeet_members', $record);
            }
        }
        return $diff;
    }

    /**
     * Store the members returned by {@see self::create()}.
     *
     * @param int $googlemeetid Instance id.
     * @param array $members [email => ['userid', 'role', 'membername']]
     */
    public static function save_members(int $googlemeetid, array $members): void {
        global $DB;
        $now = time();
        foreach ($members as $email => $info) {
            $DB->insert_record('googlemeet_members', (object) [
                'googlemeetid' => $googlemeetid,
                'userid' => $info['userid'],
                'email' => $email,
                'role' => $info['role'],
                'membername' => $info['membername'],
                'timesynced' => $now,
            ]);
        }
    }

    /**
     * Read a boolean option, falling back to the site default.
     *
     * @param \stdClass $googlemeet
     * @param string $name
     * @return bool
     */
    protected static function flag(\stdClass $googlemeet, string $name): bool {
        if (isset($googlemeet->{$name})) {
            return (bool) $googlemeet->{$name};
        }
        return (bool) get_config('googlemeet', 'default' . $name);
    }

    /**
     * Plain text event description with a link back to the course.
     *
     * @param \stdClass $googlemeet
     * @param \context_course $context
     * @return string
     */
    protected static function event_description(\stdClass $googlemeet, \context_course $context): string {
        $courseurl = new \moodle_url('/course/view.php', ['id' => $context->instanceid]);
        $intro = isset($googlemeet->intro) ? trim(html_to_text((string) $googlemeet->intro, 0, false)) : '';
        return trim($intro . "\n\n" . get_string('eventcourselink', 'googlemeet', $courseurl->out(false)));
    }

    /**
     * Run an API call, logging instead of throwing.
     *
     * @param callable $call
     * @return mixed|null
     */
    protected function safe(callable $call) {
        try {
            return $call();
        } catch (api_exception $e) {
            debugging('mod_googlemeet: ' . $e->getMessage() . "\n" . $e->debuginfo, DEBUG_DEVELOPER);
            return null;
        }
    }
}
