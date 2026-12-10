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
 * Library of interface functions and constants.
 *
 * @package     mod_googlemeet
 * @copyright   2020 Rone Santos <ronefel@hotmail.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use mod_googlemeet\client;

/**
 * Return if the plugin supports $feature.
 *
 * @param string $feature Constant representing the feature.
 * @return true | null True if the feature is supported, null otherwise.
 */
function googlemeet_supports($feature) {
    // The AI practice questions live in a private question bank in the module context (like
    // mod_quiz): FEATURE_USES_QUESTIONS without FEATURE_PUBLISHES_QUESTIONS. Declaring it lets
    // core treat that bank as belonging to the activity (backup/restore, duplication, bank UI).
    // Guarded with defined() so the switch never references an unknown constant.
    if (defined('FEATURE_USES_QUESTIONS') && $feature === FEATURE_USES_QUESTIONS) {
        return true;
    }
    switch ($feature) {
        case FEATURE_MOD_ARCHETYPE:
            return MOD_ARCHETYPE_RESOURCE;
        case FEATURE_GROUPS:
            return false;
        case FEATURE_GROUPINGS:
            return false;
        case FEATURE_MOD_INTRO:
            return true;
        case FEATURE_COMPLETION_TRACKS_VIEWS:
            return true;
        case FEATURE_COMPLETION_HAS_RULES:
            return true;
        case FEATURE_GRADE_HAS_GRADE:
            return false;
        case FEATURE_GRADE_OUTCOMES:
            return false;
        case FEATURE_BACKUP_MOODLE2:
            return true;
        case FEATURE_SHOW_DESCRIPTION:
            return true;
        case FEATURE_MOD_PURPOSE:
            return MOD_PURPOSE_COMMUNICATION;
        default:
            return null;
    }
}

/**
 * Serve recording material files.
 *
 * @package  mod_googlemeet
 * @category files
 * @param stdClass $course Course object.
 * @param stdClass $cm Course module object.
 * @param context $context Context object.
 * @param string $filearea File area.
 * @param array $args Extra path arguments.
 * @param bool $forcedownload Whether to force download.
 * @param array $options Additional file serving options.
 * @return bool False if file is not found or access is denied.
 */
function googlemeet_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    global $DB;

    if ($context->contextlevel != CONTEXT_MODULE) {
        return false;
    }

    require_login($course, true, $cm);
    if (!has_capability('mod/googlemeet:view', $context)) {
        return false;
    }

    // Teacher attachments (files for students to download). Itemid is always 0.
    if ($filearea === 'attachment') {
        $fs = get_file_storage();
        $relativepath = implode('/', $args);
        $fullpath = "/$context->id/mod_googlemeet/attachment/$relativepath";
        if (!$file = $fs->get_file_by_hash(sha1($fullpath)) or $file->is_directory()) {
            return false;
        }
        send_stored_file($file, 86400, 0, $forcedownload, $options);
        return true;
    }

    if ($filearea !== 'recordingmaterial') {
        return false;
    }

    $recordingid = (int)array_shift($args);
    if ($recordingid <= 0) {
        return false;
    }

    $recording = $DB->get_record('googlemeet_recordings',
        ['id' => $recordingid, 'googlemeetid' => $cm->instance, 'deleted' => 0], 'id, visible');
    if (!$recording) {
        return false;
    }

    if (empty($recording->visible) && !has_capability('mod/googlemeet:editrecording', $context)) {
        return false;
    }

    $fs = get_file_storage();
    $relativepath = implode('/', $args);
    $fullpath = "/$context->id/mod_googlemeet/recordingmaterial/$recordingid/$relativepath";
    if (!$file = $fs->get_file_by_hash(sha1($fullpath)) or $file->is_directory()) {
        return false;
    }

    send_stored_file($file, 0, 0, $forcedownload, $options);
}

/**
 * Saves a new instance of the mod_googlemeet into the database.
 *
 * Given an object containing all the necessary data, (defined by the form
 * in mod_form.php) this function will create a new instance and return the id
 * number of the instance.
 *
 * @param object $googlemeet An object from the form.
 * @param mod_googlemeet_mod_form $mform The form.
 * @return int The id of the newly inserted record.
 */
function googlemeet_add_instance($googlemeet, $mform = null) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/mod/googlemeet/locallib.php');

    $client = new client();

    // Se não esta logado na conta do Google.
    if (!$client->check_login()) {
        $url = googlemeet_clear_url($googlemeet->url);
        if ($url) {
            $googlemeet->url = $url;
        }
    } else {
        try {
            $calendarevent = $client->create_meeting_event($googlemeet);
            $googlemeet->url = $calendarevent->hangoutLink;

            $link = new moodle_url($calendarevent->htmlLink);
            $googlemeet->eventid = $link->get_param('eid');
            $googlemeet->originalname = $calendarevent->summary;
            $googlemeet->creatoremail = $calendarevent->creator->email;
        } catch (\Throwable $e) {
            debugging('mod_googlemeet: Google Calendar event creation failed during add_instance: ' .
                $e->getMessage(), DEBUG_DEVELOPER);
            \core\notification::warning(get_string('googleeventcreationfailed', 'googlemeet'));
            if (!isset($googlemeet->url)) {
                $googlemeet->url = '';
            }
        }
    }

    // originalname is NOT NULL. Only the logged-in branch above sets it (from the calendar
    // event); when creating an activity without a Google login it would be unset and the
    // insert would fail on strict DBs. Default it to the activity name.
    if (empty($googlemeet->originalname)) {
        $googlemeet->originalname = $googlemeet->name;
    }

    if (isset($googlemeet->days)) {
        $googlemeet->days = json_encode($googlemeet->days);
    }

    $googlemeet->timemodified = time();

    if (!$googlemeet->id = $DB->insert_record('googlemeet', $googlemeet)) {
        return false;
    }

    if (isset($googlemeet->days)) {
        $googlemeet->days = json_decode($googlemeet->days, true);
    }

    // NIEAD: participants pushed to Google while creating the room (central account mode).
    if (!empty($googlemeet->pendingmembers)) {
        \mod_googlemeet\local\meeting_service::save_members((int) $googlemeet->id, $googlemeet->pendingmembers);
    }

    // Save holiday periods.
    googlemeet_save_holidays($googlemeet);

    // Save cancelled dates.
    googlemeet_save_cancelled($googlemeet);

    $events = googlemeet_construct_events_data_for_add($googlemeet);

    googlemeet_set_events($googlemeet, $events);

    // Save teacher attachments (files for students to download).
    googlemeet_save_attachments($googlemeet);

    return $googlemeet->id;
}

/**
 * Updates an instance of the mod_googlemeet in the database.
 *
 * Given an object containing all the necessary data (defined in mod_form.php),
 * this function will update an existing instance with new data.
 *
 * @param object $googlemeet An object from the form in mod_form.php.
 * @param mod_googlemeet_mod_form $mform The form.
 * @return bool True if successful, false otherwise.
 */
function googlemeet_update_instance($googlemeet, $mform = null) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/mod/googlemeet/locallib.php');

    $googlemeet->id = $googlemeet->instance;

    if (isset($googlemeet->addmultiply)) {
        if (isset($googlemeet->days)) {
            $googlemeet->days = json_encode($googlemeet->days);
        }
    } else {
        $googlemeet->addmultiply = 0;
        $googlemeet->days = null;
        $googlemeet->eventenddate = $googlemeet->eventdate;
        $googlemeet->period = null;
    }

    if (isset($googlemeet->url)) {
        $url = googlemeet_clear_url($googlemeet->url);
        if ($url) {
            $googlemeet->url = $url;
        }
    }

    $googlemeet->timemodified = time();

    // DAT-04: snapshot what the Google Calendar event mirrors before overwriting it.
    $calendarbefore = $DB->get_record('googlemeet', ['id' => $googlemeet->id]);

    $googlemeetupdated = $DB->update_record('googlemeet', $googlemeet);

    // DAT-04: push name/date/time/recurrence changes to Google Calendar in the background.
    // Never let Google (or the queue) block saving the form.
    try {
        if ($calendarbefore && \mod_googlemeet\local\calendar_sync::needs_patch($calendarbefore, $googlemeet)) {
            \mod_googlemeet\local\calendar_sync::queue_update($calendarbefore, (int)$GLOBALS['USER']->id);
        }
    } catch (\Throwable $e) {
        debugging('mod_googlemeet: could not queue the Google Calendar update: ' . $e->getMessage(), DEBUG_DEVELOPER);
    }

    // Save holiday periods.
    googlemeet_save_holidays($googlemeet);

    // Save cancelled dates.
    googlemeet_save_cancelled($googlemeet);

    if (isset($googlemeet->days)) {
        $googlemeet->days = json_decode($googlemeet->days);
    }
    $events = googlemeet_construct_events_data_for_add($googlemeet);

    // Incremental merge (instead of wipe-and-recreate) so that persisting dates keep their
    // `autosynced` timestamp and their notify_done rows. This prevents re-sending notifications
    // and re-running autosync for sessions that were already processed before this save.
    googlemeet_merge_events($googlemeet, $events);

    // Save teacher attachments (files for students to download).
    googlemeet_save_attachments($googlemeet);

    return $googlemeetupdated;
}

