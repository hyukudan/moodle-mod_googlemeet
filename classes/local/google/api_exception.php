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
 * Error returned by a Google API.
 *
 * @package     mod_googlemeet
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class api_exception extends \moodle_exception {

    /** @var int HTTP status code. */
    public $httpcode;

    /** @var string Google error status, e.g. PERMISSION_DENIED. */
    public $googlestatus;

    /**
     * Constructor.
     *
     * @param int $httpcode HTTP status code.
     * @param string $googlestatus Google error status.
     * @param string $debuginfo Request and response details.
     */
    public function __construct(int $httpcode, string $googlestatus, string $debuginfo) {
        $this->httpcode = $httpcode;
        $this->googlestatus = $googlestatus;
        parent::__construct('googleapierror', 'googlemeet', '', $httpcode . ' ' . $googlestatus, $debuginfo);
    }
}
