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
 * Plugin upgrade steps are defined here.
 *
 * @package     mod_googlemeet
 * @category    upgrade
 * @copyright   2020 Rone Santos <ronefel@hotmail.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Execute mod_googlemeet upgrade from the given old version.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_googlemeet_upgrade($oldversion) {
    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2023042200) {

        // Define field eventid to be added to googlemeet.
        $table = new xmldb_table('googlemeet');
        $field = new xmldb_field('eventid', XMLDB_TYPE_CHAR, '100', null, null, null, null, 'timemodified');

        // Conditionally launch add field eventid.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2023042200, 'googlemeet');
    }

    if ($oldversion < 2025121402) {

        // Define table googlemeet_holidays to be created.
        $table = new xmldb_table('googlemeet_holidays');

        // Adding fields to table googlemeet_holidays.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('googlemeetid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('name', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('startdate', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('enddate', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table googlemeet_holidays.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('googlemeetidfk', XMLDB_KEY_FOREIGN, ['googlemeetid'], 'googlemeet', ['id']);

        // Conditionally launch create table for googlemeet_holidays.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2025121402, 'googlemeet');
    }

    if ($oldversion < 2025121403) {

        // Define table googlemeet_cancelled to be created.
        $table = new xmldb_table('googlemeet_cancelled');

        // Adding fields to table googlemeet_cancelled.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('googlemeetid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('cancelleddate', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('reason', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table googlemeet_cancelled.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('googlemeetidfk', XMLDB_KEY_FOREIGN, ['googlemeetid'], 'googlemeet', ['id']);

        // Conditionally launch create table for googlemeet_cancelled.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2025121403, 'googlemeet');
    }

    if ($oldversion < 2025121404) {

        // Define field maxupcomingevents to be added to googlemeet.
        $table = new xmldb_table('googlemeet');
        $field = new xmldb_field('maxupcomingevents', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '3', 'eventid');

        // Conditionally launch add field maxupcomingevents.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2025121404, 'googlemeet');
    }

    if ($oldversion < 2025121500) {

        // Define table googlemeet_ai_analysis to be created.
        $table = new xmldb_table('googlemeet_ai_analysis');

        // Adding fields to table googlemeet_ai_analysis.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('recordingid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('summary', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('keypoints', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('transcript', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('topics', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('language', XMLDB_TYPE_CHAR, '10', null, null, null, null);
        $table->add_field('status', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'pending');
        $table->add_field('error', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('aimodel', XMLDB_TYPE_CHAR, '50', null, null, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table googlemeet_ai_analysis.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('recordingidfk', XMLDB_KEY_FOREIGN_UNIQUE, ['recordingid'], 'googlemeet_recordings', ['id']);

        // Adding indexes to table googlemeet_ai_analysis.
        $table->add_index('status', XMLDB_INDEX_NOTUNIQUE, ['status']);

        // Conditionally launch create table for googlemeet_ai_analysis.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2025121500, 'googlemeet');
    }

    if ($oldversion < 2025121501) {
        // Add transcript field to googlemeet_recordings table.
        $table = new xmldb_table('googlemeet_recordings');
        $field = new xmldb_field('transcripttext', XMLDB_TYPE_TEXT, null, null, null, null, null, 'webviewlink');

        // Conditionally launch add field transcripttext.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Add transcriptfileid field to store the Drive file ID of the transcript.
        $field2 = new xmldb_field('transcriptfileid', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'transcripttext');
        if (!$dbman->field_exists($table, $field2)) {
            $dbman->add_field($table, $field2);
        }

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2025121501, 'googlemeet');
    }

    if ($oldversion < 2025121502) {

        // Define field maxrecordings to be added to googlemeet.
        $table = new xmldb_table('googlemeet');
        $field = new xmldb_field('maxrecordings', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '5', 'maxupcomingevents');

        // Conditionally launch add field maxrecordings.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Define field recordingsorder to be added to googlemeet.
        $field2 = new xmldb_field('recordingsorder', XMLDB_TYPE_CHAR, '4', null, XMLDB_NOTNULL, null, 'DESC', 'maxrecordings');

        // Conditionally launch add field recordingsorder.
        if (!$dbman->field_exists($table, $field2)) {
            $dbman->add_field($table, $field2);
        }

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2025121502, 'googlemeet');
    }

    if ($oldversion < 2025121503) {

        // Increase eventid field length from 100 to 255 chars.
        // Google Calendar Event IDs can be up to 1024 chars.
        $table = new xmldb_table('googlemeet');
        $field = new xmldb_field('eventid', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'timemodified');

        // Change field precision.
        $dbman->change_field_precision($table, $field);

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2025121503, 'googlemeet');
    }

    if ($oldversion < 2025121705) {

        // Define field recordingfilter to be added to googlemeet.
        $table = new xmldb_table('googlemeet');
        $field = new xmldb_field('recordingfilter', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'recordingsorder');

        // Conditionally launch add field recordingfilter.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2025121705, 'googlemeet');
    }

    if ($oldversion < 2025122900) {

        // Add missing indexes for performance optimization.
        // These indexes improve JOIN and WHERE clause performance on foreign key columns.

        // Index on googlemeet_events.googlemeetid.
        $table = new xmldb_table('googlemeet_events');
        $index = new xmldb_index('googlemeetid', XMLDB_INDEX_NOTUNIQUE, ['googlemeetid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Index on googlemeet_recordings.googlemeetid.
        $table = new xmldb_table('googlemeet_recordings');
        $index = new xmldb_index('googlemeetid', XMLDB_INDEX_NOTUNIQUE, ['googlemeetid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Indexes on googlemeet_notify_done.eventid and userid.
        $table = new xmldb_table('googlemeet_notify_done');
        $index = new xmldb_index('eventid', XMLDB_INDEX_NOTUNIQUE, ['eventid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }
        $index = new xmldb_index('userid', XMLDB_INDEX_NOTUNIQUE, ['userid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Index on googlemeet_holidays.googlemeetid.
        $table = new xmldb_table('googlemeet_holidays');
        $index = new xmldb_index('googlemeetid', XMLDB_INDEX_NOTUNIQUE, ['googlemeetid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Index on googlemeet_cancelled.googlemeetid.
        $table = new xmldb_table('googlemeet_cancelled');
        $index = new xmldb_index('googlemeetid', XMLDB_INDEX_NOTUNIQUE, ['googlemeetid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2025122900, 'googlemeet');
    }

    if ($oldversion < 2026042201) {

        // Add autosynchours to googlemeet (0 = disabled, else hours after session end to auto-sync).
        $table = new xmldb_table('googlemeet');
        $field = new xmldb_field('autosynchours', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '0', 'recordingfilter');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Add autosynced to googlemeet_events (timestamp of the auto-sync, 0 = not yet).
        $table = new xmldb_table('googlemeet_events');
        $field = new xmldb_field('autosynced', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'timemodified');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $index = new xmldb_index('autosynced', XMLDB_INDEX_NOTUNIQUE, ['autosynced']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Googlemeet savepoint reached.
        upgrade_mod_savepoint(true, 2026042201, 'googlemeet');
    }

    if ($oldversion < 2026051200) {
        $table = new xmldb_table('googlemeet_ai_analysis');
        $field = new xmldb_field('retrycount', XMLDB_TYPE_INTEGER, '3', null, XMLDB_NOTNULL, null, '0', 'aimodel');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $field = new xmldb_field('nextretry', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'retrycount');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_mod_savepoint(true, 2026051200, 'googlemeet');
    }

    if ($oldversion < 2026053000) {
        // Auto-sync retry bookkeeping used by the process_autosync task. These columns were
        // referenced by the task code before the schema existed, which made the task crash.
        $table = new xmldb_table('googlemeet_events');

        $field = new xmldb_field('syncattempts', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'autosynced');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $field = new xmldb_field('nextsyncattempt', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'syncattempts');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_mod_savepoint(true, 2026053000, 'googlemeet');
    }

    if ($oldversion < 2026060100) {
        // The originalname column is NOT NULL but had no default, so creating an activity
        // without a Google login (the only path that sets originalname) failed the insert
        // on strict DBs. Give it an empty-string default so inserts always succeed.
        $table = new xmldb_table('googlemeet');
        $field = new xmldb_field('originalname', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, '', 'name');
        if ($dbman->field_exists($table, $field)) {
            $dbman->change_field_default($table, $field);
        }

        upgrade_mod_savepoint(true, 2026060100, 'googlemeet');
    }

    if ($oldversion < 2026060101) {
        // Reconcile pre-existing schema drift flagged by check_database_schema.php on installs that
        // were upgraded (rather than freshly installed) across earlier versions.

        // 1) googlemeet_notify_done: the composite UNIQUE (eventid, userid) index from install.xml
        //    was never added by an upgrade step (only the single-column indexes were), so upgraded
        //    sites lack it. Remove any duplicate (eventid, userid) rows first — keeping the lowest
        //    id — so the unique index can be created safely, then add it if missing.
        $DB->execute("DELETE FROM {googlemeet_notify_done}
                       WHERE id NOT IN (
                           SELECT minid FROM (
                               SELECT MIN(id) AS minid
                                 FROM {googlemeet_notify_done}
                             GROUP BY eventid, userid
                           ) keepers
                       )");

        $table = new xmldb_table('googlemeet_notify_done');
        $index = new xmldb_index('eventid_userid', XMLDB_INDEX_UNIQUE, ['eventid', 'userid']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // 2) googlemeet_events.syncattempts: align the integer length with install.xml (10) on
        //    sites where it was created narrower.
        $table = new xmldb_table('googlemeet_events');
        $field = new xmldb_field('syncattempts', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'autosynced');
        if ($dbman->field_exists($table, $field)) {
            $dbman->change_field_precision($table, $field);
        }

        upgrade_mod_savepoint(true, 2026060101, 'googlemeet');
    }

    if ($oldversion < 2026060102) {
        // Per-user subscriptions for "new recording available" messages.
        $table = new xmldb_table('googlemeet_recording_subs');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('googlemeetid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('googlemeetidfk', XMLDB_KEY_FOREIGN, ['googlemeetid'], 'googlemeet', ['id']);

        $table->add_index('googlemeetid_userid', XMLDB_INDEX_UNIQUE, ['googlemeetid', 'userid']);
        $table->add_index('userid', XMLDB_INDEX_NOTUNIQUE, ['userid']);

        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_mod_savepoint(true, 2026060102, 'googlemeet');
    }

    if ($oldversion < 2026062500) {
        // Add Gemini meeting-notes columns to recordings.
        $table = new xmldb_table('googlemeet_recordings');

        $field = new xmldb_field('notestext', XMLDB_TYPE_TEXT, null, null, null, null, null, 'transcriptfileid');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $field = new xmldb_field('notesdocid', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'notestext');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_mod_savepoint(true, 2026062500, 'googlemeet');
    }

    if ($oldversion < 2026070201) {
        // Soft-delete support for recordings. Sync now moves missing Drive files to
        // a teacher trash instead of physically deleting the recording and its AI analysis.
        $table = new xmldb_table('googlemeet_recordings');

        $field = new xmldb_field('deleted', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'visible');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $field = new xmldb_field('timedeleted', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'deleted');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $index = new xmldb_index('googlemeetid_createdtime', XMLDB_INDEX_NOTUNIQUE, ['googlemeetid', 'createdtime']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        upgrade_mod_savepoint(true, 2026070201, 'googlemeet');
    }

    if ($oldversion < 2026070501) {
        // Per-user recording viewing progress for the redesigned classroom.
        $table = new xmldb_table('googlemeet_recording_progress');

        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('recordingid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('watchedseconds', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('completed', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('recordingidfk', XMLDB_KEY_FOREIGN, ['recordingid'], 'googlemeet_recordings', ['id']);
        $table->add_key('useridfk', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);

        $table->add_index('recordingid_userid', XMLDB_INDEX_UNIQUE, ['recordingid', 'userid']);

        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_mod_savepoint(true, 2026070501, 'googlemeet');
    }

    if ($oldversion < 2026070502) {
        // Timestamped lesson chapters generated from the existing AI transcript.
        $table = new xmldb_table('googlemeet_ai_analysis');
        $field = new xmldb_field('chapters', XMLDB_TYPE_TEXT, null, null, null, null, null, 'topics');

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_mod_savepoint(true, 2026070502, 'googlemeet');
    }

    if ($oldversion < 2026100903) {
        // Lessons per page: the old default (5) forced students to page through long courses.
        // New default 12; instances still on the old default 5 move to 12, any other explicit choice is kept.
        $table = new xmldb_table('googlemeet');
        $field = new xmldb_field('maxrecordings', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '12', 'maxupcomingevents');
        if ($dbman->field_exists($table, $field)) {
            $dbman->change_field_default($table, $field);
        }
        $DB->set_field('googlemeet', 'maxrecordings', 12, ['maxrecordings' => 5]);

        upgrade_mod_savepoint(true, 2026100903, 'googlemeet');
    }

    if ($oldversion < 2026101001) {
        // ANA-05: persist student practice attempts.
        $table = new xmldb_table('googlemeet_practice_attempts');

        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('googlemeetid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('recordingid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('questionid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('correct', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('googlemeetidfk', XMLDB_KEY_FOREIGN, ['googlemeetid'], 'googlemeet', ['id']);
        $table->add_key('recordingidfk', XMLDB_KEY_FOREIGN, ['recordingid'], 'googlemeet_recordings', ['id']);
        $table->add_key('questionidfk', XMLDB_KEY_FOREIGN, ['questionid'], 'question', ['id']);
        $table->add_key('useridfk', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);

        $table->add_index('googlemeetid_userid_questionid', XMLDB_INDEX_NOTUNIQUE, ['googlemeetid', 'userid', 'questionid']);

        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_mod_savepoint(true, 2026101001, 'googlemeet');
    }

    // Track w2-data.
    if ($oldversion < 2026101100) {
        // DAT-05: numeric duration of recordings, parsed from the "h:mm:ss" text.
        $table = new xmldb_table('googlemeet_recordings');
        $field = new xmldb_field('durationseconds', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'duration');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $index = new xmldb_index('googlemeetid_deleted_createdtime', XMLDB_INDEX_NOTUNIQUE,
            ['googlemeetid', 'deleted', 'createdtime']);
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        global $CFG;
        require_once($CFG->dirroot . '/mod/googlemeet/lib.php');
        $rs = $DB->get_recordset_select('googlemeet_recordings', 'durationseconds IS NULL', null, '', 'id, duration');
        $unparsed = 0;
        foreach ($rs as $row) {
            $seconds = googlemeet_recording_duration_to_seconds($row->duration);
            if ($seconds > 0) {
                $DB->set_field('googlemeet_recordings', 'durationseconds', $seconds, ['id' => $row->id]);
            } else {
                $unparsed++;
            }
        }
        $rs->close();
        if ($unparsed) {
            mtrace("mod_googlemeet: {$unparsed} recording duration(s) could not be parsed; durationseconds left NULL.");
        }

        upgrade_mod_savepoint(true, 2026101100, 'googlemeet');
    }

    if ($oldversion < 2026101101) {
        // DAT-06: stale recurrence alert state moves from config_plugins (stalealert_<id>) to a column.
        $table = new xmldb_table('googlemeet');
        $field = new xmldb_field('stalealerttime', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'autosynchours');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $records = $DB->get_records_select('config_plugins',
            'plugin = :plugin AND ' . $DB->sql_like('name', ':pattern'),
            ['plugin' => 'googlemeet', 'pattern' => 'stalealert\_%'], '', 'id, name, value');
        foreach ($records as $rec) {
            $gmid = substr($rec->name, strlen('stalealert_'));
            if (ctype_digit($gmid) && $DB->record_exists('googlemeet', ['id' => (int)$gmid])) {
                $DB->set_field('googlemeet', 'stalealerttime', (int)$rec->value, ['id' => (int)$gmid]);
            }
            unset_config($rec->name, 'googlemeet');
        }

        upgrade_mod_savepoint(true, 2026101101, 'googlemeet');
    }

    // track: w2-notify (savepoints 2026101110-2026101119).
    if ($oldversion < 2026101110) {
        // NOT-04: optional second reminder N hours before each session (0 = off).
        $table = new xmldb_table('googlemeet');
        $field = new xmldb_field('notifyhoursbefore', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '0', 'stalealerttime');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_mod_savepoint(true, 2026101110, 'googlemeet');
    }

    if ($oldversion < 2026101111) {
        // NOT-04: dedupe each reminder kind separately (minutes-before = 0, hours-before = 1).
        $table = new xmldb_table('googlemeet_notify_done');

        $oldindex = new xmldb_index('eventid_userid', XMLDB_INDEX_UNIQUE, ['eventid', 'userid']);
        if ($dbman->index_exists($table, $oldindex)) {
            $dbman->drop_index($table, $oldindex);
        }

        $field = new xmldb_field('kind', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'userid');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $newindex = new xmldb_index('eventid_userid_kind', XMLDB_INDEX_UNIQUE, ['eventid', 'userid', 'kind']);
        if (!$dbman->index_exists($table, $newindex)) {
            $dbman->add_index($table, $newindex);
        }

        upgrade_mod_savepoint(true, 2026101111, 'googlemeet');
    }

    // track: w2-aireview.
    if ($oldversion < 2026101120) {
        // IA-04: teacher review of AI content before students see it.
        $table = new xmldb_table('googlemeet_ai_analysis');
        $fields = [
            new xmldb_field('reviewed', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'timemodified'),
            new xmldb_field('timereviewed', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'reviewed'),
            new xmldb_field('reviewedby', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'timereviewed'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        // Everything that exists today is already visible to students: keep it that way. Only
        // analyses generated (or regenerated) from now on wait for a teacher review. reviewedby 0 = system.
        $DB->execute("UPDATE {googlemeet_ai_analysis} SET reviewed = 1, timereviewed = :now WHERE reviewed = 0",
            ['now' => time()]);
        if (get_config('googlemeet', 'requireaireview') === false) {
            set_config('requireaireview', 1, 'googlemeet');
        }

        upgrade_mod_savepoint(true, 2026101120, 'googlemeet');
    }

    // track: w2-calsync.
    if ($oldversion < 2026101130) {
        // PERF-02 / DAT-04 / OPS-04: operational sync log.
        $table = new xmldb_table('googlemeet_sync_log');

        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('googlemeetid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('kind', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, null);
        $table->add_field('status', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timequeued', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timestarted', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timefinished', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('stats', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('message', XMLDB_TYPE_TEXT, null, null, null, null, null);

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        $table->add_index('googlemeetid_kind', XMLDB_INDEX_NOTUNIQUE, ['googlemeetid', 'kind']);
        $table->add_index('timequeued', XMLDB_INDEX_NOTUNIQUE, ['timequeued']);

        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_mod_savepoint(true, 2026101130, 'googlemeet');
    }

    // track: w2-completion.
    if ($oldversion < 2026101140) {
        // ANA-01 custom completion rules + ANA-03 per-activity attendance opt-in.
        $table = new xmldb_table('googlemeet');
        $fields = [
            new xmldb_field('completionrecordings', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '0'),
            new xmldb_field('completionwatchpercent', XMLDB_TYPE_INTEGER, '3', null, XMLDB_NOTNULL, null, '0'),
            new xmldb_field('completionpractice', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '0'),
            new xmldb_field('attendanceenabled', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }

        upgrade_mod_savepoint(true, 2026101140, 'googlemeet');
    }

    if ($oldversion < 2026101141) {
        // ANA-03: attendance read from the Google Meet REST API.
        $table = new xmldb_table('googlemeet_attendance');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('googlemeetid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('eventid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('email', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('displayname', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('googleuserid', XMLDB_TYPE_CHAR, '100', null, null, null, null);
        $table->add_field('participanttype', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'signedin');
        $table->add_field('matchedby', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timejoined', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timeleft', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('durationseconds', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('sessions', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('googlemeetidfk', XMLDB_KEY_FOREIGN, ['googlemeetid'], 'googlemeet', ['id']);
        $table->add_key('eventidfk', XMLDB_KEY_FOREIGN, ['eventid'], 'googlemeet_events', ['id']);
        $table->add_index('googlemeetid_userid', XMLDB_INDEX_NOTUNIQUE, ['googlemeetid', 'userid']);
        $table->add_index('googleuserid', XMLDB_INDEX_NOTUNIQUE, ['googleuserid']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        $table = new xmldb_table('googlemeet_attendance_sync');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('googlemeetid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('eventid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('status', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'pending');
        $table->add_field('attempts', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('nextattempt', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('conferences', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('participants', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('matched', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('message', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('googlemeetidfk', XMLDB_KEY_FOREIGN, ['googlemeetid'], 'googlemeet', ['id']);
        $table->add_key('eventidfk', XMLDB_KEY_FOREIGN_UNIQUE, ['eventid'], 'googlemeet_events', ['id']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_mod_savepoint(true, 2026101141, 'googlemeet');
    }


    // Integration of wave 2 (2.30.0).
    if ($oldversion < 2026101190) {
        // OPS-03 safety: only recordings a teacher moved to the trash by hand are purged automatically.
        // Rows the Drive sync trashed (file missing from the listing) are never purged.
        $table = new xmldb_table('googlemeet_recordings');
        $field = new xmldb_field('trashreason', XMLDB_TYPE_CHAR, '10', null, XMLDB_NOTNULL, null, null, 'timedeleted');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);

            // The trash that already exists cannot tell who trashed what: treat it as sync-trashed
            // (never purged) and restart its clock, so any later manual decision gets a full grace period.
            $DB->execute("UPDATE {googlemeet_recordings}
                             SET trashreason = :reason, timedeleted = :now
                           WHERE deleted = 1", ['reason' => 'sync', 'now' => time()]);
        }

        upgrade_mod_savepoint(true, 2026101190, 'googlemeet');
    }

    if ($oldversion < 2026101191) {
        // NOT-03: db/messages.php defaults only apply to new providers. Permit and enable the
        // Moodle app push (airnotifier) for the class reminder and new recording providers that
        // already exist, so the push actually reaches students' devices.
        if ($DB->record_exists('message_processors', ['name' => 'airnotifier'])) {
            foreach (['notification', 'recordingavailable'] as $provider) {
                $base = 'mod_googlemeet_' . $provider;
                set_config('airnotifier_provider_' . $base . '_locked', 0, 'message');
                $enabledname = 'message_provider_' . $base . '_enabled';
                $enabled = (string)get_config('message', $enabledname);
                $list = array_filter(array_map('trim', explode(',', $enabled)));
                if (!in_array('airnotifier', $list, true)) {
                    $list[] = 'airnotifier';
                    set_config($enabledname, implode(',', $list), 'message');
                }
            }
        }

        upgrade_mod_savepoint(true, 2026101191, 'googlemeet');
    }

    if ($oldversion < 2026121000) {
        // NIEAD/UFAC 3.0: central account mode (Meet API space, auto recording, co-hosts).
        $table = new xmldb_table('googlemeet');
        $fields = [
            new xmldb_field('spacename', XMLDB_TYPE_CHAR, '100', null, null, null, null, 'attendanceenabled'),
            new xmldb_field('meetingcode', XMLDB_TYPE_CHAR, '20', null, null, null, null, 'spacename'),
            new xmldb_field('autorecord', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'meetingcode'),
            new xmldb_field('syncparticipants', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'autorecord'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }

        $table = new xmldb_table('googlemeet_members');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('googlemeetid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('email', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $table->add_field('role', XMLDB_TYPE_CHAR, '10', null, XMLDB_NOTNULL, null, 'attendee');
        $table->add_field('membername', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('timesynced', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('googlemeetidfk', XMLDB_KEY_FOREIGN, ['googlemeetid'], 'googlemeet', ['id']);
        $table->add_key('useridfk', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
        $table->add_index('googlemeetid_email', XMLDB_INDEX_UNIQUE, ['googlemeetid', 'email']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_mod_savepoint(true, 2026121000, 'googlemeet');
    }

    return true;
}