/**
 * Removes an instance of the mod_googlemeet from the database.
 *
 * @param int $id Id of the module instance.
 * @return bool True if successful, false on failure.
 */
function googlemeet_delete_instance($id) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/mod/googlemeet/locallib.php');

    $googlemeetrecord = $DB->get_record('googlemeet', ['id' => $id]);
    if (!$googlemeetrecord) {
        return false;
    }

    // DAT-04: delete the Google Calendar event in the background (data captured now, the record is
    // gone when the task runs). Never block the deletion.
    try {
        \mod_googlemeet\local\calendar_sync::queue_delete($googlemeetrecord, (int)($GLOBALS['USER']->id ?? 0));
    } catch (\Throwable $e) {
        debugging('mod_googlemeet: could not queue the Google Calendar deletion: ' . $e->getMessage(), DEBUG_DEVELOPER);
    }
    $DB->delete_records('googlemeet_sync_log', ['googlemeetid' => $id]);

    googlemeet_delete_events($id);

    // DAT-01: recordings and every dependent (AI, progress, attempts, files, preferences). The module
    // question bank is deleted by core right after this callback, so questions are left to it.
    $cm = get_coursemodule_from_instance('googlemeet', $id, 0, false, IGNORE_MISSING);
    $context = $cm ? context_module::instance($cm->id, IGNORE_MISSING) : false;
    \mod_googlemeet\local\recording_cleanup::purge_instance_recordings((int)$id, $context ?: null, false);

    $DB->delete_records('googlemeet_recording_subs', ['googlemeetid' => $id]);
    $DB->delete_records('googlemeet_practice_attempts', ['googlemeetid' => $id]);
    \mod_googlemeet\local\attendance\service::delete_for_activity((int)$id);
    $DB->delete_records('googlemeet_holidays', ['googlemeetid' => $id]);
    $DB->delete_records('googlemeet_cancelled', ['googlemeetid' => $id]);
    $DB->delete_records('googlemeet_members', ['googlemeetid' => $id]);

    $DB->delete_records('googlemeet', ['id' => $id]);

    return true;
}

/**
 * Add a get_coursemodule_info function in case any feedback type wants to add 'extra' information
 * for the course (see resource).
 *
 * Given a course_module object, this function returns any "extra" information that may be needed
 * when printing this activity in a course listing.  See get_array_of_activities() in course/lib.php.
 *
 * @param stdClass $coursemodule The coursemodule object (record).
 * @return cached_cm_info An object on information that the courses
 *                        will know about (most noticeably, an icon).
 */
function googlemeet_get_coursemodule_info($coursemodule) {
    global $CFG, $DB;

    if (!$googlemeet = $DB->get_record(
        'googlemeet',
        ['id' => $coursemodule->instance],
        'id, name, url, intro, introformat, completionrecordings, completionwatchpercent, completionpractice'
    )) {
        return null;
    }

    $info = new cached_cm_info();
    $info->name = $googlemeet->name;

    // ANA-01: custom completion rules, only when completion is automatic.
    if ($coursemodule->completion == COMPLETION_TRACKING_AUTOMATIC) {
        $info->customdata['customcompletionrules'] = [
            'completionrecordings' => (int)$googlemeet->completionrecordings,
            'completionwatchpercent' => (int)$googlemeet->completionwatchpercent,
            'completionpractice' => (int)$googlemeet->completionpractice,
        ];
    }

    if ($coursemodule->showdescription) {
        // Convert intro to html. Do not filter cached version, filters run at display time.
        $info->content = format_module_intro('googlemeet', $googlemeet, $coursemodule->id, false);
    }

    return $info;
}

/**
 * Human-readable descriptions of the active custom completion rules (bulk completion editing).
 *
 * @param cm_info|stdClass $cm Object with ->completion and ->customdata['customcompletionrules'].
 * @return string[]
 */
function mod_googlemeet_get_completion_active_rule_descriptions($cm) {
    if (empty($cm->customdata['customcompletionrules']) || $cm->completion != COMPLETION_TRACKING_AUTOMATIC) {
        return [];
    }

    $descriptions = [];
    foreach ($cm->customdata['customcompletionrules'] as $key => $val) {
        if (empty($val)) {
            continue;
        }
        switch ($key) {
            case 'completionrecordings':
                $descriptions[] = get_string('completiondetail:recordings', 'googlemeet', (int)$val);
                break;
            case 'completionwatchpercent':
                $descriptions[] = get_string('completiondetail:watchpercent', 'googlemeet', (int)$val);
                break;
            case 'completionpractice':
                $descriptions[] = get_string('completiondetail:practice', 'googlemeet', (int)$val);
                break;
        }
    }
    return $descriptions;
}

/**
 * Provide the Timeline action for Google Meet calendar events.
 *
 * @param calendar_event $event Calendar event.
 * @param \core_calendar\action_factory $factory Action factory.
 * @param int $userid User id to use for visibility checks.
 * @return \core_calendar\local\event\entities\action_interface|null
 */
function mod_googlemeet_core_calendar_provide_event_action(calendar_event $event,
        \core_calendar\action_factory $factory, int $userid = 0) {
    global $USER;

    if ($event->eventtype !== \mod_googlemeet\helper::GOOGLEMEET_EVENT_START) {
        return null;
    }

    if (empty($userid)) {
        $userid = $USER->id;
    }

    $modinfo = get_fast_modinfo($event->courseid, $userid);
    if (empty($modinfo->instances['googlemeet'][$event->instance])) {
        return null;
    }

    $cm = $modinfo->instances['googlemeet'][$event->instance];
    if (!$cm->uservisible) {
        return null;
    }

    $start = (int)$event->timestart;
    $end = $start + (int)$event->timeduration;
    $now = time();
    $actionable = $now >= ($start - (30 * MINSECS)) && $now <= $end;

    return $factory->create_instance(
        get_string('calendar_action_enterroom', 'googlemeet'),
        new \moodle_url('/mod/googlemeet/view.php', ['id' => $cm->id]),
        1,
        $actionable
    );
}

/**
 * Mark the activity completed (if required) and trigger the course_module_viewed event.
 *
 * @param  stdClass $googlemeet googlemeet object
 * @param  stdClass $course     course object
 * @param  stdClass $cm         course module object
 * @param  stdClass $context    context object
 * @since Moodle 3.0
 */
function googlemeet_view($googlemeet, $course, $cm, $context) {

    // Trigger course_module_viewed event.
    $params = array(
        'context' => $context,
        'objectid' => $googlemeet->id
    );

    $event = \mod_googlemeet\event\course_module_viewed::create($params);
    $event->add_record_snapshot('course_modules', $cm);
    $event->add_record_snapshot('course', $course);
    $event->add_record_snapshot('googlemeet', $googlemeet);
    $event->trigger();

    // Completion.
    $completion = new completion_info($course);
    $completion->set_module_viewed($cm);
}

/**
 * Returns a list of recordings from Google Meet
 *
 * @param array $params Array of parameters to a query.
 * @param bool $includeai Include AI analysis data.
 * @param string $order Sort order: 'DESC' for newest first, 'ASC' for oldest first.
 * @param int $limit Maximum number of recordings to return (0 for all).
 * @param int $offset Number of recordings to skip.
 * @return stdClass $formattedrecordings    List of recordings
 */
