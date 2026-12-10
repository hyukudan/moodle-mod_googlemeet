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
use mod_googlemeet\local\meeting_service;

/**
 * Keep attendees and co-hosts of upcoming meetings in line with course enrolments.
 *
 * Runs on a schedule as a safety net; enrolment changes also queue
 * {@see sync_course_participants} immediately.
 *
 * @package     mod_googlemeet
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sync_participants extends \core\task\scheduled_task {

    /**
     * Task name.
     *
     * @return string
     */
    public function get_name() {
        return get_string('task_syncparticipants', 'googlemeet');
    }

    /**
     * Run the task.
     */
    public function execute() {
        global $DB;

        if (!system_client::is_enabled()) {
            return;
        }
        $sql = "SELECT DISTINCT g.*
                  FROM {googlemeet} g
                  JOIN {googlemeet_events} e ON e.googlemeetid = g.id
                 WHERE g.syncparticipants = 1 AND e.eventdate >= :now";
        self::sync_all($DB->get_records_sql($sql, ['now' => time()]));
    }

    /**
     * Sync a list of instances, isolating failures.
     *
     * @param \stdClass[] $instances
     */
    public static function sync_all(array $instances): void {
        if (!$instances) {
            return;
        }
        $service = new meeting_service();
        foreach ($instances as $googlemeet) {
            try {
                $diff = $service->sync_participants($googlemeet);
                mtrace(sprintf('mod_googlemeet: instance %d: +%d -%d ~%d', $googlemeet->id,
                    count($diff['add']), count($diff['remove']), count($diff['change'])));
            } catch (\Exception $e) {
                mtrace("mod_googlemeet: instance {$googlemeet->id} failed: " . $e->getMessage());
            }
        }
    }
}
