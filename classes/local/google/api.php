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

namespace mod_googlemeet\local\google;

/**
 * Thin wrapper around Google Calendar v3, Meet REST v2 and Drive v3.
 *
 * Knows nothing about Moodle courses or users: it receives plain values and returns decoded
 * JSON. Payload builders are public static so they can be unit tested without network.
 *
 * @package     mod_googlemeet
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class api {

    /** Calendar API base URL. */
    const CALENDAR = 'https://www.googleapis.com/calendar/v3';

    /** Meet REST API base URL. */
    const MEET = 'https://meet.googleapis.com/v2';

    /** Drive API base URL. */
    const DRIVE = 'https://www.googleapis.com/drive/v3';

    /** Member role that gives organizer-like controls. */
    const ROLE_COHOST = 'COHOST';

    /** @var \core\oauth2\client|\curl HTTP client that adds the bearer token. */
    protected $client;

    /**
     * Constructor.
     *
     * @param \core\oauth2\client|\curl|null $client Injected for tests; defaults to the system account.
     */
    public function __construct($client = null) {
        $this->client = $client ?? system_client::get_oauth_client();
    }

    // Calendar.

    /**
     * Create a calendar event in the central account's primary calendar.
     *
     * @param array $event Calendar event resource.
     * @param bool $notify Send invitation e-mails to attendees.
     * @return \stdClass Calendar event.
     */
    public function calendar_insert_event(array $event, bool $notify = true): \stdClass {
        return $this->request('post', self::CALENDAR . '/calendars/primary/events', [
            'conferenceDataVersion' => 1,
            'sendUpdates' => $notify ? 'all' : 'none',
        ], $event);
    }

    /**
     * Patch a calendar event (e.g. replace the attendee list).
     *
     * @param string $eventid Calendar event id.
     * @param array $changes Partial event resource.
     * @param bool $notify Send update e-mails.
     * @return \stdClass Calendar event.
     */
    public function calendar_patch_event(string $eventid, array $changes, bool $notify = false): \stdClass {
        return $this->request('patch', self::CALENDAR . '/calendars/primary/events/' . rawurlencode($eventid), [
            'conferenceDataVersion' => 1,
            'sendUpdates' => $notify ? 'all' : 'none',
        ], $changes);
    }

    /**
     * Delete a calendar event.
     *
     * @param string $eventid Calendar event id.
     * @param bool $notify Send cancellation e-mails.
     */
    public function calendar_delete_event(string $eventid, bool $notify = true): void {
        $this->request('delete', self::CALENDAR . '/calendars/primary/events/' . rawurlencode($eventid), [
            'sendUpdates' => $notify ? 'all' : 'none',
        ]);
    }

    // Meet.

    /**
     * Create a meeting space owned by the central account.
     *
     * @param array $space Payload from {@see self::build_space_payload()}.
     * @return \stdClass Space (name, meetingUri, meetingCode, config).
     */
    public function meet_create_space(array $space): \stdClass {
        return $this->request('post', self::MEET . '/spaces', [], $space);
    }

    /**
     * Get a space by resource name ("spaces/abc") or meeting code ("abc-mnop-xyz").
     *
     * @param string $nameorcode Space name or meeting code.
     * @return \stdClass Space.
     */
    public function meet_get_space(string $nameorcode): \stdClass {
        $name = strpos($nameorcode, 'spaces/') === 0 ? $nameorcode : 'spaces/' . $nameorcode;
        return $this->request('get', self::MEET . '/' . $name);
    }

    /**
     * Update space settings (auto recording, moderation, access type...).
     *
     * @param string $spacename Space resource name.
     * @param array $space Partial space resource.
     * @param string $updatemask Comma separated field mask, e.g. "config.artifactConfig".
     * @return \stdClass Space.
     */
    public function meet_patch_space(string $spacename, array $space, string $updatemask): \stdClass {
        return $this->request('patch', self::MEET . '/' . $spacename, ['updateMask' => $updatemask], $space);
    }

    /**
     * List configured members of a space.
     *
     * @param string $spacename Space resource name.
     * @return \stdClass[] Members (name, email, role, user).
     */
    public function meet_list_members(string $spacename): array {
        return $this->list_all(self::MEET . '/' . $spacename . '/members', [], 'members');
    }

    /**
     * Add a member to a space with a role.
     *
     * @param string $spacename Space resource name.
     * @param string $email Google account e-mail.
     * @param string $role Member role, e.g. COHOST.
     * @return \stdClass Member.
     */
    public function meet_create_member(string $spacename, string $email, string $role = self::ROLE_COHOST): \stdClass {
        return $this->request('post', self::MEET . '/' . $spacename . '/members', [],
            self::build_member_payload($email, $role));
    }

    /**
     * Remove a member from a space.
     *
     * @param string $membername Member resource name ("spaces/abc/members/xyz").
     */
    public function meet_delete_member(string $membername): void {
        $this->request('delete', self::MEET . '/' . $membername);
    }

    /**
     * Conference records (past or ongoing sessions) of a space.
     *
     * @param string $spacename Space resource name.
     * @return \stdClass[] Conference records.
     */
    public function meet_list_conference_records(string $spacename): array {
        return $this->list_all(self::MEET . '/conferenceRecords', [
            'filter' => 'space.name = "' . $spacename . '"',
        ], 'conferenceRecords');
    }

    /**
     * Recordings of one conference record.
     *
     * @param string $conferencerecord Resource name ("conferenceRecords/abc").
     * @return \stdClass[] Recordings (name, state, startTime, endTime, driveDestination).
     */
    public function meet_list_recordings(string $conferencerecord): array {
        return $this->list_all(self::MEET . '/' . $conferencerecord . '/recordings', [], 'recordings');
    }

    // Drive.

    /**
     * Metadata of a Drive file.
     *
     * @param string $fileid Drive file id.
     * @return \stdClass File.
     */
    public function drive_get_file(string $fileid): \stdClass {
        return $this->request('get', self::DRIVE . '/files/' . rawurlencode($fileid), [
            'fields' => 'id,name,webViewLink,createdTime,videoMediaMetadata,permissionIds',
            'supportsAllDrives' => 'true',
        ]);
    }

    /**
     * Grant read access to a Drive file.
     *
     * @param string $fileid Drive file id.
     * @param array $permission Payload from {@see self::build_permission_payload()}.
     * @return \stdClass Permission.
     */
    public function drive_share(string $fileid, array $permission): \stdClass {
        return $this->request('post', self::DRIVE . '/files/' . rawurlencode($fileid) . '/permissions', [
            'sendNotificationEmail' => 'false',
            'supportsAllDrives' => 'true',
        ], $permission);
    }

    // Payload builders (pure functions).

    /**
     * Space payload for spaces.create.
     *
     * @param bool $autorecord Start recording automatically.
     * @param bool $autotranscript Generate transcript automatically.
     * @param string $accesstype OPEN, TRUSTED or RESTRICTED.
     * @return array
     */
    public static function build_space_payload(bool $autorecord, bool $autotranscript = false,
            string $accesstype = 'TRUSTED'): array {
        return [
            'config' => [
                'accessType' => $accesstype,
                'moderation' => 'ON',
                'artifactConfig' => [
                    'recordingConfig' => ['autoRecordingGeneration' => $autorecord ? 'ON' : 'OFF'],
                    'transcriptionConfig' => ['autoTranscriptionGeneration' => $autotranscript ? 'ON' : 'OFF'],
                ],
            ],
        ];
    }

    /**
     * Member payload for spaces.members.create.
     *
     * @param string $email Google account e-mail.
     * @param string $role Member role.
     * @return array
     */
    public static function build_member_payload(string $email, string $role): array {
        return ['email' => $email, 'role' => $role];
    }

    /**
     * Attendee list for a calendar event (unique, lower case, valid e-mails only).
     *
     * @param string[] $emails
     * @return array
     */
    public static function build_attendees(array $emails): array {
        $unique = [];
        foreach ($emails as $email) {
            $email = \core_text::strtolower(trim((string) $email));
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $unique[$email] = ['email' => $email];
            }
        }
        return array_values($unique);
    }

    /**
     * Drive permission payload.
     *
     * @param string $mode "domain", "anyone" or "user".
     * @param string $value Domain name (domain mode) or e-mail (user mode).
     * @return array
     */
    public static function build_permission_payload(string $mode, string $value = ''): array {
        if ($mode === 'domain') {
            return ['role' => 'reader', 'type' => 'domain', 'domain' => $value, 'allowFileDiscovery' => false];
        }
        if ($mode === 'user') {
            return ['role' => 'reader', 'type' => 'user', 'emailAddress' => $value];
        }
        return ['role' => 'reader', 'type' => 'anyone', 'allowFileDiscovery' => false];
    }

    // HTTP.

    /**
     * Follow nextPageToken and merge one list field from every page.
     *
     * @param string $url Endpoint.
     * @param array $query Query parameters.
     * @param string $field Response field holding the items.
     * @return \stdClass[]
     */
    protected function list_all(string $url, array $query, string $field): array {
        $items = [];
        $query['pageSize'] = 100;
        do {
            $response = $this->request('get', $url, $query);
            if (!empty($response->{$field})) {
                $items = array_merge($items, $response->{$field});
            }
            $query['pageToken'] = $response->nextPageToken ?? null;
        } while (!empty($query['pageToken']));
        return $items;
    }

    /**
     * Perform an authenticated JSON request.
     *
     * @param string $method get, post, patch or delete.
     * @param string $url Endpoint without query string.
     * @param array $query Query parameters.
     * @param array|null $body JSON body.
     * @return \stdClass Decoded response (empty object for 204).
     * @throws api_exception On HTTP or transport errors.
     */
    public function request(string $method, string $url, array $query = [], ?array $body = null): \stdClass {
        $query = array_filter($query, function($v) {
            return $v !== null;
        });
        if ($query) {
            $url .= '?' . http_build_query($query, '', '&');
        }

        // The OAuth client adds the bearer token and Accept header, and resets headers after each call.
        $payload = '';
        if ($body !== null) {
            $this->client->setHeader('Content-Type: application/json');
            $payload = json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        switch ($method) {
            case 'get':
                $raw = $this->client->get($url);
                break;
            case 'post':
                $raw = $this->client->post($url, $payload);
                break;
            case 'patch':
                $raw = $this->client->patch($url, $payload);
                break;
            case 'delete':
                $raw = $this->client->delete($url);
                break;
            default:
                throw new \coding_exception('Unsupported method ' . $method);
        }

        $info = $this->client->get_info();
        $httpcode = (int) ($info['http_code'] ?? 0);
        $decoded = ($raw === '' || $raw === null) ? new \stdClass() : json_decode($raw);

        if ($this->client->get_errno() || $httpcode < 200 || $httpcode >= 300) {
            $status = isset($decoded->error->status) ? (string) $decoded->error->status : 'HTTP_ERROR';
            throw new api_exception($httpcode, $status,
                strtoupper($method) . ' ' . $url . "\n" . $payload . "\n" . $raw);
        }
        if (!is_object($decoded)) {
            throw new api_exception($httpcode, 'INVALID_JSON', strtoupper($method) . ' ' . $url . "\n" . $raw);
        }
        return $decoded;
    }
}