function googlemeet_list_recordings($params, $includeai = false, $order = 'DESC', $limit = 0, $offset = 0) {
    global $DB;

    // Validate order parameter.
    $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';
    if (!array_key_exists('deleted', $params)) {
        $params['deleted'] = 0;
    }

    $recordings = $DB->get_records(
        'googlemeet_recordings',
        $params,
        'createdtime ' . $order,
        'id,googlemeetid,name,createdtime,duration,webviewlink,visible',
        $offset,
        $limit
    );

    // Get all recording IDs for batch AI query.
    $recordingids = array_keys($recordings);

    // Fetch AI analysis data if enabled and there are recordings.
    $aidata = [];
    if ($includeai && !empty($recordingids)) {
        list($insql, $inparams) = $DB->get_in_or_equal($recordingids, SQL_PARAMS_NAMED);
        $sql = "SELECT recordingid, summary, keypoints, topics, status, error, aimodel, timemodified, retrycount, nextretry,
                       reviewed
                FROM {googlemeet_ai_analysis}
                WHERE recordingid $insql";
        $airecords = $DB->get_records_sql($sql, $inparams);
        foreach ($airecords as $ai) {
            $aidata[$ai->recordingid] = $ai;
        }
    }

    // IA-04: whether the current user may see unreviewed AI content, per activity instance.
    $canseeunreviewed = [];

    $formattedrecordings = [];
    foreach ($recordings as $recording) {
        $recording->originalname = $recording->name;
        $recording->displayname = googlemeet_display_name((string)$recording->name);
        $recording->createdtimeformatted = userdate($recording->createdtime);
        // Compact card date chip: lowercase + no trailing dot, so locale abbreviations
        // like "Mié. 27 May." read as "mié 27 may" in the small chip. This normalization
        // is ONLY applied to the chip field, never to full timestamps (createdtimeformatted).
        $recording->createddateshort = googlemeet_format_date_chip(
            userdate($recording->createdtime, get_string('strftimedm', 'googlemeet'))
        );
        $recording->isnew = googlemeet_recording_is_new((int)$recording->createdtime, time(), 7);
        $recording->dategroup = googlemeet_recording_date_group((int)$recording->createdtime);

        $ai = $aidata[$recording->id] ?? null;
        $status = $ai->status ?? null;
        $flags = googlemeet_ai_status_flags($status);
        foreach ($flags as $key => $value) {
            $recording->$key = $value;
        }

        // hasai keeps its existing meaning: a COMPLETED analysis with content.
        $hascontent = $ai && $status === 'completed'
            && (trim((string)$ai->summary) !== '' || ($ai->keypoints ?? '') !== '' || ($ai->topics ?? '') !== '');
        // IA-04: unreviewed content is dropped for students, so the list snippet, search, topic chips and
        // topic practice built from this list never expose it. Teachers get a "pending review" flag.
        $recording->aipendingreview = false;
        if ($hascontent && \mod_googlemeet\local\ai_review::is_pending_review($ai)) {
            $gmid = (int)$recording->googlemeetid;
            if (!array_key_exists($gmid, $canseeunreviewed)) {
                $canseeunreviewed[$gmid] = \mod_googlemeet\local\ai_review::can_see_unreviewed($gmid);
            }
            $hascontent = $canseeunreviewed[$gmid];
            $recording->aipendingreview = $hascontent;
        }
        // F-8: teachers see a stuck analysis as such (not as an endless "in progress").
        $recording->aistatusisstuck = false;
        if ($ai && \mod_googlemeet\ai_service::is_stuck($ai)) {
            $gmid = (int)$recording->googlemeetid;
            if (!array_key_exists($gmid, $canseeunreviewed)) {
                $canseeunreviewed[$gmid] = \mod_googlemeet\local\ai_review::can_see_unreviewed($gmid);
            }
            if ($canseeunreviewed[$gmid]) {
                $recording->aistatusisstuck = true;
                $recording->aistatusisprocessing = false;
            }
        }
        if ($hascontent) {
            $recording->hasai = true;
            $recording->aisummary = $ai->summary;
            $recording->aisummarypreview = googlemeet_truncate_summary((string)$ai->summary, 200);
            $recording->aikeypoints = json_decode($ai->keypoints) ?: [];
            $recording->aikeypointscount = count($recording->aikeypoints);
            $recording->aikeypointslabel = googlemeet_keypoints_label($recording->aikeypointscount);
            $recording->aitopics = json_decode($ai->topics) ?: [];
            $tp = googlemeet_topic_preview($recording->aitopics, 3);
            $recording->aitopicsvisible = $tp['visible'];
            $recording->aitopicsoverflow = $tp['overflow'];
            $recording->aimodel = $ai->aimodel;
            $recording->aidate = userdate($ai->timemodified, get_string('strftimedmy', 'googlemeet'));
        } else {
            $recording->hasai = false;
            $recording->aisummary = '';
            $recording->aisummarypreview = '';
            $recording->aikeypoints = [];
            $recording->aikeypointscount = 0;
            $recording->aikeypointslabel = '';
            $recording->aitopics = [];
            $recording->aitopicsvisible = [];
            $recording->aitopicsoverflow = 0;
            $recording->aimodel = '';
            $recording->aidate = '';
        }

        $formattedrecordings[] = $recording;
    }

    return $formattedrecordings;
}

/**
 * Parse a stored Drive recording duration into seconds.
 *
 * Durations created by the sync are stored as M:SS or H:MM:SS strings.
 *
 * @param string|null $duration Stored duration.
 * @return int Duration in seconds, or 0 when it cannot be parsed.
 */
function googlemeet_recording_duration_to_seconds(?string $duration): int {
    $duration = trim((string)$duration);
    if ($duration === '') {
        return 0;
    }

    $parts = explode(':', $duration);
    if (count($parts) < 2 || count($parts) > 3) {
        return 0;
    }

    $seconds = 0;
    foreach ($parts as $part) {
        if ($part === '' || !ctype_digit($part)) {
            return 0;
        }
        $seconds = ($seconds * 60) + (int)$part;
    }

    return $seconds;
}

/**
 * Parse a transcript timestamp into seconds.
 *
 * Accepts M:SS, MM:SS or H:MM:SS. Returns -1 for invalid values so 0:00 remains valid.
 *
 * @param string|null $timestamp Timestamp text.
 * @return int Seconds from the start, or -1 when invalid.
 */
function googlemeet_timestamp_to_seconds(?string $timestamp): int {
    $timestamp = trim((string)$timestamp);
    if ($timestamp === '') {
        return -1;
    }

    $parts = explode(':', $timestamp);
    if (count($parts) < 2 || count($parts) > 3) {
        return -1;
    }

    foreach ($parts as $part) {
        if ($part === '' || !ctype_digit($part)) {
            return -1;
        }
    }

    $parts = array_map('intval', $parts);
    $seconds = array_pop($parts);
    $minutes = array_pop($parts);
    $hours = !empty($parts) ? array_pop($parts) : 0;

    if ($seconds > 59 || $minutes > 59) {
        return -1;
    }

    return ($hours * HOURSECS) + ($minutes * MINSECS) + $seconds;
}

/**
 * Format seconds as M:SS or H:MM:SS (the same shape the chapters use).
 *
 * @param int $seconds Seconds.
 * @return string
 */
function googlemeet_format_seconds_timestamp(int $seconds): string {
    $seconds = max(0, $seconds);
    $hours = intdiv($seconds, HOURSECS);
    $minutes = intdiv($seconds % HOURSECS, MINSECS);
    $secs = $seconds % MINSECS;
    if ($hours > 0) {
        return sprintf('%d:%02d:%02d', $hours, $minutes, $secs);
    }
    return sprintf('%d:%02d', $minutes, $secs);
}

/**
 * User preference that stores the last chapter/timestamp a user jumped to in a recording.
 *
 * This is the last jump point chosen in Moodle, not the real playback position: the Drive
 * preview iframe does not expose its current time.
 *
 * @param int $recordingid Recording ID.
 * @return string
 */
function googlemeet_lastjump_preference_name(int $recordingid): string {
    return 'mod_googlemeet_lastjump_' . $recordingid;
}

/**
 * User preference that stores the key points review checklist state of a recording.
 *
 * @param int $recordingid Recording ID.
 * @return string
 */
function googlemeet_keypoints_preference_name(int $recordingid): string {
    return 'mod_googlemeet_kp_' . $recordingid;
}

/**
 * Short hash identifying the current key point list (so state of a regenerated list is ignored).
 *
 * @param array $keypoints Key point texts.
 * @return string 8 hex characters.
 */
