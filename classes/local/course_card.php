<?php
// This file is part of Moodle - http://moodle.org/
// Moodle is distributed under the GNU GPL v3 or later.

namespace mod_googlemeet\local;

defined('MOODLE_INTERNAL') || die();

/** Presentation data for the classroom entry on the course overview. */
final class course_card {
    /** Respect module access, recording visibility and cancelled sessions. */
    public static function export(\cm_info $cm): array {
        global $CFG, $DB, $USER;
        $context = \context_module::instance($cm->id);
        if (!$cm->uservisible || !has_capability('mod/googlemeet:view', $context)) {
            return [];
        }
        require_once($CFG->dirroot . '/mod/googlemeet/locallib.php');
        $canedit = has_capability('mod/googlemeet:editrecording', $context);
        $visible = $DB->count_records('googlemeet_recordings',
            ['googlemeetid' => $cm->instance, 'deleted' => 0, 'visible' => 1]);
        $hidden = $canedit ? $DB->count_records('googlemeet_recordings',
            ['googlemeetid' => $cm->instance, 'deleted' => 0, 'visible' => 0]) : 0;
        $events = \googlemeet_get_upcoming_events($cm->instance, 0, true);
        $data = [
            'hasrecordings' => $visible > 0,
            'recordingslabel' => get_string('hero_recorded_count', 'googlemeet', $visible),
            'hiddenlabel' => $hidden ? get_string('classroom_hidden_count', 'googlemeet', $hidden) : '',
            'hasnextevent' => false,
            'timezone' => get_string('classroom_timezone', 'googlemeet', \core_date::get_user_timezone($USER)),
        ];
        foreach ($events['upcomingevents'] ?? [] as $event) {
            if (!empty($event->iscancelled)) {
                continue;
            }
            $data += [
                'day' => userdate($event->timestamp, '%d'),
                'month' => \core_text::strtoupper(userdate($event->timestamp, '%b')),
                'date' => \ucfirst(userdate($event->timestamp, get_string('classroom_dateformat', 'googlemeet'))),
                'starttime' => $event->starttime,
                'endtime' => $event->endtime,
                'status' => $event->status,
                'statuslabel' => get_string('event_status_' . $event->status, 'googlemeet'),
            ];
            $data['hasnextevent'] = true;
            break;
        }
        return $data;
    }
}
