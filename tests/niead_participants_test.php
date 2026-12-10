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

use mod_googlemeet\local\meeting_service;
use mod_googlemeet\local\participants;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * NIEAD central account: participants and meeting service helpers.
 *
 * @package     mod_googlemeet
 * @category    test
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(participants::class)]
#[CoversClass(meeting_service::class)]
final class niead_participants_test extends \advanced_testcase {

    /**
     * Diff detects additions, removals and role changes.
     */
    public function test_diff(): void {
        $diff = participants::diff(
            ['a@x.br' => ['role' => 'attendee'], 'b@x.br' => ['role' => 'cohost'], 'c@x.br' => ['role' => 'cohost']],
            ['b@x.br' => ['role' => 'cohost'], 'c@x.br' => ['role' => 'attendee'], 'd@x.br' => ['role' => 'attendee']]
        );
        $this->assertSame(['a@x.br' => 'attendee'], $diff['add']);
        $this->assertSame(['d@x.br' => 'attendee'], $diff['remove']);
        $this->assertSame(['c@x.br' => 'cohost'], $diff['change']);
    }

    /**
     * Domain restriction for co-hosts.
     */
    public function test_can_be_cohost(): void {
        $this->resetAfterTest();
        $this->assertTrue(participants::can_be_cohost('tutor@gmail.com'));
        set_config('cohostdomains', 'example.org, @ufac.br', 'googlemeet');
        $this->assertTrue(participants::can_be_cohost('prof@EXAMPLE.org'));
        $this->assertTrue(participants::can_be_cohost('prof@ufac.br'));
        $this->assertFalse(participants::can_be_cohost('tutor@gmail.com'));
    }

    /**
     * Students become attendees, teachers co-hosts, suspended users are skipped and the
     * Google e-mail profile field overrides the Moodle e-mail.
     */
    public function test_get_desired(): void {
        $this->resetAfterTest();
        $gen = $this->getDataGenerator();
        $gen->create_custom_profile_field(['datatype' => 'text', 'shortname' => 'googleemail', 'name' => 'Google']);
        set_config('googleemailfield', 'googleemail', 'googlemeet');

        $course = $gen->create_course();
        $student = $gen->create_user(['email' => 'Aluno@Example.com']);
        $other = $gen->create_user(['email' => 'moodle@example.com', 'profile_field_googleemail' => 'Pessoal@Gmail.com']);
        $teacher = $gen->create_user(['email' => 'prof@example.com']);
        $tutor = $gen->create_user(['email' => 'tutor@example.com']);
        $suspended = $gen->create_user(['email' => 'off@example.com']);
        $gen->enrol_user($student->id, $course->id, 'student');
        $gen->enrol_user($other->id, $course->id, 'student');
        $gen->enrol_user($teacher->id, $course->id, 'editingteacher');
        $gen->enrol_user($tutor->id, $course->id, 'teacher');
        $gen->enrol_user($tutor->id, $course->id, 'student');
        $gen->enrol_user($suspended->id, $course->id, 'student', 'manual', 0, 0, ENROL_USER_SUSPENDED);

        $desired = participants::get_desired(\context_course::instance($course->id));

        $this->assertSame('attendee', $desired['aluno@example.com']['role']);
        $this->assertSame('attendee', $desired['pessoal@gmail.com']['role']);
        $this->assertArrayNotHasKey('moodle@example.com', $desired);
        $this->assertSame('cohost', $desired['prof@example.com']['role']);
        $this->assertSame('cohost', $desired['tutor@example.com']['role']);
        $this->assertArrayNotHasKey('off@example.com', $desired);
        $this->assertCount(4, $desired);
    }

    /**
     * Calendar conferenceData points to the space created by the Meet API.
     */
    public function test_conference_for_space(): void {
        $data = meeting_service::conference_for_space('https://meet.google.com/abc-mnop-xyz', 'abc-mnop-xyz');
        $this->assertSame('abc-mnop-xyz', $data['conferenceData']['conferenceId']);
        $this->assertSame('hangoutsMeet', $data['conferenceData']['conferenceSolution']['key']['type']);
        $this->assertSame('meet.google.com/abc-mnop-xyz', $data['conferenceData']['entryPoints'][0]['label']);
    }

    /**
     * Access type falls back to TRUSTED.
     */
    public function test_access_type(): void {
        $this->resetAfterTest();
        $this->assertSame('TRUSTED', meeting_service::access_type());
        set_config('accesstype', 'OPEN', 'googlemeet');
        $this->assertSame('OPEN', meeting_service::access_type());
        set_config('accesstype', 'bogus', 'googlemeet');
        $this->assertSame('TRUSTED', meeting_service::access_type());
    }
}