function googlemeet_keypoints_hash(array $keypoints): string {
    $normalised = array_map(static function($point): string {
        return trim(preg_replace('/\s+/u', ' ', (string)$point));
    }, array_values($keypoints));
    return sprintf('%08x', crc32(implode("\n", $normalised)));
}

/**
 * Checked state ("0"/"1" per key point) stored for a user, or '' when absent or stale.
 *
 * The stored value is "<hash>:<bits>", e.g. "1a2b3c4d:10110".
 *
 * @param string $stored Stored preference value.
 * @param string $hash Hash of the current key point list.
 * @param int $count Number of key points.
 * @return string Bit string of length $count, or '' when it does not apply.
 */
function googlemeet_keypoints_state(string $stored, string $hash, int $count): string {
    if (!preg_match('/^([0-9a-f]{8}):([01]{1,200})$/', $stored, $m) || $m[1] !== $hash || strlen($m[2]) !== $count) {
        return '';
    }
    return $m[2];
}

/**
 * User preferences that the current user may update through core_user_set_user_preferences.
 *
 * @return array
 */
function googlemeet_user_preferences(): array {
    return [
        '/^mod_googlemeet_lastjump_\\d+$/' => [
            'isregex' => true,
            'type' => PARAM_INT,
            'null' => NULL_NOT_ALLOWED,
            'default' => 0,
            'permissioncallback' => [core_user::class, 'is_current_user'],
            'cleancallback' => static function($value) {
                return max(0, (int)$value);
            },
        ],
        '/^mod_googlemeet_kp_\\d+$/' => [
            'isregex' => true,
            'type' => PARAM_RAW_TRIMMED,
            'null' => NULL_NOT_ALLOWED,
            'default' => '',
            'permissioncallback' => [core_user::class, 'is_current_user'],
            'cleancallback' => static function($value) {
                $value = (string)$value;
                if ($value !== '' && !preg_match('/^[0-9a-f]{8}:[01]{1,200}$/', $value)) {
                    throw new invalid_parameter_exception('Invalid key points state');
                }
                return $value;
            },
        ],
    ];
}

/**
 * Decode and normalise stored AI chapters for template rendering.
 *
 * @param string|array|null $rawchapters Stored JSON or already decoded chapter list.
 * @return array Template-ready chapters.
 */
function googlemeet_normalise_chapters($rawchapters): array {
    if (is_string($rawchapters)) {
        $rawchapters = trim($rawchapters);
        if ($rawchapters === '') {
            return [];
        }
        $decoded = json_decode($rawchapters);
    } else {
        $decoded = $rawchapters;
    }

    if (is_object($decoded) && isset($decoded->chapters)) {
        $decoded = $decoded->chapters;
    }
    if (!is_array($decoded)) {
        return [];
    }

    $chapters = [];
    $seen = [];
    foreach ($decoded as $item) {
        $title = '';
        $start = '';
        if (is_array($item)) {
            $title = trim((string)($item['title'] ?? ''));
            $start = trim((string)($item['start'] ?? ''));
        } else if (is_object($item)) {
            $title = trim((string)($item->title ?? ''));
            $start = trim((string)($item->start ?? ''));
        }

        $seconds = googlemeet_timestamp_to_seconds($start);
        if ($title === '' || $seconds < 0) {
            continue;
        }
        $key = $seconds . ':' . core_text::strtolower($title);
        if (isset($seen[$key])) {
            continue;
        }
        $seen[$key] = true;
        if (core_text::strlen($title) > 80) {
            $title = core_text::substr($title, 0, 77) . '...';
        }
        $chapters[] = [
            'title' => $title,
            'start' => $start,
            'startseconds' => $seconds,
            'chapterarialabel' => get_string('chapter_jump_aria', 'googlemeet', (object) [
                'title' => $title,
                'timestamp' => $start,
            ]),
        ];
    }

    usort($chapters, static function(array $a, array $b): int {
        return $a['startseconds'] <=> $b['startseconds'];
    });

    return array_slice($chapters, 0, 12);
}

/**
 * Completion threshold for heartbeat progress.
 *
 * The value is intentionally a presence proxy: 60% of the recording duration capped at 8 minutes.
 * A minimum of one 30-second heartbeat avoids auto-completing very short/unknown durations instantly.
 *
 * @param string|null $duration Stored recording duration.
 * @return int Threshold in seconds.
 */
function googlemeet_recording_completion_threshold(?string $duration): int {
    $durationseconds = googlemeet_recording_duration_to_seconds($duration);
    if ($durationseconds <= 0) {
        return 8 * MINSECS;
    }

    return max(30, min((int)ceil($durationseconds * 0.6), 8 * MINSECS));
}

/**
 * Build template fields for one user's progress on a recording.
 *
 * @param stdClass $recording Recording object with at least duration.
 * @param stdClass|null $progress Progress row, if it exists.
 * @return array Template-safe progress fields.
 */
function googlemeet_recording_progress_state(stdClass $recording, ?stdClass $progress): array {
    $threshold = googlemeet_recording_completion_threshold($recording->duration ?? '');
    $watchedseconds = $progress ? max(0, (int)$progress->watchedseconds) : 0;
    $completed = $progress ? !empty($progress->completed) : false;
    $percent = 0;

    if ($completed) {
        $percent = 100;
    } else if ($threshold > 0 && $watchedseconds > 0) {
        $percent = min(99, max(1, (int)floor(($watchedseconds / $threshold) * 100)));
    }

    $partial = !$completed && $watchedseconds > 0;
    $unseen = !$completed && !$partial;
    if ($completed) {
        $label = get_string('recording_progress_completed', 'googlemeet');
    } else if ($partial) {
        $label = get_string('recording_progress_partial', 'googlemeet');
    } else {
        $label = get_string('recording_progress_unseen', 'googlemeet');
    }

    return [
        'progresswatchedseconds' => $watchedseconds,
        'progressthresholdseconds' => $threshold,
        'progresspct' => $percent,
        'progresspcttext' => $percent . '%',
        'progressbarstyle' => 'width: ' . $percent . '%;',
        'showprogressbar' => $partial,
        'progresscompleted' => $completed,
        'progresspartial' => $partial,
        'progressunseen' => $unseen,
        'progressstatuslabel' => $label,
        'progressarialabel' => get_string('recording_progress_aria', 'googlemeet', $label),
    ];
}

/**
 * Build a shorter human-readable recording name for presentation only.
 *
 * Google Drive Meet recordings commonly end with a generated date/time block and
 * the literal "Recording" marker. Keep the stored name intact and only strip the
 * generated suffixes when the remaining title is non-empty.
 *
 * @param string $name Stored Drive recording name.
 * @return string Display name.
 */
function googlemeet_display_name(string $name): string {
    $original = $name;
    $display = trim($name);

    if ($display === '') {
        return $original;
    }

    // Only strip real file extensions: a generic .\w{2,10} would eat legitimate
    // endings like "Tema 3.10".
    $display = preg_replace('/\.(?:mp4|m4v|webm|mkv|mov|avi|pdf|docx?|xlsx?|pptx?|txt)\s*$/iu', '', $display);
    $display = preg_replace('/\s+-\s+Recording\s*$/iu', '', $display);
    $display = preg_replace(
        '/(?:^\s*-?\s*|\s+-\s+)\d{4}[\/-]\d{1,2}[\/-]\d{1,2}\s+\d{1,2}:\d{2}(?::\d{2})?' .
            '(?:\s+(?:[A-Z]{2,8}|(?:UTC|GMT)[+-]?\d{1,2}(?::?\d{2})?|[+-]\d{2}:?\d{2}))?\s*$/u',
        '',
        $display
    );

    $display = trim($display);

    return $display !== '' ? $display : $original;
}

/**
 * Choose a distinguishable lesson title for each recording (presentation only).
 *
 * Meet recordings are usually named after the meeting, so every lesson of an activity
 * ends up with the same title. When a recording's display name is "generic" (equal to
 * one of the activity names, or shared by several recordings of the activity) and the
 * AI analysis produced topics, the first topic becomes the title and the meeting name
 * moves to a subtitle. If two topic-based titles still collide, the second topic is
 * appended. Stored names are never changed (they drive the Drive sync filters).
 *
 * @param array $items Map id => ['name' => string, 'topics' => string[]].
 * @param string[] $genericnames Names that are generic for this activity (activity name, Meet name).
 * @return array Map id => ['title' => string, 'subtitle' => string, 'hassubtitle' => bool].
 */
