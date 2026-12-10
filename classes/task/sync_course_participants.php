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

namespace mod_googlemeet\task;

use mod_googlemeet\local\google\system_client;

/**
 * Ad hoc task queued when enrolments or roles change in a course.
 *
 * Custom data: {"courseid": int}.
 *
 * @package     mod_googlemeet
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sync_course_participants extends \core\task\adhoc_task {

    /**
     * Run the task.
     */
    public function execute() {
        global $DB;

        if (!system_client::is_enabled()) {
            return;
        }
        $data = $this->get_custom_data();
        if (empty($data->courseid)) {
            return;
        }
        $sql = "SELECT DISTINCT g.*
                  FROM {googlemeet} g
                  JOIN {googlemeet_events} e ON e.googlemeetid = g.id
                 WHERE g.course = :courseid AND g.syncparticipants = 1 AND e.eventdate >= :now";
        sync_participants::sync_all($DB->get_records_sql($sql, ['courseid' => $data->courseid, 'now' => time()]));
    }
}
