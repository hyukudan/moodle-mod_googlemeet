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

/**
 * Turns course enrolments and roles into Google attendees and co-hosts.
 *
 * @package     mod_googlemeet
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class participants {

    /** Plain invited attendee. */
    const ROLE_ATTENDEE = 'attendee';

    /** Co-host (teachers, tutors). */
    const ROLE_COHOST = 'cohost';

    /**
     * Role ids configured as co-hosts (default: editingteacher and teacher).
     *
     * @return int[]
     */
    public static function get_cohost_roleids(): array {
        return self::config_roleids('cohostroles', ['editingteacher', 'teacher']);
    }

    /**
     * Role ids configured as attendees (default: student).
     *
     * @return int[]
     */
    public static function get_attendee_roleids(): array {
        return self::config_roleids('attendeeroles', ['student']);
    }

    /**
     * Desired participants of a course (or of one group): e-mail => role.
     *
     * Only active enrolments with a valid e-mail are included. A user holding both kinds of
     * role becomes a co-host.
     *
     * @param \context_course $context Course context.
     * @param int $groupid Restrict attendees to this group (0 = whole course).
     * @return array [email => ['userid' => int, 'role' => string]]
     */
    public static function get_desired(\context_course $context, int $groupid = 0): array {
        $result = [];
        $fields = 'u.id, u.email, u.suspended, u.deleted';

        $attendees = self::users_with_roles(self::get_attendee_roleids(), $context, $fields, $groupid);
        // Co-hosts are never restricted by group: tutors must reach every session.
        $cohosts = self::users_with_roles(self::get_cohost_roleids(), $context, $fields, 0);

        $overrides = self::google_emails(array_merge(array_keys($attendees), array_keys($cohosts)));
        foreach ($attendees as $user) {
            self::add($result, self::with_google_email($user, $overrides), self::ROLE_ATTENDEE);
        }
        foreach ($cohosts as $user) {
            self::add($result, self::with_google_email($user, $overrides), self::ROLE_COHOST);
        }
        return $result;
    }

    /**
     * Compare desired and current participants.
     *
     * Pure function, unit tested.
     *
     * @param array $desired [email => ['role' => string, ...]]
     * @param array $current [email => ['role' => string, ...]]
     * @return array ['add' => [email => role], 'remove' => [email => role], 'change' => [email => newrole]]
     */
    public static function diff(array $desired, array $current): array {
        $add = [];
        $remove = [];
        $change = [];
        foreach ($desired as $email => $info) {
            if (!isset($current[$email])) {
                $add[$email] = $info['role'];
            } else if ($current[$email]['role'] !== $info['role']) {
                $change[$email] = $info['role'];
            }
        }
        foreach ($current as $email => $info) {
            if (!isset($desired[$email])) {
                $remove[$email] = $info['role'];
            }
        }
        ksort($add);
        ksort($remove);
        ksort($change);
        return ['add' => $add, 'remove' => $remove, 'change' => $change];
    }

    /**
     * E-mails allowed to be co-host (optional domain restriction from settings).
     *
     * @param string $email
     * @return bool
     */
    public static function can_be_cohost(string $email): bool {
        $domains = trim((string) get_config('googlemeet', 'cohostdomains'));
        if ($domains === '') {
            return true;
        }
        $domain = \core_text::strtolower(substr(strrchr($email, '@'), 1));
        foreach (preg_split('/[\s,;]+/', \core_text::strtolower($domains)) as $allowed) {
            if ($allowed !== '' && $domain === ltrim($allowed, '@')) {
                return true;
            }
        }
        return false;
    }

    /**
     * Google account e-mails from the custom profile field set in "googleemailfield".
     *
     * Students and tutors often sign in to Google with an account other than their Moodle
     * e-mail (the central account lives in its own Workspace domain, not the university's).
     *
     * @param int[] $userids
     * @return array userid => e-mail (only users with a valid value)
     */
    public static function google_emails(array $userids): array {
        global $DB;

        $shortname = trim((string) get_config('googlemeet', 'googleemailfield'));
        if ($shortname === '' || !$userids) {
            return [];
        }
        $fieldid = $DB->get_field('user_info_field', 'id', ['shortname' => $shortname]);
        if (!$fieldid) {
            return [];
        }
        $result = [];
        foreach (array_chunk(array_values(array_unique($userids)), 1000) as $chunk) {
            [$insql, $params] = $DB->get_in_or_equal($chunk, SQL_PARAMS_NAMED);
            $params['fieldid'] = $fieldid;
            $rows = $DB->get_records_select_menu('user_info_data', "fieldid = :fieldid AND userid $insql",
                $params, '', 'userid, data');
            foreach ($rows as $userid => $value) {
                $value = \core_text::strtolower(trim((string) $value));
                if ($value !== '' && validate_email($value)) {
                    $result[(int) $userid] = $value;
                }
            }
        }
        return $result;
    }

    /**
     * Copy of the user with the Google e-mail override applied.
     *
     * @param \stdClass $user
     * @param array $overrides userid => e-mail
     * @return \stdClass
     */
    protected static function with_google_email(\stdClass $user, array $overrides): \stdClass {
        if (isset($overrides[$user->id])) {
            $user = clone $user;
            $user->email = $overrides[$user->id];
        }
        return $user;
    }

    /**
     * Add a user to the result, keeping the strongest role.
     *
     * @param array $result Accumulator.
     * @param \stdClass $user User record.
     * @param string $role Role to give.
     */
    protected static function add(array &$result, \stdClass $user, string $role): void {
        if (!empty($user->deleted) || !empty($user->suspended)) {
            return;
        }
        $email = \core_text::strtolower(trim((string) $user->email));
        if ($email === '' || !validate_email($email)) {
            return;
        }
        if ($role === self::ROLE_COHOST && !self::can_be_cohost($email)) {
            $role = self::ROLE_ATTENDEE;
        }
        if (isset($result[$email]) && $result[$email]['role'] === self::ROLE_COHOST) {
            return;
        }
        $result[$email] = ['userid' => (int) $user->id, 'role' => $role];
    }

    /**
     * Actively enrolled users holding any of the roles in the course.
     *
     * @param int[] $roleids
     * @param \context_course $context
     * @param string $fields
     * @param int $groupid
     * @return \stdClass[]
     */
    protected static function users_with_roles(array $roleids, \context_course $context, string $fields,
            int $groupid): array {
        if (!$roleids) {
            return [];
        }
        $users = get_role_users($roleids, $context, false, 'ra.id AS raid, ' . $fields, 'u.id', true,
            $groupid ? $groupid : '');
        $active = [];
        foreach ($users as $user) {
            if (isset($active[$user->id])) {
                continue;
            }
            if (is_enrolled($context, $user->id, '', true)) {
                $active[$user->id] = $user;
            }
        }
        return $active;
    }

    /**
     * Role ids from a multiselect setting, falling back to archetypes.
     *
     * @param string $setting Setting name.
     * @param string[] $archetypes Fallback archetypes.
     * @return int[]
     */
    protected static function config_roleids(string $setting, array $archetypes): array {
        $value = get_config('googlemeet', $setting);
        if ($value !== false && $value !== '') {
            return array_map('intval', array_filter(explode(',', $value)));
        }
        $ids = [];
        foreach ($archetypes as $archetype) {
            foreach (get_archetype_roles($archetype) as $role) {
                $ids[] = (int) $role->id;
            }
        }
        return $ids;
    }
}
