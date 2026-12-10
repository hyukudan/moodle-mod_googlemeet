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
 * Privacy Subsystem implementation for mod_googlemeet.
 *
 * @package     mod_googlemeet
 * @copyright   2020 Rone Santos <ronefel@hotmail.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace mod_googlemeet\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\helper;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * The mod_googlemeet module does not store any data.
 */
class provider implements
        // This plugin does store personal user data.
        \core_privacy\local\metadata\provider,

        // This plugin is a core_user_data_provider.
        \core_privacy\local\request\plugin\provider,

        // This plugin is capable of determining which users have data within it.
        \core_privacy\local\request\core_userlist_provider,

        // This plugin stores user preferences (last chapter/timestamp jumped to per recording).
        \core_privacy\local\request\user_preference_provider {

    /** @var string Prefix of the per-recording "last jump" user preference. */
    const LASTJUMP_PREFIX = 'mod_googlemeet_lastjump_';

    /** @var string Prefix of the per-recording key points checklist preference. */
    const KEYPOINTS_PREFIX = 'mod_googlemeet_kp_';

    /**
     * Return the fields which contain personal data.
     *
     * @param collection $collection a reference to the collection to use to store the metadata.
     * @return collection the updated collection of metadata items.
     */
    public static function get_metadata(collection $collection) : collection {
        // Per-user notification dispatch log.
        $collection->add_database_table(
            'googlemeet_notify_done',
            [
                'eventid' => 'privacy:metadata:googlemeet_notify_done:eventid',
                'userid' => 'privacy:metadata:googlemeet_notify_done:userid',
                'kind' => 'privacy:metadata:googlemeet_notify_done:kind',
                'timesent' => 'privacy:metadata:googlemeet_notify_done:timesent',
            ],
            'privacy:metadata:googlemeet_notify_done'
        );

        $collection->add_database_table(
            'googlemeet_members',
            [
                'googlemeetid' => 'privacy:metadata:googlemeet_members:googlemeetid',
                'userid' => 'privacy:metadata:googlemeet_members:userid',
                'email' => 'privacy:metadata:googlemeet_members:email',
                'role' => 'privacy:metadata:googlemeet_members:role',
            ],
            'privacy:metadata:googlemeet_members'
        );

        $collection->add_database_table(
            'googlemeet_recording_subs',
            [
                'googlemeetid' => 'privacy:metadata:googlemeet_recording_subs:googlemeetid',
                'userid' => 'privacy:metadata:googlemeet_recording_subs:userid',
                'timecreated' => 'privacy:metadata:googlemeet_recording_subs:timecreated',
            ],
            'privacy:metadata:googlemeet_recording_subs'
        );

        $collection->add_database_table(
            'googlemeet_recording_progress',
            [
                'recordingid' => 'privacy:metadata:googlemeet_recording_progress:recordingid',
                'userid' => 'privacy:metadata:googlemeet_recording_progress:userid',
                'watchedseconds' => 'privacy:metadata:googlemeet_recording_progress:watchedseconds',
                'completed' => 'privacy:metadata:googlemeet_recording_progress:completed',
                'timecreated' => 'privacy:metadata:googlemeet_recording_progress:timecreated',
                'timemodified' => 'privacy:metadata:googlemeet_recording_progress:timemodified',
            ],
            'privacy:metadata:googlemeet_recording_progress'
        );

        // ANA-05: one row per student practice answer.
        $collection->add_database_table(
            'googlemeet_practice_attempts',
            [
                'recordingid' => 'privacy:metadata:googlemeet_practice_attempts:recordingid',
                'questionid' => 'privacy:metadata:googlemeet_practice_attempts:questionid',
                'userid' => 'privacy:metadata:googlemeet_practice_attempts:userid',
                'correct' => 'privacy:metadata:googlemeet_practice_attempts:correct',
                'timecreated' => 'privacy:metadata:googlemeet_practice_attempts:timecreated',
            ],
            'privacy:metadata:googlemeet_practice_attempts'
        );

        // The plugin authenticates against Google using the per-user OAuth 2 tokens managed
        // by the core_oauth2 subsystem (see \core\oauth2\api::get_user_oauth_client). Those
        // tokens are personal data, but they are stored and managed by the subsystem, which
        // is responsible for exporting and deleting them.
        $collection->add_subsystem_link(
            'core_oauth2',
            [],
            'privacy:metadata:core_oauth2'
        );

        // The googlemeet table stores the email address of the Google account that created
        // the Meet room (creatoremail). It is an activity-level property rather than a record
        // keyed to a Moodle userid, so it cannot be reliably exported or deleted per user; it
        // is declared here for transparency.
        $collection->add_database_table(
            'googlemeet',
            [
                'creatoremail' => 'privacy:metadata:googlemeet:creatoremail',
            ],
            'privacy:metadata:googlemeet'
        );

        // The googlemeet_ai_analysis table stores AI-generated material derived from the
        // recordings (summary, key points, topics and a transcript). The transcript may
        // incidentally contain the names or voices of session participants. The table has no
        // userid column (it is keyed only to a recording), so this data is not associated with
        // an individual Moodle user and cannot be exported or deleted per user; it is declared
        // here for transparency.
        $collection->add_database_table(
            'googlemeet_ai_analysis',
            [
                'summary' => 'privacy:metadata:googlemeet_ai_analysis:summary',
                'keypoints' => 'privacy:metadata:googlemeet_ai_analysis:keypoints',
                'topics' => 'privacy:metadata:googlemeet_ai_analysis:topics',
                'chapters' => 'privacy:metadata:googlemeet_ai_analysis:chapters',
                'transcript' => 'privacy:metadata:googlemeet_ai_analysis:transcript',
                // IA-04: the teacher who published the AI content to students (exported/anonymised per user).
                'reviewedby' => 'privacy:metadata:googlemeet_ai_analysis:reviewedby',
                'timereviewed' => 'privacy:metadata:googlemeet_ai_analysis:timereviewed',
            ],
            'privacy:metadata:googlemeet_ai_analysis'
        );

        // The googlemeet_recordings table stores, per recording, the Drive file/link identifiers
        // and the original Google Meet transcript text. The transcript may contain the names and
        // speech of session participants. The table is keyed only to a recording (no userid
        // column), so this data is not associated with an individual Moodle user and cannot be
        // exported or deleted per user; it is declared here for transparency.
        $collection->add_database_table(
            'googlemeet_recordings',
            [
                'name' => 'privacy:metadata:googlemeet_recordings:name',
                'webviewlink' => 'privacy:metadata:googlemeet_recordings:webviewlink',
                'transcripttext' => 'privacy:metadata:googlemeet_recordings:transcripttext',
                'transcriptfileid' => 'privacy:metadata:googlemeet_recordings:transcriptfileid',
                'notestext' => 'privacy:metadata:googlemeet_recordings:notestext',
                'notesdocid' => 'privacy:metadata:googlemeet_recordings:notesdocid',
            ],
            'privacy:metadata:googlemeet_recordings'
        );

        // Recording transcripts and, as a last-resort fallback, the full recording video are
        // sent to the Google Gemini API for analysis. These may contain personal data such as
        // the names and voices of session participants.
        $collection->add_external_location_link(
            'google_gemini',
            [
                'transcript' => 'privacy:metadata:google_gemini:transcript',
                'video' => 'privacy:metadata:google_gemini:video',
            ],
            'privacy:metadata:google_gemini'
        );

        // The plugin reads recordings from Google Drive and creates/reads calendar events
        // (including the Meet room) in Google Calendar on behalf of the authenticated user.
        $collection->add_external_location_link(
            'google_drive',
            [
                'userid' => 'privacy:metadata:google_drive:userid',
            ],
            'privacy:metadata:google_drive'
        );

        $collection->add_external_location_link(
            'google_calendar',
            [
                'userid' => 'privacy:metadata:google_calendar:userid',
            ],
            'privacy:metadata:google_calendar'
        );

        $collection->add_user_preference(self::LASTJUMP_PREFIX . '<recordingid>',
            'privacy:metadata:preference:lastjump');
        $collection->add_user_preference(self::KEYPOINTS_PREFIX . '<recordingid>',
            'privacy:metadata:preference:keypoints');

        // ANA-03 (track: w2-completion): real attendance read from Google Meet.
        \mod_googlemeet\local\attendance\privacy::add_metadata($collection);

        return $collection;
    }

    /**
     * Get the list of contexts that contain user information for the specified user.
     *
     * @param   int           $userid       The user to search.
     * @return  contextlist   $contextlist  The list of contexts used in this plugin.
     */
    public static function get_contexts_for_userid(int $userid) : contextlist {

        $sql = "SELECT c.id
                  FROM {context} c
            INNER JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel1
            INNER JOIN {modules} m ON m.id = cm.module AND m.name = :modname1
            INNER JOIN {googlemeet} g ON g.id = cm.instance
            INNER JOIN {googlemeet_events} ge ON ge.googlemeetid = g.id
            INNER JOIN {googlemeet_notify_done} gnd ON gnd.eventid = ge.id
                 WHERE gnd.userid = :userid1
                 UNION
                SELECT c.id
                  FROM {context} c
            INNER JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel2
            INNER JOIN {modules} m ON m.id = cm.module AND m.name = :modname2
            INNER JOIN {googlemeet} g ON g.id = cm.instance
            INNER JOIN {googlemeet_recording_subs} grs ON grs.googlemeetid = g.id
                 WHERE grs.userid = :userid2
                 UNION
                SELECT c.id
                  FROM {context} c
            INNER JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel3
            INNER JOIN {modules} m ON m.id = cm.module AND m.name = :modname3
            INNER JOIN {googlemeet} g ON g.id = cm.instance
            INNER JOIN {googlemeet_recordings} gr ON gr.googlemeetid = g.id
            INNER JOIN {googlemeet_recording_progress} grp ON grp.recordingid = gr.id
                 WHERE grp.userid = :userid3
                 UNION
                SELECT c.id
                  FROM {context} c
            INNER JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel4
            INNER JOIN {modules} m ON m.id = cm.module AND m.name = :modname4
            INNER JOIN {googlemeet_practice_attempts} gpa ON gpa.googlemeetid = cm.instance
                 WHERE gpa.userid = :userid4
                 UNION
                SELECT c.id
                  FROM {context} c
            INNER JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel5
            INNER JOIN {modules} m ON m.id = cm.module AND m.name = :modname5
            INNER JOIN {googlemeet_recordings} gr5 ON gr5.googlemeetid = cm.instance
            INNER JOIN {googlemeet_ai_analysis} gaa ON gaa.recordingid = gr5.id
                 WHERE gaa.reviewedby = :userid5";

        $params = [
            'modname1' => 'googlemeet',
            'contextlevel1' => CONTEXT_MODULE,
            'userid1' => $userid,
            'modname2' => 'googlemeet',
            'contextlevel2' => CONTEXT_MODULE,
            'userid2' => $userid,
            'modname3' => 'googlemeet',
            'contextlevel3' => CONTEXT_MODULE,
            'userid3' => $userid,
            'modname4' => 'googlemeet',
            'contextlevel4' => CONTEXT_MODULE,
            'userid4' => $userid,
            'modname5' => 'googlemeet',
            'contextlevel5' => CONTEXT_MODULE,
            'userid5' => $userid,
        ];

        $contextlist = new contextlist();
        $contextlist->add_from_sql($sql, $params);
        \mod_googlemeet\local\attendance\privacy::add_contexts($contextlist, $userid);

        // NIEAD: Google participants pushed by the central account.
        $contextlist->add_from_sql("SELECT c.id
                  FROM {context} c
                  JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :ctxlevel
                  JOIN {modules} m ON m.id = cm.module AND m.name = 'googlemeet'
                  JOIN {googlemeet_members} gmm ON gmm.googlemeetid = cm.instance
                 WHERE gmm.userid = :memberuserid", ['ctxlevel' => CONTEXT_MODULE, 'memberuserid' => $userid]);

        return $contextlist;
    }

    /**
     * Get the list of users who have data within a context.
     *
     * @param userlist $userlist The userlist containing the list of users who have data in this context/plugin combination.
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();

        if (!$context instanceof \context_module) {
            return;
        }

        // Fetch all event notifications done.
        $sql = "SELECT gnd.userid
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modulename
                  JOIN {googlemeet} g ON g.id = cm.instance
                  JOIN {googlemeet_events} ge ON ge.googlemeetid = g.id
                  JOIN {googlemeet_notify_done} gnd ON gnd.eventid = ge.id
                 WHERE cm.id = :cmid";

        $params = [
            'cmid' => $context->instanceid,
            'modulename' => 'googlemeet',
        ];

        $userlist->add_from_sql('userid', $sql, $params);

        $sql = "SELECT gmm.userid
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modulename
                  JOIN {googlemeet_members} gmm ON gmm.googlemeetid = cm.instance
                 WHERE cm.id = :cmid";

        $userlist->add_from_sql('userid', $sql, $params);

        $sql = "SELECT grs.userid
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modulename
                  JOIN {googlemeet} g ON g.id = cm.instance
                  JOIN {googlemeet_recording_subs} grs ON grs.googlemeetid = g.id
                 WHERE cm.id = :cmid";

        $userlist->add_from_sql('userid', $sql, $params);

        $sql = "SELECT grp.userid
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modulename
                  JOIN {googlemeet} g ON g.id = cm.instance
                  JOIN {googlemeet_recordings} gr ON gr.googlemeetid = g.id
                  JOIN {googlemeet_recording_progress} grp ON grp.recordingid = gr.id
                 WHERE cm.id = :cmid";

        $userlist->add_from_sql('userid', $sql, $params);

        $sql = "SELECT gpa.userid
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modulename
                  JOIN {googlemeet_practice_attempts} gpa ON gpa.googlemeetid = cm.instance
                 WHERE cm.id = :cmid";

        $userlist->add_from_sql('userid', $sql, $params);

        // IA-04: teachers who published AI content.
        $sql = "SELECT gaa.reviewedby
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modulename
                  JOIN {googlemeet_recordings} gr ON gr.googlemeetid = cm.instance
                  JOIN {googlemeet_ai_analysis} gaa ON gaa.recordingid = gr.id
                 WHERE cm.id = :cmid AND gaa.reviewedby > 0";

        $userlist->add_from_sql('reviewedby', $sql, $params);

        \mod_googlemeet\local\attendance\privacy::add_users($userlist);
    }

    /**
     * Export all user data for the specified user, in the specified contexts, using the supplied exporter instance.
     *
     * @param approved_contextlist $contextlist The approved contexts to export information for.
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;

        if (!count($contextlist)) {
            return;
        }

        $user = $contextlist->get_user();

        list($contextsql, $contextparams) = $DB->get_in_or_equal($contextlist->get_contextids(), SQL_PARAMS_NAMED);

        $sql = "SELECT cm.id AS cmid,
                       gnd.timesent
                  FROM {context} c
            INNER JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel
            INNER JOIN {modules} m ON m.id = cm.module AND m.name = :modname
            INNER JOIN {googlemeet} g ON g.id = cm.instance
            INNER JOIN {googlemeet_events} ge ON ge.googlemeetid = g.id
            INNER JOIN {googlemeet_notify_done} gnd ON gnd.eventid = ge.id
                 WHERE c.id {$contextsql}
                   AND gnd.userid = :userid
              ORDER BY cm.id";

        $params = [
            'modname' => 'googlemeet',
            'contextlevel' => CONTEXT_MODULE,
            'userid' => $user->id
        ] + $contextparams;

        $notifications = $DB->get_recordset_sql($sql, $params);

        foreach ($notifications as $notification) {
            $notificationdata = [
                'timesent' => \core_privacy\local\request\transform::datetime($notification->timesent)
            ];

            $context = \context_module::instance($notification->cmid);

            $contextdata = helper::get_context_data($context, $user);
            $contextdata = (object)array_merge((array)$contextdata, $notificationdata);

            writer::with_context($context)->export_data([], $contextdata);
        }

        $notifications->close();

        $sql = "SELECT cm.id AS cmid,
                       grs.timecreated
                  FROM {context} c
            INNER JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel
            INNER JOIN {modules} m ON m.id = cm.module AND m.name = :modname
            INNER JOIN {googlemeet} g ON g.id = cm.instance
            INNER JOIN {googlemeet_recording_subs} grs ON grs.googlemeetid = g.id
                 WHERE c.id {$contextsql}
                   AND grs.userid = :userid
              ORDER BY cm.id";

        $subscriptions = $DB->get_recordset_sql($sql, $params);

        foreach ($subscriptions as $subscription) {
            $subscriptiondata = [
                'timecreated' => \core_privacy\local\request\transform::datetime($subscription->timecreated),
            ];

            $context = \context_module::instance($subscription->cmid);
            writer::with_context($context)->export_data(
                [get_string('recordingnotificationsubscription', 'googlemeet')],
                (object)$subscriptiondata
            );
        }

        $subscriptions->close();

        $sql = "SELECT cm.id AS cmid,
                       gr.id AS recordingid,
                       gr.name AS recordingname,
                       grp.watchedseconds,
                       grp.completed,
                       grp.timecreated,
                       grp.timemodified
                  FROM {context} c
            INNER JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel
            INNER JOIN {modules} m ON m.id = cm.module AND m.name = :modname
            INNER JOIN {googlemeet} g ON g.id = cm.instance
            INNER JOIN {googlemeet_recordings} gr ON gr.googlemeetid = g.id
            INNER JOIN {googlemeet_recording_progress} grp ON grp.recordingid = gr.id
                 WHERE c.id {$contextsql}
                   AND grp.userid = :userid
              ORDER BY cm.id, gr.createdtime";

        $progressrecords = $DB->get_recordset_sql($sql, $params);

        foreach ($progressrecords as $progress) {
            $progressdata = [
                'recordingid' => (int)$progress->recordingid,
                'recordingname' => $progress->recordingname,
                'watchedseconds' => (int)$progress->watchedseconds,
                'completed' => (bool)$progress->completed,
                'timecreated' => \core_privacy\local\request\transform::datetime($progress->timecreated),
                'timemodified' => \core_privacy\local\request\transform::datetime($progress->timemodified),
            ];

            $context = \context_module::instance($progress->cmid);
            writer::with_context($context)->export_related_data(
                [get_string('recordingprogress', 'googlemeet')],
                'recording_' . $progress->recordingid,
                (object)$progressdata
            );
        }

        $progressrecords->close();

        // ANA-05: practice attempts, one export file per recording.
        $sql = "SELECT gpa.id,
                       cm.id AS cmid,
                       gpa.recordingid,
                       gr.name AS recordingname,
                       gpa.questionid,
                       gpa.correct,
                       gpa.timecreated
                  FROM {context} c
            INNER JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel
            INNER JOIN {modules} m ON m.id = cm.module AND m.name = :modname
            INNER JOIN {googlemeet_practice_attempts} gpa ON gpa.googlemeetid = cm.instance
             LEFT JOIN {googlemeet_recordings} gr ON gr.id = gpa.recordingid
                 WHERE c.id {$contextsql}
                   AND gpa.userid = :userid
              ORDER BY cm.id, gpa.recordingid, gpa.id";

        $attempts = $DB->get_recordset_sql($sql, $params);
        $grouped = [];
        foreach ($attempts as $attempt) {
            $key = $attempt->cmid . ':' . $attempt->recordingid;
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'cmid' => (int)$attempt->cmid,
                    'recordingid' => (int)$attempt->recordingid,
                    'recordingname' => (string)$attempt->recordingname,
                    'attempts' => [],
                ];
            }
            $grouped[$key]['attempts'][] = [
                'questionid' => (int)$attempt->questionid,
                'correct' => \core_privacy\local\request\transform::yesno($attempt->correct),
                'timecreated' => \core_privacy\local\request\transform::datetime($attempt->timecreated),
            ];
        }
        $attempts->close();

        foreach ($grouped as $group) {
            $context = \context_module::instance($group['cmid']);
            writer::with_context($context)->export_related_data(
                [get_string('privacy:practiceattempts', 'googlemeet')],
                'recording_' . $group['recordingid'],
                (object)[
                    'recordingid' => $group['recordingid'],
                    'recordingname' => $group['recordingname'],
                    'attempts' => $group['attempts'],
                ]
            );
        }

        // IA-04: AI summaries this user (a teacher) published to students.
        $sql = "SELECT gaa.id,
                       cm.id AS cmid,
                       gr.id AS recordingid,
                       gr.name AS recordingname,
                       gaa.timereviewed
                  FROM {context} c
            INNER JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel
            INNER JOIN {modules} m ON m.id = cm.module AND m.name = :modname
            INNER JOIN {googlemeet_recordings} gr ON gr.googlemeetid = cm.instance
            INNER JOIN {googlemeet_ai_analysis} gaa ON gaa.recordingid = gr.id
                 WHERE c.id {$contextsql}
                   AND gaa.reviewedby = :userid
              ORDER BY cm.id, gr.id";
        $reviews = $DB->get_recordset_sql($sql, $params);
        foreach ($reviews as $review) {
            writer::with_context(\context_module::instance($review->cmid))->export_related_data(
                [get_string('privacy:aireviews', 'googlemeet')],
                'recording_' . $review->recordingid,
                (object)[
                    'recordingid' => (int)$review->recordingid,
                    'recordingname' => $review->recordingname,
                    'timereviewed' => \core_privacy\local\request\transform::datetime($review->timereviewed),
                ]
            );
        }
        $reviews->close();

        \mod_googlemeet\local\attendance\privacy::export((int)$user->id, $contextlist->get_contextids());
    }

    /**
     * Delete all personal data for all users in the specified context.
     *
     * @param context $context Context to delete data from.
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;

        if ($context->contextlevel != CONTEXT_MODULE) {
            return;
        }

        $cm = get_coursemodule_from_id('googlemeet', $context->instanceid);
        if (!$cm) {
            return;
        }

        $DB->delete_records_select(
            'googlemeet_notify_done',
            "eventid IN (SELECT id FROM {googlemeet_events} WHERE googlemeetid = :googlemeetid)",
            [
                'googlemeetid' => $cm->instance,
            ]
        );
        $DB->delete_records('googlemeet_recording_subs', ['googlemeetid' => $cm->instance]);
        $DB->delete_records('googlemeet_members', ['googlemeetid' => $cm->instance]);
        $DB->delete_records('googlemeet_practice_attempts', ['googlemeetid' => $cm->instance]);
        \mod_googlemeet\local\attendance\privacy::delete((int)$cm->instance);

        $recordingids = $DB->get_fieldset_select('googlemeet_recordings', 'id', 'googlemeetid = ?', [$cm->instance]);
        if (!empty($recordingids)) {
            list($insql, $inparams) = $DB->get_in_or_equal($recordingids, SQL_PARAMS_NAMED);
            $DB->delete_records_select('googlemeet_recording_progress', "recordingid $insql", $inparams);
            $DB->delete_records_select('googlemeet_ai_analysis', "recordingid $insql", $inparams);
            $names = [];
            foreach ($recordingids as $recordingid) {
                $names[] = self::LASTJUMP_PREFIX . $recordingid;
                $names[] = self::KEYPOINTS_PREFIX . $recordingid;
            }
            [$nsql, $nparams] = $DB->get_in_or_equal($names, SQL_PARAMS_NAMED, 'pn');
            $DB->delete_records_select('user_preferences', "name $nsql", $nparams);
        }

        $DB->execute("UPDATE {googlemeet_recordings}
                         SET transcripttext = NULL,
                             transcriptfileid = NULL,
                             notestext = NULL,
                             notesdocid = NULL
                       WHERE googlemeetid = :googlemeetid", ['googlemeetid' => $cm->instance]);
    }

    /**
     * Delete all user data for the specified user, in the specified contexts.
     *
     * @param approved_contextlist $contextlist a list of contexts approved for deletion.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        global $DB;

        if (empty($contextlist->count())) {
            return;
        }

        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {

            if (!$context instanceof \context_module) {
                continue;
            }
            $instanceid = $DB->get_field('course_modules', 'instance', ['id' => $context->instanceid]);
            if (!$instanceid) {
                continue;
            }

            $DB->delete_records_select(
                'googlemeet_notify_done',
                "userid = :userid AND eventid IN (SELECT id FROM {googlemeet_events} WHERE googlemeetid = :googlemeetid)",
                [
                    'userid' => $userid,
                    'googlemeetid' => $instanceid,
                ]
            );
            $DB->delete_records('googlemeet_recording_subs', ['googlemeetid' => $instanceid, 'userid' => $userid]);
            $DB->delete_records('googlemeet_members', ['googlemeetid' => $instanceid, 'userid' => $userid]);
            $DB->delete_records('googlemeet_practice_attempts', ['googlemeetid' => $instanceid, 'userid' => $userid]);
            \mod_googlemeet\local\attendance\privacy::delete((int)$instanceid, [(int)$userid]);
            $DB->delete_records_select(
                'googlemeet_recording_progress',
                "userid = :userid AND recordingid IN (SELECT id FROM {googlemeet_recordings} WHERE googlemeetid = :googlemeetid)",
                [
                    'userid' => $userid,
                    'googlemeetid' => $instanceid,
                ]
            );
            self::delete_recording_preferences($instanceid, [$userid]);
            self::anonymise_reviewer($instanceid, [$userid]);
        }
    }

    /**
     * IA-04: forget who published the AI content (the content and its reviewed state stay).
     *
     * @param int $googlemeetid Instance id.
     * @param int[] $userids Users.
     */
    protected static function anonymise_reviewer(int $googlemeetid, array $userids): void {
        global $DB;

        if (empty($userids)) {
            return;
        }
        [$usql, $uparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'ru');
        $DB->execute("UPDATE {googlemeet_ai_analysis}
                         SET reviewedby = 0
                       WHERE reviewedby {$usql}
                         AND recordingid IN (SELECT id FROM {googlemeet_recordings} WHERE googlemeetid = :rgmid)",
            $uparams + ['rgmid' => $googlemeetid]);
    }

    /**
     * Delete the per-recording user preferences (last jump, key points checklist) of the given users.
     *
     * @param int $googlemeetid Instance id.
     * @param int[] $userids Users.
     */
    protected static function delete_recording_preferences(int $googlemeetid, array $userids): void {
        global $DB;

        $recordingids = $DB->get_fieldset_select('googlemeet_recordings', 'id', 'googlemeetid = ?', [$googlemeetid]);
        if (empty($recordingids) || empty($userids)) {
            return;
        }
        $names = [];
        foreach ($recordingids as $recordingid) {
            $names[] = self::LASTJUMP_PREFIX . $recordingid;
            $names[] = self::KEYPOINTS_PREFIX . $recordingid;
        }
        [$usql, $uparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED, 'pu');
        [$nsql, $nparams] = $DB->get_in_or_equal($names, SQL_PARAMS_NAMED, 'pn');
        $DB->delete_records_select('user_preferences', "userid $usql AND name $nsql", $uparams + $nparams);
        foreach ($userids as $userid) {
            // Invalidate the preference cache of live sessions (and of $user objects already loaded).
            mark_user_preferences_changed($userid);
        }
    }

    /**
     * Delete multiple users within a single context.
     *
     * @param approved_userlist $userlist The approved context and user information to delete information for.
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;

        $context = $userlist->get_context();

        if (!$context instanceof \context_module) {
            return;
        }

        $cm = get_coursemodule_from_id('googlemeet', $context->instanceid);

        if (!$cm) {
            // Only googlemeet module will be handled.
            return;
        }

        list($usersql, $userparams) = $DB->get_in_or_equal($userlist->get_userids(), SQL_PARAMS_NAMED);

        $select = "eventid IN (SELECT id FROM {googlemeet_events} WHERE googlemeetid = :googlemeetid) AND userid $usersql";
        $params = ['googlemeetid' => $cm->instance] + $userparams;
        $DB->delete_records_select('googlemeet_notify_done', $select, $params);

        $select = "googlemeetid = :googlemeetid AND userid $usersql";
        $DB->delete_records_select('googlemeet_recording_subs', $select, $params);
        $DB->delete_records_select('googlemeet_members', $select, $params);
        $DB->delete_records_select('googlemeet_practice_attempts', $select, $params);
        \mod_googlemeet\local\attendance\privacy::delete((int)$cm->instance, $userlist->get_userids());

        $select = "recordingid IN (SELECT id FROM {googlemeet_recordings} WHERE googlemeetid = :googlemeetid)
                   AND userid $usersql";
        $DB->delete_records_select('googlemeet_recording_progress', $select, $params);

        self::delete_recording_preferences((int)$cm->instance, $userlist->get_userids());
        self::anonymise_reviewer((int)$cm->instance, $userlist->get_userids());
    }

    /**
     * Export the user preferences stored by this plugin.
     *
     * @param int $userid The user whose preferences are exported.
     */
    public static function export_user_preferences(int $userid) {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/mod/googlemeet/lib.php');

        $preferences = $DB->get_records_select('user_preferences',
            'userid = :userid AND ' . $DB->sql_like('name', ':prefix'),
            ['userid' => $userid, 'prefix' => $DB->sql_like_escape(self::LASTJUMP_PREFIX) . '%'],
            'name', 'id, name, value');
        \mod_googlemeet\local\attendance\privacy::export_preferences($userid);
        $kppreferences = $DB->get_records_select('user_preferences',
            'userid = :userid AND ' . $DB->sql_like('name', ':prefix'),
            ['userid' => $userid, 'prefix' => $DB->sql_like_escape(self::KEYPOINTS_PREFIX) . '%'],
            'name', 'id, name, value');
        foreach ($kppreferences as $preference) {
            $recordingid = (int)substr($preference->name, strlen(self::KEYPOINTS_PREFIX));
            $recordingname = $DB->get_field('googlemeet_recordings', 'name', ['id' => $recordingid]);
            $bits = (string)substr((string)strstr((string)$preference->value, ':'), 1);
            writer::export_user_preference(
                'mod_googlemeet',
                $preference->name,
                $bits === '' ? '' : substr_count($bits, '1') . '/' . strlen($bits),
                get_string('privacy:metadata:preference:keypoints', 'mod_googlemeet') .
                    ($recordingname !== false ? ' (' . format_string($recordingname) . ')' : '')
            );
        }
        foreach ($preferences as $preference) {
            $recordingid = (int)substr($preference->name, strlen(self::LASTJUMP_PREFIX));
            $recordingname = $DB->get_field('googlemeet_recordings', 'name', ['id' => $recordingid]);
            writer::export_user_preference(
                'mod_googlemeet',
                $preference->name,
                googlemeet_format_seconds_timestamp((int)$preference->value),
                get_string('privacy:metadata:preference:lastjump', 'mod_googlemeet') .
                    ($recordingname !== false ? ' (' . format_string($recordingname) . ')' : '')
            );
        }
    }
}