function googlemeet_assign_lesson_titles(array $items, array $genericnames): array {
    $generic = [];
    foreach ($genericnames as $genericname) {
        $genericname = trim((string)$genericname);
        if ($genericname !== '') {
            $generic[googlemeet_fold(googlemeet_display_name($genericname))] = true;
        }
    }

    $displaynames = [];
    $namecounts = [];
    foreach ($items as $id => $item) {
        $display = googlemeet_display_name((string)($item['name'] ?? ''));
        $displaynames[$id] = $display;
        $key = googlemeet_fold($display);
        $namecounts[$key] = ($namecounts[$key] ?? 0) + 1;
    }

    $result = [];
    $topictitles = [];
    foreach ($items as $id => $item) {
        $display = $displaynames[$id];
        $key = googlemeet_fold($display);
        $topics = array_values(array_filter(array_map(static function($topic) {
            return trim((string)$topic);
        }, (array)($item['topics'] ?? [])), static function($topic) {
            return $topic !== '';
        }));
        $isgeneric = isset($generic[$key]) || $namecounts[$key] > 1;
        if (!$isgeneric || empty($topics)) {
            $result[$id] = ['title' => $display, 'subtitle' => '', 'hassubtitle' => false, 'topics' => $topics];
            continue;
        }
        $result[$id] = ['title' => $topics[0], 'subtitle' => $display, 'hassubtitle' => true, 'topics' => $topics];
        $topictitles[googlemeet_fold($topics[0])][] = $id;
    }

    // Disambiguate lessons whose first topic is the same by adding their second topic.
    foreach ($topictitles as $ids) {
        if (count($ids) < 2) {
            continue;
        }
        foreach ($ids as $id) {
            $topics = $result[$id]['topics'];
            if (isset($topics[1])) {
                $result[$id]['title'] = $topics[0] . ' · ' . $topics[1];
            }
        }
    }
    foreach ($result as $id => $entry) {
        unset($result[$id]['topics']);
    }

    return $result;
}

/**
 * Lesson titles for every recording of an activity, cached per request.
 *
 * @param stdClass $googlemeet Activity record (name, originalname, id).
 * @param bool $includehidden Whether hidden recordings take part (teacher view).
 * @return array Map recording id => ['title', 'subtitle', 'hassubtitle'].
 */
function googlemeet_get_lesson_titles(stdClass $googlemeet, bool $includehidden): array {
    global $DB;
    // IA-04: topics of an unreviewed analysis must not become a student-visible lesson title.
    $canseeunreviewed = !\mod_googlemeet\local\ai_review::is_required()
        || \mod_googlemeet\local\ai_review::can_see_unreviewed((int)$googlemeet->id);
    // Request cache (purged between PHPUnit tests, unlike a static array).
    $cache = \cache::make_from_params(\cache_store::MODE_REQUEST, 'mod_googlemeet', 'lessontitles');
    $cachekey = (int)$googlemeet->id . '_' . (int)$includehidden . '_' . (int)$canseeunreviewed;
    $cached = $cache->get($cachekey);
    if ($cached !== false) {
        return $cached;
    }

    $params = ['googlemeetid' => (int)$googlemeet->id, 'deleted' => 0];
    $visiblewhere = '';
    if (!$includehidden) {
        $visiblewhere = 'AND r.visible = 1';
    }
    $rows = $DB->get_records_sql(
        "SELECT r.id, r.name, a.topics, a.reviewed
           FROM {googlemeet_recordings} r
      LEFT JOIN {googlemeet_ai_analysis} a ON a.recordingid = r.id AND a.status = 'completed'
          WHERE r.googlemeetid = :googlemeetid AND r.deleted = :deleted {$visiblewhere}",
        $params
    );
    $items = [];
    foreach ($rows as $row) {
        $topics = ($canseeunreviewed || !empty($row->reviewed)) ? (json_decode((string)$row->topics) ?: []) : [];
        $items[$row->id] = ['name' => (string)$row->name, 'topics' => $topics];
    }

    $titles = googlemeet_assign_lesson_titles($items,
        [(string)($googlemeet->name ?? ''), (string)($googlemeet->originalname ?? '')]);
    $cache->set($cachekey, $titles);
    return $titles;
}

/**
 * Counts the total number of recordings for a Google Meet instance.
 *
 * @param array $params Array of parameters to a query.
 * @return int Total number of recordings.
 */
function googlemeet_count_recordings($params) {
    global $DB;
    if (!array_key_exists('deleted', $params)) {
        $params['deleted'] = 0;
    }
    return $DB->count_records('googlemeet_recordings', $params);
}

/**
 * Multibyte-safe truncation for AI summary previews.
 *
 * @param string $text The full summary text.
 * @param int $length Maximum length in characters.
 * @return string Truncated text with an ellipsis if it was cut.
 */
function googlemeet_truncate_summary(string $text, int $length = 200): string {
    if (core_text::strlen($text) <= $length) {
        return $text;
    }
    return core_text::substr($text, 0, $length) . '…';
}

/**
 * Build a localized, correctly pluralized "N key points" label for a recording card.
 *
 * @param int $count Number of key points.
 * @return string Localized label, e.g. "1 punto clave" / "3 puntos clave".
 */
function googlemeet_keypoints_label(int $count): string {
    $key = $count === 1 ? 'ai_keypoints_count' : 'ai_keypoints_count_plural';
    return get_string($key, 'googlemeet', $count);
}

/**
 * Normalize a compact card date chip: lowercase and strip trailing dots.
 *
 * Locale month/weekday abbreviations (e.g. "Mié. 27 May.") read better as "mié 27 may"
 * inside the small card chip. Applied ONLY to the chip field, never to full timestamps.
 *
 * @param string $date Formatted short date string.
 * @return string Lowercased, trailing-dot-trimmed date string.
 */
function googlemeet_format_date_chip(string $date): string {
    $date = core_text::strtolower($date);
    // Remove any trailing dot left by abbreviations like "may." and tidy whitespace.
    $date = trim($date);
    $date = rtrim($date, '.');
    return $date;
}

/**
 * Fold Spanish accents for accent-insensitive internal search.
 *
 * @param string $s Raw text.
 * @return string Lowercased text with Spanish accents folded to ASCII.
 */
function googlemeet_fold(string $s): string {
    return strtr(core_text::strtolower($s), [
        'á' => 'a',
        'é' => 'e',
        'í' => 'i',
        'ó' => 'o',
        'ú' => 'u',
        'ü' => 'u',
        'ñ' => 'n',
    ]);
}

/**
 * Build template booleans for an AI analysis status.
 *
 * @param string|null $status One of pending|processing|completed|failed, or null when no row exists.
 * @return array Associative array of status flags.
 */
function googlemeet_ai_status_flags(?string $status): array {
    $valid = ['pending', 'processing', 'completed', 'failed'];
    $status = in_array($status, $valid, true) ? $status : null;
    return [
        'aistatus' => $status ?? '',
        'hasanalysisrow' => $status !== null,
        'aistatusiscompleted' => $status === 'completed',
        'aistatusisprocessing' => $status === 'processing',
        'aistatusispending' => $status === 'pending',
        'aistatusisfailed' => $status === 'failed',
    ];
}

/**
 * Whether a recording counts as "new" relative to a reference time.
 *
 * @param int $createdtime Recording creation time.
 * @param int $now Reference "now" timestamp.
 * @param int $thresholddays Age threshold in days.
 * @return bool
 */
function googlemeet_recording_is_new(int $createdtime, int $now, int $thresholddays = 7): bool {
    return ($now - $createdtime) <= ($thresholddays * DAYSECS);
}

/**
 * Localised month/year heading for grouping recordings, e.g. "mayo 2026".
 *
 * @param int $timestamp Recording creation time.
 * @return string
 */
function googlemeet_recording_date_group(int $timestamp): string {
    return userdate($timestamp, get_string('strftimemonthyear', 'langconfig'));
}

/**
 * Filter recordings by a free-text query against the title, AI topics/summary and (teachers) notes/transcript.
 *
 * Non-title matches set matchsource/matchsnippet so the list can say where the term was found.
 *
 * @param array $recordings Recording stdClass list (post AI-enrichment).
 * @param string $query Raw search query.
 * @param bool $includeprivatecontent Whether to search notes/transcript fields.
 * @return array Filtered recordings, re-indexed.
 */
