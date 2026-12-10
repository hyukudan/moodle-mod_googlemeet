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

/**
 * Spike: call each Google API used by the 3.x system mode and print the raw answers.
 *
 * Run as the web server user from the Moodle root (Moodle 5.1+: the folder that holds
 * config.php), for example:
 *
 *   php mod/googlemeet/cli/spike.php --check
 *   php mod/googlemeet/cli/spike.php --create-space
 *   php mod/googlemeet/cli/spike.php --event --space=spaces/abc --attendee=aluno@ufac.br
 *   php mod/googlemeet/cli/spike.php --cohost=prof@ufac.br --space=spaces/abc
 *   php mod/googlemeet/cli/spike.php --get-space=abc-mnop-xyz
 *   php mod/googlemeet/cli/spike.php --autorecord --space=spaces/abc
 *   php mod/googlemeet/cli/spike.php --recordings --space=spaces/abc
 *   php mod/googlemeet/cli/spike.php --participants --course=123
 *
 * Record the answers in docs/SPIKE.md. Never commit real e-mails or ids.
 *
 * @package     mod_googlemeet
 * @copyright   2026 NIEAD/UFAC
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

// Moodle 4.x: <root>/mod/googlemeet. Moodle 5.1+: <root>/public/mod/googlemeet.
foreach ([__DIR__ . '/../../../config.php', __DIR__ . '/../../../../config.php'] as $configfile) {
    if (file_exists($configfile)) {
        require($configfile);
        break;
    }
}
require_once($CFG->libdir . '/clilib.php');

use mod_googlemeet\local\google\api;
use mod_googlemeet\local\google\api_exception;
use mod_googlemeet\local\google\system_client;
use mod_googlemeet\local\participants;

list($options, $unrecognized) = cli_get_params([
    'help' => false,
    'check' => false,
    'create-space' => false,
    'get-space' => '',
    'autorecord' => false,
    'cohost' => '',
    'event' => false,
    'attendee' => '',
    'recordings' => false,
    'participants' => false,
    'space' => '',
    'course' => 0,
], ['h' => 'help']);

if ($options['help'] || $unrecognized) {
    $lines = file(__FILE__);
    cli_writeln(implode('', array_slice($lines, 17, 14)));
    exit(0);
}

/**
 * Print a value as pretty JSON.
 *
 * @param mixed $value
 */
function spike_dump($value): void {
    cli_writeln(json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}

/**
 * Run a step and print the answer or the Google error.
 *
 * @param string $label
 * @param callable $call
 */
function spike_step(string $label, callable $call): void {
    cli_heading($label);
    try {
        spike_dump($call());
    } catch (api_exception $e) {
        cli_problem($e->getMessage());
        cli_writeln($e->debuginfo);
    }
}

if ($options['check']) {
    cli_heading('Configuration');
    $issuer = system_client::get_issuer();
    spike_dump([
        'mode' => system_client::get_mode(),
        'issuer' => $issuer ? $issuer->get('name') : null,
        'systemaccountconnected' => $issuer ? $issuer->is_system_account_connected() : false,
        'account' => system_client::get_account_email(),
        'requiredscopes' => system_client::scopes_string(),
        'enabled' => system_client::is_enabled(),
    ]);
    if ($issuer) {
        $account = \core\oauth2\system_account::get_record(['issuerid' => $issuer->get('id')]);
        cli_writeln('Granted scopes: ' . ($account ? $account->get('grantedscopes') : '-'));
    }
    exit(0);
}

$api = new api();
$space = $options['space'];

if ($options['create-space']) {
    spike_step('spaces.create (autorecord ON, moderation ON)', function() use ($api) {
        return $api->meet_create_space(api::build_space_payload(true, false, \mod_googlemeet\local\meeting_service::access_type()));
    });
}

if ($options['get-space']) {
    spike_step('spaces.get ' . $options['get-space'], function() use ($api, $options) {
        return $api->meet_get_space($options['get-space']);
    });
}

if ($options['autorecord'] && $space) {
    spike_step('spaces.patch autoRecordingGeneration=ON', function() use ($api, $space) {
        return $api->meet_patch_space($space, api::build_space_payload(true),
            'config.artifactConfig.recordingConfig.autoRecordingGeneration');
    });
}

if ($options['cohost'] && $space) {
    spike_step('spaces.members.create COHOST ' . $options['cohost'], function() use ($api, $space, $options) {
        return $api->meet_create_member($space, $options['cohost']);
    });
    spike_step('spaces.members.list', function() use ($api, $space) {
        return $api->meet_list_members($space);
    });
}

if ($options['event'] && $space) {
    spike_step('calendar events.insert linked to ' . $space . ' (plan A)', function() use ($api, $space, $options) {
        $s = $api->meet_get_space($space);
        $start = new DateTime('+1 day');
        $end = (clone $start)->modify('+1 hour');
        $tz = core_date::get_server_timezone();
        $body = array_merge([
            'summary' => 'mod_googlemeet spike',
            'description' => 'Test event, safe to delete.',
            'start' => ['dateTime' => $start->format('Y-m-d\TH:i:00'), 'timeZone' => $tz],
            'end' => ['dateTime' => $end->format('Y-m-d\TH:i:00'), 'timeZone' => $tz],
            'attendees' => api::build_attendees($options['attendee'] ? [$options['attendee']] : []),
        ], \mod_googlemeet\local\meeting_service::conference_for_space($s->meetingUri, $s->meetingCode));
        $event = $api->calendar_insert_event($body, false);
        return ['id' => $event->id, 'hangoutLink' => $event->hangoutLink ?? null,
            'conferenceData' => $event->conferenceData ?? null, 'expectedUri' => $s->meetingUri];
    });
}

if ($options['recordings'] && $space) {
    spike_step('conferenceRecords + recordings of ' . $space, function() use ($api, $space) {
        $out = [];
        foreach ($api->meet_list_conference_records($space) as $conference) {
            $out[$conference->name] = $api->meet_list_recordings($conference->name);
        }
        return $out;
    });
}

if ($options['participants'] && $options['course']) {
    cli_heading('Desired participants (e-mails masked)');
    $desired = participants::get_desired(context_course::instance((int) $options['course']));
    $masked = [];
    foreach ($desired as $email => $info) {
        $masked[preg_replace('/^(.).*(@.*)$/', '$1***$2', $email)] = $info['role'];
    }
    spike_dump(['total' => count($desired), 'participants' => $masked]);
}
