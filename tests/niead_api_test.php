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

use mod_googlemeet\local\google\api;
use mod_googlemeet\local\google\api_exception;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * NIEAD central account: Google API payload builders and error handling.
 *
 * @package     mod_googlemeet
 * @category    test
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(api::class)]
final class niead_api_test extends \basic_testcase {

    /**
     * Space config turns auto recording and moderation on.
     */
    public function test_build_space_payload(): void {
        $payload = api::build_space_payload(true, false, 'OPEN');
        $this->assertSame('ON', $payload['config']['artifactConfig']['recordingConfig']['autoRecordingGeneration']);
        $this->assertSame('OFF', $payload['config']['artifactConfig']['transcriptionConfig']['autoTranscriptionGeneration']);
        $this->assertSame('ON', $payload['config']['moderation']);
        $this->assertSame('OPEN', $payload['config']['accessType']);
    }

    /**
     * Attendees are unique, lower case and valid.
     */
    public function test_build_attendees(): void {
        $this->assertSame(
            [['email' => 'a@x.br'], ['email' => 'b@gmail.com']],
            api::build_attendees(['A@x.br', 'a@x.br ', 'not-an-email', '', 'b@gmail.com'])
        );
    }

    /**
     * Drive permission payloads.
     */
    public function test_build_permission_payload(): void {
        $this->assertSame('domain', api::build_permission_payload('domain', 'example.org')['type']);
        $this->assertSame('a@x.br', api::build_permission_payload('user', 'a@x.br')['emailAddress']);
        $this->assertSame('anyone', api::build_permission_payload('anyone')['type']);
    }

    /**
     * Paginated lists are merged and error bodies become api_exception.
     */
    public function test_request(): void {
        $client = new class {
            /** @var string[] */
            public array $urls = [];
            /** @var int */
            public int $code = 200;
            /**
             * Fake setHeader.
             * @param string $header
             */
            public function setHeader($header): void {
            }
            /**
             * Fake GET with two pages.
             * @param string $url
             * @return string
             */
            public function get($url): string {
                $this->urls[] = $url;
                return count($this->urls) === 1
                    ? '{"recordings":[{"name":"r1"}],"nextPageToken":"t"}'
                    : '{"recordings":[{"name":"r2"}]}';
            }
            /**
             * Fake POST that fails.
             * @return string
             */
            public function post(): string {
                $this->code = 403;
                return '{"error":{"code":403,"status":"PERMISSION_DENIED"}}';
            }
            /**
             * Fake info.
             * @return array
             */
            public function get_info(): array {
                return ['http_code' => $this->code];
            }
            /**
             * Fake errno.
             * @return int
             */
            public function get_errno(): int {
                return 0;
            }
        };
        $api = new api($client);

        $names = array_map(fn($r) => $r->name, $api->meet_list_recordings('conferenceRecords/abc'));
        $this->assertSame(['r1', 'r2'], $names);
        $this->assertStringContainsString('pageToken=t', $client->urls[1]);

        try {
            $api->meet_create_space(api::build_space_payload(true));
            $this->fail('Exception expected');
        } catch (api_exception $e) {
            $this->assertSame(403, $e->httpcode);
            $this->assertSame('PERMISSION_DENIED', $e->googlestatus);
        }
    }
}