function googlemeet_filter_recordings_by_query(array $recordings, string $query, bool $includeprivatecontent = true): array {
    $needle = googlemeet_fold(trim($query));
    if ($needle === '') {
        return $recordings;
    }

    $filtered = [];
    foreach ($recordings as $r) {
        $r->matchsource = '';
        $r->matchsnippet = '';

        // Title: the stored name and the generated display title. A title match needs no hint.
        foreach ([(string)($r->name ?? ''), (string)($r->displayname ?? '')] as $h) {
            if ($h !== '' && core_text::strpos(googlemeet_fold($h), $needle) !== false) {
                $filtered[] = $r;
                continue 2;
            }
        }

        // AI summary and topics: say where it matched, the list only shows a cropped preview.
        if (!empty($r->hasai)) {
            foreach (($r->aitopics ?? []) as $t) {
                if (core_text::strpos(googlemeet_fold((string)$t), $needle) !== false) {
                    $r->matchsource = get_string('search_match_topics', 'googlemeet');
                    $r->matchsnippet = (string)$t;
                    $filtered[] = $r;
                    continue 2;
                }
            }
            $summary = (string)($r->aisummary ?? '');
            if (core_text::strpos(googlemeet_fold($summary), $needle) !== false) {
                $r->matchsource = get_string('search_match_summary', 'googlemeet');
                $r->matchsnippet = googlemeet_search_match_snippet($summary, $needle);
                $filtered[] = $r;
                continue;
            }
        }

        if ($includeprivatecontent) {
            // clean_text() stored entities like &amp; in notestext; decode them so the
            // snippet reads naturally and searches for "&"-style terms can match.
            $notes = html_entity_decode(strip_tags((string)($r->notestext ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (core_text::strpos(googlemeet_fold($notes), $needle) !== false) {
                $r->matchsource = get_string('search_match_notes', 'googlemeet');
                $r->matchsnippet = googlemeet_search_match_snippet($notes, $needle);
                $filtered[] = $r;
                continue;
            }

            $transcript = (string)($r->transcripttext ?? '');
            if (core_text::strpos(googlemeet_fold($transcript), $needle) !== false) {
                $r->matchsource = get_string('search_match_transcript', 'googlemeet');
                $r->matchsnippet = googlemeet_search_match_snippet($transcript, $needle);
                $filtered[] = $r;
            }
        }
    }

    return array_values($filtered);
}

/**
 * Filter recordings to those tagged with an exact AI topic.
 *
 * @param array $recordings Recording stdClass list.
 * @param string $topic Exact topic text.
 * @return array Filtered recordings, re-indexed.
 */
function googlemeet_filter_recordings_by_topic(array $recordings, string $topic): array {
    $foldedtopic = googlemeet_fold(trim($topic));
    if ($foldedtopic === '') {
        return $recordings;
    }
    return array_values(array_filter($recordings, static function($r) use ($foldedtopic) {
        foreach (($r->aitopics ?? []) as $t) {
            if (googlemeet_fold(trim((string)$t)) === $foldedtopic) {
                return true;
            }
        }
        return false;
    }));
}

/**
 * Load searchable large text fields for an already-listed recording set.
 *
 * The base recordings list deliberately omits these fields. Search views call this only
 * after applying the normal googlemeetid/visible/deleted constraints and before PHP filtering.
 *
 * @param array $recordings Recording stdClass list.
 * @param bool $includeprivatecontent Whether to attach notes/transcript text.
 * @return array The same recording list with notestext/transcripttext attached when available.
 */
function googlemeet_load_recording_search_content(array $recordings, bool $includeprivatecontent = true): array {
    global $DB;

    if (!$includeprivatecontent) {
        return $recordings;
    }

    $ids = [];
    foreach ($recordings as $recording) {
        if (!empty($recording->id)) {
            $ids[] = (int)$recording->id;
        }
    }
    $ids = array_values(array_unique($ids));
    if (empty($ids)) {
        return $recordings;
    }

    $searchrecords = $DB->get_records_list(
        'googlemeet_recordings',
        'id',
        $ids,
        '',
        'id, notestext, transcripttext'
    );

    foreach ($recordings as $recording) {
        $id = (int)($recording->id ?? 0);
        if ($id > 0 && isset($searchrecords[$id])) {
            $recording->notestext = $searchrecords[$id]->notestext ?? '';
            $recording->transcripttext = $searchrecords[$id]->transcripttext ?? '';
        }
    }

    return $recordings;
}

/**
 * Build a short plain-text snippet around the first folded search match.
 *
 * @param string $text Original, non-folded plain text.
 * @param string $foldedneedle Already-folded search needle.
 * @param int $length Target snippet length in characters.
 * @return string Snippet with ellipses when cropped.
 */
function googlemeet_search_match_snippet(string $text, string $foldedneedle, int $length = 120): string {
    if ($text === '' || $foldedneedle === '') {
        return '';
    }

    $foldedtext = googlemeet_fold($text);
    $pos = core_text::strpos($foldedtext, $foldedneedle);
    if ($pos === false) {
        return '';
    }

    $textlength = core_text::strlen($text);
    if ($textlength <= $length) {
        return trim((string)preg_replace('/\s+/u', ' ', $text));
    }

    $needlelength = core_text::strlen($foldedneedle);
    $matchlength = min($needlelength, $length);
    $before = intdiv($length - $matchlength, 2);
    $start = max(0, $pos - $before);
    $end = min($textlength, $start + $length);
    $matchend = min($textlength, $pos + $needlelength);
    if ($end < $matchend) {
        $end = $matchend;
        $start = max(0, $end - $length);
    }

    $snippet = core_text::substr($text, $start, $end - $start);
    $snippet = trim((string)preg_replace('/\s+/u', ' ', $snippet));
    if ($start > 0) {
        $snippet = '…' . $snippet;
    }
    if ($end < $textlength) {
        $snippet .= '…';
    }

    return $snippet;
}

/**
 * Distinct, naturally-sorted list of AI topics across recordings.
 *
 * @param array $recordings Recording stdClass list.
 * @return string[]
 */
function googlemeet_collect_topics(array $recordings): array {
    $seen = [];
    foreach ($recordings as $r) {
        foreach (($r->aitopics ?? []) as $t) {
            $t = (string)$t;
            if ($t !== '') {
                $seen[$t] = true;
            }
        }
    }
    $topics = array_keys($seen);
    sort($topics, SORT_NATURAL | SORT_FLAG_CASE);
    return $topics;
}

/**
 * Split a topic list into a small visible set plus an overflow count for card previews.
 *
 * @param array $topics Full topic list.
 * @param int $max Maximum visible topics.
 * @return array ['visible' => string[], 'overflow' => int]
 */
function googlemeet_topic_preview(array $topics, int $max = 3): array {
    $visible = array_slice(array_values($topics), 0, $max);
    return ['visible' => $visible, 'overflow' => max(0, count($topics) - count($visible))];
}

/**
 * Get icon mapping for font-awesome.
 */
function mod_googlemeet_get_fontawesome_icon_map() {
    return [
        'mod_googlemeet:logout' => 'fa-sign-out',
        'mod_googlemeet:play' => 'fa-play'
    ];
}

/**
 * Synchronizes Google Drive recordings with the database.
 *
 * @param int $googlemeetid the googlemeet ID
 * @param array $files the array of recordings
 * @param bool $deferenrichment Queue transcript/notes/permission enrichment instead of doing follow-up queues now.
 * @return array with 'recordings' list and 'stats' (inserted, updated, deleted, trashed, restored counts)
 */
function googlemeet_sync_recordings($googlemeetid, $files, bool $deferenrichment = false) {
    global $DB;

    $cm = get_coursemodule_from_instance('googlemeet', $googlemeetid, 0, false, MUST_EXIST);
    $context = context_module::instance($cm->id);
    require_capability('mod/googlemeet:syncgoogledrive', $context);

    $googlemeetrecordings = $DB->get_records('googlemeet_recordings', ['googlemeetid' => $googlemeetid]);

    // Build lookup maps for O(1) access instead of in_array() O(n).
    $recordingsbyid = [];
    foreach ($googlemeetrecordings as $rec) {
        $recordingsbyid[$rec->recordingid] = $rec;
    }

    $fileidsmap = [];
    $filesbyid = [];
    foreach ($files as $file) {
        if (isset($file->recordingId)) {
            $fileidsmap[$file->recordingId] = true;
            $filesbyid[$file->recordingId] = $file;
        }
    }

    $insertrecordings = [];
    $restorerecordings = [];
    $trashrecordings = [];

    foreach ($files as $file) {
        if (isset($file->unprocessed) || empty($file->recordingId)) {
            continue;
        }
        if (!isset($recordingsbyid[$file->recordingId])) {
            $insertrecordings[] = $file;
            continue;
        }
        if (!empty($recordingsbyid[$file->recordingId]->deleted)) {
            $restorerecordings[] = $file;
        }
    }

    $stats = [
        'inserted' => 0,
        'updated' => 0,
        'deleted' => 0,
        'trashed' => 0,
        'restored' => 0,
    ];

    $updatednotes = 0;
    foreach ($googlemeetrecordings as $googlemeetrecording) {
        // O(1) lookup with isset() instead of O(n) in_array().
        if (!isset($fileidsmap[$googlemeetrecording->recordingid])) {
            if (empty($googlemeetrecording->deleted)) {
                // Accumulate every orphaned active recording id, not just the last one.
                $trashrecordings[] = $googlemeetrecording->id;
            }
            continue;
        }

        if (!empty($googlemeetrecording->deleted)) {
            continue;
        }

        // Backfill notes for an existing recording that just received them (Gemini
        // notes are often published after the recording first synced). This is the
        // only field updated on existing rows; all Drive metadata stays immutable.
        if (empty($googlemeetrecording->notestext)
                && !empty($fileidsmap[$googlemeetrecording->recordingid])) {
            $incoming = $filesbyid[$googlemeetrecording->recordingid] ?? null;
            if ($incoming && !empty($incoming->notestext)) {
                $DB->update_record('googlemeet_recordings', (object)[
                    'id' => $googlemeetrecording->id,
                    'notestext' => $incoming->notestext,
                    'notesdocid' => $incoming->notesdocid ?? null,
                    'timemodified' => time(),
                ]);
                $updatednotes++;
            }
        }
    }
    $stats['updated'] = $updatednotes;

    if ($trashrecordings) {
        list($insql, $inparams) = $DB->get_in_or_equal($trashrecordings, SQL_PARAMS_NAMED);
        $now = time();
        $params = $inparams + [
            'deleted' => 1,
            'timedeleted' => $now,
            'trashreason' => \mod_googlemeet\local\recording_cleanup::TRASH_SYNC,
            'timemodified' => $now,
        ];
        $DB->execute("UPDATE {googlemeet_recordings}
                         SET deleted = :deleted,
                             timedeleted = :timedeleted,
                             trashreason = :trashreason,
                             timemodified = :timemodified
                       WHERE id $insql", $params);
        $stats['trashed'] = count($trashrecordings);
    }

    if ($restorerecordings) {
        $restoredrecordingids = [];
        foreach ($restorerecordings as $restorerecording) {
            $existing = $recordingsbyid[$restorerecording->recordingId];
            $restoredrecordingids[] = (int)$existing->id;
            $update = (object)[
                'id' => $existing->id,
                'name' => $restorerecording->name,
                'createdtime' => $restorerecording->createdTime,
                'duration' => $restorerecording->duration,
                'durationseconds' => googlemeet_recording_duration_to_seconds($restorerecording->duration) ?: null,
                'webviewlink' => $restorerecording->webViewLink,
                'deleted' => 0,
                'timedeleted' => 0,
                'trashreason' => '',
                'timemodified' => time(),
            ];
            if (empty($existing->notestext) && !empty($restorerecording->notestext)) {
                $update->notestext = $restorerecording->notestext;
                $update->notesdocid = $restorerecording->notesdocid ?? null;
            }
            $DB->update_record('googlemeet_recordings', $update);
        }
        $stats['restored'] = count($restorerecordings);
    } else {
        $restoredrecordingids = [];
    }

    $newrecordingids = [];
    if ($insertrecordings) {
        foreach ($insertrecordings as $insertrecording) {
            $recording = new stdClass();
            $recording->googlemeetid = $googlemeetid;
            $recording->recordingid = $insertrecording->recordingId;
            $recording->name = $insertrecording->name;
            $recording->createdtime = $insertrecording->createdTime;
            $recording->duration = $insertrecording->duration;
            $recording->durationseconds = googlemeet_recording_duration_to_seconds($insertrecording->duration) ?: null;
            $recording->webviewlink = $insertrecording->webViewLink;
            $recording->deleted = 0;
            $recording->timedeleted = 0;
            $recording->timemodified = time();

            // Add transcript if available.
            if (!empty($insertrecording->transcripttext)) {
                $recording->transcripttext = $insertrecording->transcripttext;
                $recording->transcriptfileid = $insertrecording->transcriptfileid ?? null;
            }

            // Add notes if available.
            if (!empty($insertrecording->notestext)) {
                $recording->notestext = $insertrecording->notestext;
                $recording->notesdocid = $insertrecording->notesdocid ?? null;
            }

            $newrecordingids[] = $DB->insert_record('googlemeet_recordings', $recording);
        }
        $stats['inserted'] = count($insertrecordings);

        $aiautogenerate = !$deferenrichment && !empty(get_config('googlemeet', 'ai_autogenerate'));
        if ($aiautogenerate) {
            $aiservice = new \mod_googlemeet\ai_service();
            if ($aiservice->is_available()) {
                foreach ($newrecordingids as $recordingid) {
                    $aiservice->queue_for_analysis($recordingid);
                }
            }
        }

        if (!$deferenrichment && $DB->record_exists('googlemeet_recording_subs', ['googlemeetid' => $googlemeetid])) {
            $task = new \mod_googlemeet\task\notify_new_recordings();
            $task->set_custom_data([
                'googlemeetid' => $googlemeetid,
                'newcount' => $stats['inserted'],
                'recordingids' => $newrecordingids,
            ]);
            \core\task\manager::queue_adhoc_task($task);
        }
    }

    if ($deferenrichment) {
        $enrichmentids = array_values(array_unique(array_merge($newrecordingids, $restoredrecordingids)));
        if (!empty($enrichmentids)) {
            $task = new \mod_googlemeet\task\process_recording_enrichment();
            $task->set_custom_data([
                'googlemeetid' => $googlemeetid,
                'recordingids' => $enrichmentids,
                // Restored recordings get their empty fields refilled but must not
                // retrigger AI analysis or "new recording" notifications (parity
                // with the inline/cron path, which only queues those for inserts).
                'newrecordingids' => $newrecordingids,
            ]);
            \core\task\manager::queue_adhoc_task($task, true);
        }
    }

    // Always update lastsync timestamp (single query instead of 3 redundant queries).
    $DB->set_field('googlemeet', 'lastsync', time(), ['id' => $googlemeetid]);

    return [
        'recordings' => googlemeet_list_recordings(['googlemeetid' => $googlemeetid]),
        'stats' => $stats,
        'newrecordingids' => $newrecordingids,
        'restoredrecordingids' => $restoredrecordingids,
    ];
}

/**
 * Save holiday/exclusion periods for a googlemeet instance.
 *
 * @param object $googlemeet The googlemeet instance data from the form.
 * @return void
 */
function googlemeet_save_holidays($googlemeet) {
    global $DB;

    // Delete all existing holiday periods for this instance.
    $DB->delete_records('googlemeet_holidays', ['googlemeetid' => $googlemeet->id]);

    // Only save holidays if recurrence is enabled.
    if (empty($googlemeet->addmultiply) || empty($googlemeet->holiday_repeats)) {
        return;
    }

    // Save new holiday periods.
    for ($i = 0; $i < $googlemeet->holiday_repeats; $i++) {
        $startkeyarr = "holidaystartdate";
        $endkeyarr = "holidayenddate";
        $namekeyarr = "holidayname";

        // Get data from the repeat elements (they come as arrays).
        $startdate = $googlemeet->{$startkeyarr}[$i] ?? null;
        $enddate = $googlemeet->{$endkeyarr}[$i] ?? null;
        $name = $googlemeet->{$namekeyarr}[$i] ?? '';

        // Only save if both dates are set and valid.
        if ($startdate && $enddate && $enddate >= $startdate) {
            $holiday = new stdClass();
            $holiday->googlemeetid = $googlemeet->id;
            $holiday->name = $name;
            $holiday->startdate = $startdate;
            $holiday->enddate = $enddate;
            $holiday->timemodified = time();

            $DB->insert_record('googlemeet_holidays', $holiday);
        }
    }
}

/**
 * Get holiday/exclusion periods for a googlemeet instance.
 *
 * @param int $googlemeetid The googlemeet instance ID.
 * @return array Array of holiday period objects.
 */
function googlemeet_get_holidays($googlemeetid) {
    global $DB;
    return $DB->get_records('googlemeet_holidays', ['googlemeetid' => $googlemeetid], 'startdate ASC');
}

/**
 * Check if a given date falls within any holiday period.
 *
 * @param int $timestamp The timestamp to check.
 * @param array $holidays Array of holiday period objects.
 * @return bool True if the date is within a holiday period.
 */
function googlemeet_is_holiday($timestamp, $holidays) {
    // Get start of day for the timestamp using the user's timezone (not the server's)
    // so the day comparison is consistent for users/courses in another timezone.
    $datestart = usergetmidnight($timestamp);

    foreach ($holidays as $holiday) {
        $holidaystart = usergetmidnight($holiday->startdate);
        $holidayend = usergetmidnight($holiday->enddate);

        if ($datestart >= $holidaystart && $datestart <= $holidayend) {
            return true;
        }
    }

    return false;
}

/**
 * Save cancelled dates for a googlemeet instance.
 *
 * @param object $googlemeet The googlemeet instance data from the form.
 * @return void
 */
function googlemeet_save_cancelled($googlemeet) {
    global $DB;

    // Delete all existing cancelled dates for this instance.
    $DB->delete_records('googlemeet_cancelled', ['googlemeetid' => $googlemeet->id]);

    if (empty($googlemeet->cancelled_repeats)) {
        return;
    }

    $cancelledbydate = [];
    for ($i = 0; $i < $googlemeet->cancelled_repeats; $i++) {
        $cancelleddate = $googlemeet->cancelleddate[$i] ?? null;
        $reason = trim((string)($googlemeet->cancelledreason[$i] ?? ''));

        if (empty($cancelleddate)) {
            continue;
        }

        $datekey = usergetmidnight((int)$cancelleddate);
        if (isset($cancelledbydate[$datekey]) && $cancelledbydate[$datekey]->reason !== '' && $reason === '') {
            continue;
        }

        $cancelled = new stdClass();
        $cancelled->googlemeetid = $googlemeet->id;
        $cancelled->cancelleddate = (int)$cancelleddate;
        $cancelled->reason = $reason;
        $cancelled->timemodified = time();
        $cancelledbydate[$datekey] = $cancelled;
    }

    ksort($cancelledbydate);
    foreach ($cancelledbydate as $cancelled) {
        $DB->insert_record('googlemeet_cancelled', $cancelled);
    }
}

/**
 * Get cancelled dates for a googlemeet instance.
 *
 * @param int $googlemeetid The googlemeet instance ID.
 * @return array Array of cancelled date objects.
 */
function googlemeet_get_cancelled($googlemeetid) {
    global $DB;
    return $DB->get_records('googlemeet_cancelled', ['googlemeetid' => $googlemeetid], 'cancelleddate ASC');
}

/**
 * Check if a given date is in the cancelled list.
 *
 * @param int $timestamp The timestamp to check.
 * @param array $cancelleddates Array of cancelled date objects.
 * @return object|false The cancelled date object if found, false otherwise.
 */
function googlemeet_is_cancelled($timestamp, $cancelleddates) {
    // Get start of day for the timestamp using the user's timezone (not the server's)
    // so the day comparison is consistent for users/courses in another timezone.
    $datestart = usergetmidnight($timestamp);

    foreach ($cancelleddates as $cancelled) {
        $cancelledstart = usergetmidnight($cancelled->cancelleddate);

        if ($datestart === $cancelledstart) {
            return $cancelled;
        }
    }

    return false;
}

// Track analytics: secondary navigation entries.

/**
 * Add the practice and report pages to the activity (secondary) navigation.
 *
 * @param settings_navigation $settingsnav Settings navigation.
 * @param navigation_node $googlemeetnode The activity node.
 * @return void
 */
function googlemeet_extend_settings_navigation(settings_navigation $settingsnav, navigation_node $googlemeetnode): void {
    $cm = $settingsnav->get_page()->cm;
    if (!$cm) {
        return;
    }
    $context = context_module::instance($cm->id);

    if (has_capability('mod/googlemeet:view', $context) && !has_capability('mod/googlemeet:managequestions', $context)) {
        $googlemeetnode->add(get_string('practice_page_title', 'googlemeet'),
            new moodle_url('/mod/googlemeet/practice.php', ['id' => $cm->id]),
            navigation_node::TYPE_SETTING, null, 'mod_googlemeet_practice', new pix_icon('i/questions', ''));
    }
    if (has_capability('mod/googlemeet:viewreports', $context)) {
        $googlemeetnode->add(get_string('report_title', 'googlemeet'),
            new moodle_url('/mod/googlemeet/report.php', ['id' => $cm->id]),
            navigation_node::TYPE_SETTING, null, 'mod_googlemeet_report', new pix_icon('i/report', ''));
    }
    // ANA-03: attendance read from Google Meet (site setting + activity opt-in).
    if (has_capability('mod/googlemeet:viewreports', $context) && \mod_googlemeet\local\attendance\scope::site_enabled()) {
        $googlemeetnode->add(get_string('attendance_title', 'googlemeet'),
            new moodle_url('/mod/googlemeet/attendance.php', ['id' => $cm->id]),
            navigation_node::TYPE_SETTING, null, 'mod_googlemeet_attendance', new pix_icon('i/users', ''));
    }
}

/**
 * Delete everything that depends on the given recordings (DAT-01), not the recording rows.
 *
 * Thin wrapper of {@see \mod_googlemeet\local\recording_cleanup::delete_dependents()}; use
 * recording_cleanup::purge_recordings() to also delete the recordings themselves.
 *
 * @param int[] $recordingids Recording ids of the activity of $context.
 * @param context_module $context Module context.
 * @return array Counters by kind.
 */
function googlemeet_delete_recording_dependents(array $recordingids, context_module $context): array {
    return \mod_googlemeet\local\recording_cleanup::delete_dependents($recordingids, $context);
}

/**
 * Course reset form elements.
 *
 * @param MoodleQuickForm $mform Reset form.
 * @return void
 */
function googlemeet_reset_course_form_definition(&$mform) {
    $mform->addElement('header', 'googlemeetheader', get_string('modulenameplural', 'googlemeet'));
    $mform->addElement('advcheckbox', 'reset_googlemeet_userdata', get_string('reset_userdata', 'googlemeet'));
    $mform->addHelpButton('reset_googlemeet_userdata', 'reset_userdata', 'googlemeet');
}

/**
 * Course reset form defaults.
 *
 * @param stdClass $course Course.
 * @return array
 */
function googlemeet_reset_course_form_defaults($course) {
    return ['reset_googlemeet_userdata' => 1];
}

/**
 * Course reset: delete the students' data of every Google Meet activity of the course.
 *
 * Recordings, AI analysis and practice questions are course content and are kept.
 *
 * @param stdClass $data Reset form data.
 * @return array Status rows.
 */
function googlemeet_reset_userdata($data) {
    global $DB;

    $status = [];
    if (empty($data->reset_googlemeet_userdata)) {
        return $status;
    }
    $ids = $DB->get_fieldset_select('googlemeet', 'id', 'course = ?', [$data->courseid]);
    \mod_googlemeet\local\recording_cleanup::delete_user_data($ids);
    $status[] = [
        'component' => get_string('modulenameplural', 'googlemeet'),
        'item' => get_string('reset_userdata', 'googlemeet'),
        'error' => false,
    ];
    return $status;
}

/**
 * Extra scopes requested when the admin connects the OAuth 2 system account (NIEAD central account).
 *
 * @param \core\oauth2\issuer $issuer
 * @return string Space separated scopes.
 */
function mod_googlemeet_oauth2_system_scopes(\core\oauth2\issuer $issuer) {
    if (get_config('googlemeet', 'mode') !== \mod_googlemeet\local\google\system_client::MODE_SYSTEM) {
        return '';
    }
    if ((int) $issuer->get('id') !== (int) get_config('googlemeet', 'issuerid')) {
        return '';
    }
    return \mod_googlemeet\local\google\system_client::scopes_string();
}
