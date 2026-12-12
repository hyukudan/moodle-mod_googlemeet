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

defined('MOODLE_INTERNAL') || die();

/**
 * Test wrapper exposing selected protected client helpers.
 */
class client_testable_client extends client {
    /**
     * Expose Drive pagination for unit tests.
     *
     * @param object $service Fake REST service.
     * @param array $params Request params.
     * @return array
     */
    public function list_all_pages_for_test($service, array $params): array {
        return $this->list_all_pages($service, $params);
    }
}

/**
 * Minimal fake REST service used by helper::request().
 */
class client_test_fake_drive_service {
    /** @var array Queued responses. */
    private array $responses;

    /** @var array Captured calls. */
    public array $calls = [];

    /**
     * @param array $responses Responses returned by call().
     */
    public function __construct(array $responses) {
        $this->responses = $responses;
    }

    /**
     * Fake core\oauth2\rest::call().
     *
     * @param string $api API name.
     * @param array $params Request params.
     * @param mixed $rawpost Raw body.
     * @return \stdClass
     */
    public function call($api, $params, $rawpost = false): \stdClass {
        $this->calls[] = ['api' => $api, 'params' => $params, 'rawpost' => $rawpost];
        return (object)array_shift($this->responses);
    }
}

/** Drive fixture: an old root exists, but the new video lives under a recurring folder. */
class client_nested_recording_test_client extends client {
    public array $videoqueries = [];

    public function check_login() {
        return true;
    }

    protected function get_user_oauth_client() {
        return new \curl();
    }

    protected function list_all_pages($service, array $params): array {
        if (strpos($params['q'], 'application/vnd.google-apps.folder') !== false) {
            return [(object)['id' => 'old-recordings-folder']];
        }
        $this->videoqueries[] = $params['q'];
        // Drive does not match a nested file against the old folder's parent predicate.
        if (strpos($params['q'], 'parents') !== false) {
            return [];
        }
        return [(object)[
            'id' => 'nested-csif-video',
            'name' => 'Curso Auxiliar Administrativo CAIB CSIF - 2026/11/17 - Recording',
            'permissionIds' => [], 'createdTime' => '2026-11-17T19:30:53Z',
            'videoMediaMetadata' => (object)['durationMillis' => '7158499'],
            'webViewLink' => 'https://drive.google.com/file/d/nested-csif-video/view',
        ]];
    }
}

/**
 * Fake core\oauth2\client counting userinfo requests (PERF-01 cache tests).
 */
class client_test_fake_oauth_client {
    /** @var int Number of get_userinfo() calls (each one is an HTTP round-trip in real life). */
    public static int $userinfocalls = 0;

    /** @var bool Whether the fake user is logged in. */
    public static bool $loggedin = true;

    /**
     * @return bool
     */
    public function is_logged_in(): bool {
        return self::$loggedin;
    }

    /**
     * @return array
     */
    public function get_userinfo(): array {
        self::$userinfocalls++;
        return ['username' => 'teacher@example.com', 'firstname' => 'Ana', 'lastname' => 'Docente', 'picture' => 'JPEGDATA'];
    }
}

/**
 * Client whose OAuth client is the counting fake.
 */
class client_userinfo_testable_client extends client {
    /**
     * @return client_test_fake_oauth_client
     */
    protected function get_user_oauth_client() {
        return new client_test_fake_oauth_client();
    }
}

