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
 * Access to the central Google account (Moodle OAuth 2 "system account").
 *
 * The site admin connects one Google account (the one licensed to record) to the OAuth 2
 * service selected in the plugin settings. Every activity then acts as that account, so
 * teachers never need to log in to Google.
 *
 * @package     mod_googlemeet
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class system_client {

    /** Operation mode: central system account. */
    const MODE_SYSTEM = 'system';

    /** Operation mode: legacy, each teacher logs in with their own Google account. */
    const MODE_TEACHER = 'teacher';

    /** @var string[] Meet scopes added on top of the teacher-mode scopes (Drive, Calendar, attendance). */
    const MEET_SCOPES = [
        'https://www.googleapis.com/auth/meetings.space.created',
        'https://www.googleapis.com/auth/meetings.space.settings',
    ];

    /**
     * Every scope the system account needs, as the space separated string Moodle expects.
     *
     * @return string
     */
    public static function scopes_string(): string {
        $scopes = array_merge(explode(' ', \mod_googlemeet\client::get_scopes()), self::MEET_SCOPES);
        return implode(' ', array_values(array_unique(array_filter($scopes))));
    }

    /**
     * Configured operation mode.
     *
     * @return string One of the MODE_* constants.
     */
    public static function get_mode(): string {
        $mode = get_config('googlemeet', 'mode');
        return $mode === self::MODE_SYSTEM ? self::MODE_SYSTEM : self::MODE_TEACHER;
    }

    /**
     * Configured OAuth 2 issuer, or null if missing/disabled.
     *
     * @return \core\oauth2\issuer|null
     */
    public static function get_issuer(): ?\core\oauth2\issuer {
        $issuerid = (int) get_config('googlemeet', 'issuerid');
        if (!$issuerid) {
            return null;
        }
        try {
            $issuer = \core\oauth2\api::get_issuer($issuerid);
        } catch (\Exception $e) {
            return null;
        }
        return $issuer->get('enabled') ? $issuer : null;
    }

    /**
     * Whether the plugin runs in system mode with a connected system account.
     *
     * @return bool
     */
    public static function is_enabled(): bool {
        if (self::get_mode() !== self::MODE_SYSTEM) {
            return false;
        }
        $issuer = self::get_issuer();
        return $issuer !== null && $issuer->is_system_account_connected();
    }

    /**
     * Authenticated OAuth client for the system account.
     *
     * @return \core\oauth2\client
     * @throws \moodle_exception When the system account is not connected.
     */
    public static function get_oauth_client(): \core\oauth2\client {
        $issuer = self::get_issuer();
        if ($issuer === null || !$issuer->is_system_account_connected()) {
            throw new \moodle_exception('systemaccountnotconnected', 'googlemeet');
        }
        $client = \core\oauth2\api::get_system_oauth_client($issuer);
        if (!$client) {
            throw new \moodle_exception('systemaccountnotconnected', 'googlemeet');
        }
        return $client;
    }

    /**
     * E-mail of the connected system account (for auditing).
     *
     * @return string
     */
    public static function get_account_email(): string {
        $issuer = self::get_issuer();
        if ($issuer === null) {
            return '';
        }
        $account = \core\oauth2\system_account::get_record(['issuerid' => $issuer->get('id')]);
        return $account ? \core_text::strtolower(trim((string) $account->get('email'))) : '';
    }

    /**
     * Whether an organiser e-mail is the connected central account.
     *
     * @param string $email
     * @return bool
     */
    public static function is_central_email(string $email): bool {
        $central = self::get_account_email();
        return $central !== '' && $central === \core_text::strtolower(trim($email));
    }
}
