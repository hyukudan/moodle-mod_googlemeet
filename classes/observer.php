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

namespace mod_googlemeet;

use mod_googlemeet\local\google\system_client;
use mod_googlemeet\task\sync_course_participants;

/**
 * Event observers: enrolment and role changes queue a participant sync for the course.
 *
 * @package     mod_googlemeet
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class observer {

    /**
     * Queue a sync for the course of the event (deduplicated).
     *
     * @param \core\event\base $event
     */
    public static function participants_changed(\core\event\base $event): void {
        global $DB;

        if (empty($event->courseid) || $event->courseid == SITEID || !system_client::is_enabled()) {
            return;
        }
        if (!$DB->record_exists('googlemeet', ['course' => $event->courseid, 'syncparticipants' => 1])) {
            return;
        }
        $task = new sync_course_participants();
        $task->set_custom_data(['courseid' => (int) $event->courseid]);
        // Small delay groups bulk enrolments (e.g. cohort sync) into one run.
        $task->set_next_run_time(time() + 5 * MINSECS);
        \core\task\manager::queue_adhoc_task($task, true);
    }
}
