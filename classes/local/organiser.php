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

use mod_googlemeet\local\google\system_client;

/**
 * Resolves the Moodle user to act as for an activity's Google organiser.
 *
 * In teacher mode the organiser is a Moodle user whose e-mail is creatoremail. In central
 * account mode the organiser is the connected system account, which normally has no Moodle
 * user: background tasks then run as the main admin and the client uses the system token.
 *
 * @package     mod_googlemeet
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class organiser {

    /**
     * Moodle user to impersonate for the organiser e-mail, or null.
     *
     * @param string $email Organiser e-mail (googlemeet.creatoremail).
     * @param int $preferuserid Preferred user id when several users share the e-mail.
     * @return \stdClass|null
     */
    public static function user_for_email(string $email, int $preferuserid = 0): ?\stdClass {
        global $DB;

        $email = trim($email);
        if ($email === '') {
            return null;
        }
        if (system_client::is_enabled() && system_client::is_central_email($email)) {
            $admin = get_admin();
            return $admin ?: null;
        }
        $users = $DB->get_records('user', ['email' => $email, 'deleted' => 0, 'suspended' => 0], 'id ASC');
        if (!$users) {
            return null;
        }
        return $users[$preferuserid] ?? reset($users);
    }
}