/**
 * Unit tests for mod_googlemeet\client helpers.
 *
 * @package     mod_googlemeet
 * @category    test
 * @copyright   2026 PreparaOposiciones
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class client_test extends \advanced_testcase {

    /**
     * Build a client without running the OAuth constructor.
     *
     * @return client_testable_client
     */
    private function make_client(): client_testable_client {
        $reflection = new \ReflectionClass(client_testable_client::class);
        return $reflection->newInstanceWithoutConstructor();
    }

    /** A legacy recordings folder must not prevent importing a new nested recording. */
    public function test_sync_imports_nested_recording_when_legacy_folder_also_exists(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $gm = $this->getDataGenerator()->create_module('googlemeet', [
            'course' => $course->id, 'name' => 'Clases en directo y grabadas',
            'url' => 'https://meet.google.com/abc-defg-hij', 'recordingfilter' => 'CSIF',
        ]);
        $reflection = new \ReflectionClass(client_nested_recording_test_client::class);
        $client = $reflection->newInstanceWithoutConstructor();
        $stats = $client->syncrecordings($gm, true, true);
        $this->assertSame(1, $stats['inserted']);
        $this->assertSame(1, $stats['found']);
        $this->assertTrue($DB->record_exists('googlemeet_recordings', [
            'googlemeetid' => $gm->id, 'recordingid' => 'nested-csif-video', 'deleted' => 0,
        ]));
        $this->assertStringContainsString('"me" in owners', $client->videoqueries[0]);
        $this->assertStringContainsString('trashed = false', $client->videoqueries[0]);
    }

    /**
     * Build a fake Drive file/doc object.
     *
     * @param string $id File id.
     * @param string $name File name.
     * @param int|null $created Timestamp.
     * @return \stdClass
     */
    private function drive_doc(string $id, string $name, ?int $created = null): \stdClass {
        $doc = (object)[
            'id' => $id,
            'name' => $name,
        ];
        if ($created !== null) {
            $doc->createdTime = gmdate('Y-m-d\TH:i:s\Z', $created);
        }
        return $doc;
    }

    /**
     * Drive pagination accumulates files from multiple pages and passes pageToken.
     */
    public function test_list_all_pages_accumulates_two_pages(): void {
        $client = $this->make_client();
        $service = new client_test_fake_drive_service([
            ['files' => [(object)['id' => 'one']], 'nextPageToken' => 'token-2'],
            ['files' => [(object)['id' => 'two']]],
        ]);

        $files = $client->list_all_pages_for_test($service, [
            'q' => 'trashed = false',
            'pageSize' => 100,
            'fields' => 'nextPageToken, files(id)',
        ]);

        $this->assertSame(['one', 'two'], array_map(static fn($file) => $file->id, $files));
        $this->assertCount(2, $service->calls);
        $this->assertArrayNotHasKey('pageToken', $service->calls[0]['params']);
        $this->assertSame('token-2', $service->calls[1]['params']['pageToken']);
    }

    /**
     * Drive pagination stops at the defensive ten-page cap.
     */
    public function test_list_all_pages_stops_at_ten_page_cap(): void {
        $this->expectOutputRegex('/Drive list pagination stopped after 10 pages/');
        $client = $this->make_client();
        $responses = [];
        for ($i = 1; $i <= 11; $i++) {
            $responses[] = [
                'files' => [(object)['id' => 'file-' . $i]],
                'nextPageToken' => 'token-' . $i,
            ];
        }
        $service = new client_test_fake_drive_service($responses);

        $files = $client->list_all_pages_for_test($service, [
            'q' => 'name contains "Class"',
            'pageSize' => 1000,
            'fields' => 'nextPageToken, files(id)',
        ]);

        $this->assertCount(10, $files);
        $this->assertCount(10, $service->calls);
        $this->assertDebuggingCalled();
    }

    /**
     * Meeting code extraction supports real URL variants and rejects invalid values.
     */
    public function test_extract_meeting_code_variants(): void {
        $cases = [
            'https://meet.google.com/abc-defg-hij' => 'abc-defg-hij',
            'https://meet.google.com/abc-defg-hij?authuser=0' => 'abc-defg-hij',
            'https://meet.google.com/abc-defg-hij/' => 'abc-defg-hij',
            'http://meet.google.com/abc-defg-hij' => 'abc-defg-hij',
            'HTTPS://MEET.GOOGLE.COM/ABC-DEFG-HIJ' => 'abc-defg-hij',
            'https://meet.google.com/abc-defg-hij?pli=1&hs=122' => 'abc-defg-hij',
            'https://meet.google.com/ab-defg-hij' => null,
            '' => null,
        ];

        foreach ($cases as $url => $expected) {
            $this->assertSame($expected, client::extract_meeting_code($url), $url);
        }
    }

    /**
     * Notes selection keeps Gemini/Notas/Notes priority and chooses the nearest valid preferred doc.
     */
    public function test_select_notes_candidate_uses_temporal_proximity_and_name_priority(): void {
        $recordingtime = strtotime('2026-06-01 10:00:00 UTC');
        $docs = [
            $this->drive_doc('outside', 'Class - Gemini notes old', $recordingtime - (40 * HOURSECS)),
            $this->drive_doc('fallback-nearest', 'Class ordinary doc', $recordingtime + HOURSECS),
            $this->drive_doc('preferred-farther', 'Class - Gemini notes', $recordingtime + (8 * HOURSECS)),
            $this->drive_doc('preferred-nearest', 'Class - Notas', $recordingtime + (2 * HOURSECS)),
        ];

        $candidate = client::select_notes_candidate_for_recording($docs, 'Class.mp4', $recordingtime);

        $this->assertNotNull($candidate);
        $this->assertSame('preferred-nearest', $candidate->id);
    }

    /**
     * Notes outside the 36-hour window are ignored.
     */
    public function test_select_notes_candidate_rejects_docs_outside_temporal_window(): void {
        $recordingtime = strtotime('2026-06-01 10:00:00 UTC');
        $docs = [
            $this->drive_doc('outside', 'Class - Gemini notes', $recordingtime + (37 * HOURSECS)),
        ];

        $this->assertNull(client::select_notes_candidate_for_recording($docs, 'Class.mp4', $recordingtime));
    }

    /**
     * Userinfo is fetched once per session and served from the session cache afterwards.
     */
    public function test_userinfo_is_cached_per_session(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        client_test_fake_oauth_client::$userinfocalls = 0;
        client_test_fake_oauth_client::$loggedin = true;
        client::purge_userinfo_cache();

        $reflection = new \ReflectionClass(client_userinfo_testable_client::class);
        $first = $reflection->newInstanceWithoutConstructor();
        $this->assertSame('teacher@example.com', $first->get_email());
        $this->assertSame('teacher@example.com', $first->get_email());

        // A new client instance (next page load) reuses the cached data: no extra request.
        $second = $reflection->newInstanceWithoutConstructor();
        $info = $second->get_cached_userinfo();
        $this->assertSame('Ana Docente', $info['name']);
        $this->assertSame(base64_encode('JPEGDATA'), $info['picture']);
        $this->assertSame(1, client_test_fake_oauth_client::$userinfocalls);

        // Purging (logout / relink) forces a refetch.
        client::purge_userinfo_cache();
        $third = $reflection->newInstanceWithoutConstructor();
        $third->get_email();
        $this->assertSame(2, client_test_fake_oauth_client::$userinfocalls);

        // Not logged in: no request, empty email, cache purged.
        client_test_fake_oauth_client::$loggedin = false;
        $fourth = $reflection->newInstanceWithoutConstructor();
        $this->assertSame('', $fourth->get_email());
        $this->assertSame(2, client_test_fake_oauth_client::$userinfocalls);
    }
}
