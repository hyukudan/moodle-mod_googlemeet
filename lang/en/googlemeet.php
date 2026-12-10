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
 * Plugin strings are defined here.
 *
 * @package     mod_googlemeet
 * @category    string
 * @copyright   2020 Rone Santos <ronefel@hotmail.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accesstype'] = 'Who can join without asking';
$string['accesstype_desc'] = 'Meet access type for rooms created by the central account. Trusted: members of the central account\'s Workspace domain and people invited to the Calendar event (signed in with the invited Google account) join directly; anyone else asks to join and a host or co-host admits them. Open: anyone with the link joins directly (the link is only shown inside the course). Restricted: only invited people.';
$string['accesstype_open'] = 'Open: anyone with the link';
$string['accesstype_restricted'] = 'Restricted: invited people only';
$string['accesstype_trusted'] = 'Trusted: domain and invited people (recommended)';
$string['at'] = 'at';
$string['attendeeroles'] = 'Attendee roles';
$string['attendeeroles_desc'] = 'Users with these course roles are invited to the meeting.';
$string['autorecord'] = 'Record automatically';
$string['autorecord_help'] = 'Recording starts by itself when the meeting starts. The file is saved in the Google Drive of the central account and appears in this activity after the recording sync.';
$string['centralaccount'] = 'Central account';
$string['cohostdomains'] = 'Co-host e-mail domains';
$string['cohostdomains_desc'] = 'Optional. Comma separated domains allowed to become co-hosts. Users of other domains are invited as plain attendees. Empty = any domain.';
$string['cohostroles'] = 'Co-host roles';
$string['cohostroles_desc'] = 'Users with these course roles become co-hosts of the meeting (teachers, tutors).';
$string['defaultautorecord'] = 'Record automatically';
$string['defaultautorecord_desc'] = 'Default for new activities: recording starts by itself when the meeting starts.';
$string['defaultsyncparticipants'] = 'Sync participants';
$string['defaultsyncparticipants_desc'] = 'Default for new activities: invite enrolled students and make teachers co-hosts, keeping the list updated as enrolments change.';
$string['eventcourselink'] = 'Course in Moodle: {$a}';
$string['googleapierror'] = 'Google API error: {$a}';
$string['googleemailfield'] = 'Google account e-mail';
$string['googleemailfield_desc'] = 'Where to read the e-mail of each user\'s Google account for invitations and co-host roles. Use a custom profile field when people sign in to Google with an address other than their Moodle e-mail; users with the field empty fall back to the Moodle e-mail.';
$string['googleemailfield_moodle'] = 'Moodle e-mail';
$string['issuerid'] = 'OAuth service';
$string['issuerid_desc'] = '<a href="https://github.com/ronefel/moodle-mod_googlemeet/wiki/How-to-create-Client-ID-and-Client-Secret" target="_blank">How to set up an OAuth Service</a>';
$string['cachedef_userinfo'] = 'Linked Google account information (per session)';
$string['calendar_action_enterroom'] = 'Go to classroom';
$string['calendareventname'] = 'Live class: {$a}';
$string['checkweekdays'] = 'Select the days of the week that fall within the selected date range.';
$string['creatoremail'] = 'Organizer email';
$string['creatoremail_error'] = 'Enter a valid email address';
$string['creatoremail_changedenied'] = 'Only a site administrator, or the owner of that Google account while signed in to it, can change the organizer email.';
$string['creatoremail_help'] = 'Event organizer email';
$string['date'] = 'Date';
$string['duration'] = 'Duration';
$string['earlierto'] = 'The event date cannot be earlier than the course start date ({$a}).';
$string['emailcontent'] = 'Email content';
$string['emailcontent_default'] = '<p>Hi %userfirstname%,</p>
<p>This reminder is to remind you that there will be a Google meet event in %coursename%</p>
<p><b>%googlemeetname%</b></p>
<p>When: %eventdate% %duration% %timezone%</p>
<p>Access link: %url%</p>';
$string['emailcontent_help'] = 'When a notification is sent to a student, it takes the email content from this field. The following wildcards can be used:
<ul>
<li>%userfirstname%</li>
<li>%userlastname%</li>
<li>%coursename%</li>
<li>%googlemeetname%</li>
<li>%eventdate%</li>
<li>%duration%</li>
<li>%timezone%</li>
<li>%url%</li>
<li>%cmid%</li>
</ul>';
$string['entertheroom'] = 'Join the live class';
$string['eventdate'] = 'Event date';
$string['eventdetails'] = 'Event details';
$string['from'] = 'from';
$string['googlemeet:addinstance'] = 'Add a new Google Meet™ for Moodle';
$string['googlemeet:editrecording'] = 'Edit recordings';
$string['googlemeet:removerecording'] = 'Remove recordings';
$string['googlemeet:syncgoogledrive'] = 'Sync with Google Drive';
$string['googlemeet:view'] = 'View Google Meet™ for Moodle content';
$string['googleeventcreationfailed'] = 'The Google Meet room or Calendar event could not be created. The activity was saved; try saving it again later or sync it from the activity page.';
$string['hide'] = 'Hide';
$string['invalideventenddate'] = 'This date can not be earlier than the "Event date"';
$string['invalideventendtime'] = 'The end time must be greater than start time';
$string['invalidissuerid'] = 'The OAuth service selected in the "Google Meet™ for Moodle" settings is not supported by Google';
$string['invalidstoredurl'] = 'Cannot display this resource, Google Meet URL is invalid.';
$string['invalidstoredurl_editor'] = 'The Google Meet URL stored for this activity is invalid, so the join button is hidden. Students can still see the recordings. <a href="{$a}">Edit the activity settings</a> to fix it.';
$string['mode'] = 'Operation mode';
$string['mode_desc'] = 'Central account: every room is organised by the Google account connected as the system account of the OAuth 2 service above, in any Google Workspace domain. Teacher account: each teacher links their own Google account (original behaviour).';
$string['mode_system'] = 'Central account (system account)';
$string['mode_teacher'] = 'Teacher account';
$string['privacy:metadata:googlemeet_members'] = 'Users invited to the Google Meet room by the central account, with their role (attendee or co-host).';
$string['privacy:metadata:googlemeet_members:email'] = 'Google account e-mail used for the invitation.';
$string['privacy:metadata:googlemeet_members:googlemeetid'] = 'The Google Meet activity.';
$string['privacy:metadata:googlemeet_members:role'] = 'Attendee or co-host.';
$string['privacy:metadata:googlemeet_members:userid'] = 'The invited user.';
$string['recordingnotfound'] = 'This recording is no longer available or has been deleted.';
$string['isnotcreatoremail'] = 'Log in with organizer account or change organizer email in settings to sync recordings.';
$string['lastsync'] = 'Last sync:';
$string['loading'] = 'Loading';
$string['logintoaccount'] = 'Log in to your Google account';
$string['logintoyourgoogleaccount'] = 'Log in to your Google account so that the Google Meet URL can be automatically created';
$string['loggedinaccount'] = 'Connected Google account';
$string['logout'] = 'Logout';
$string['manage'] = 'Manage';
$string['messageprovider:notification'] = 'Google Meet event start reminder';
$string['minutesbefore'] = 'Minutes before';
$string['minutesbefore_help'] = 'Number of minutes before the start of the event when the notification should be send.';
$string['modulename'] = 'Google Meet™ for Moodle';
$string['modulename_help'] = 'The Google Meet™ module for Moodle allows the teacher to create a Google Meet room as a course resource and after the meetings make available to the students the recordings, saved in Google Drive.
<p>©2018 Google LLC All rights reserved.<br/>
Google Meet and the Google Meet logo are registered trademarks of Google LLC.</p>';
$string['modulenameplural'] = 'Google Meet™ for Moodle instances';
$string['multieventdateexpanded'] = 'Recurrence of the event date expanded';
$string['multieventdateexpanded_desc'] = 'Show the "Recurrence of the event date" settings as expanded by default when creating new Room.';
$string['name'] = 'Name';
$string['never'] = 'Never';
$string['notification'] = 'Notification';
$string['notificationexpanded'] = 'Notification expanded';
$string['notify'] = 'Send notification to the student';
$string['notify_help'] = 'If checked, a notification will be sent to the student about the start date of the event.';
$string['notifycationexpanded_desc'] = 'Show the "Notification" settings as expanded by default when creating new Room.';
$string['notifytask'] = 'Google Meet™ for Moodle notification task';
$string['or'] = 'or';
$string['play'] = 'Play';
$string['pluginadministration'] = 'Google Meet™ for Moodle administration';
$string['pluginname'] = 'Google Meet™ for Moodle';
$string['privacy:metadata:googlemeet_notify_done'] = 'Records notifications sent to users about the start of events. This data is temporary and is deleted after the event start date.';
$string['privacy:metadata:googlemeet_notify_done:eventid'] = 'The event ID';
$string['privacy:metadata:googlemeet_notify_done:userid'] = 'The user ID';
$string['privacy:metadata:googlemeet_notify_done:timesent'] = 'The timestamp indicating when the user received a notification';
$string['recording'] = 'Recording';
$string['recordings'] = 'Recordings';
$string['recordings_count'] = '{$a} recording(s)';
$string['recording_watch'] = 'Watch recording';
$string['recording_hidden'] = 'Hidden from students';
$string['recordingswiththename'] = 'Recordings with the name:';
$string['recurrenceeventdate'] = 'Recurrence of the event date';
$string['recurrenceeventdate_help'] = 'This function makes it possible to create multiple recurrences from the event date.
<br>* <strong>Repeat on</strong>: Select the days of the week that your class will meet (for example, Monday / Wednesday / Friday).
<br>* <strong>Repeat every</strong>: This allows for a frequency setting. If your class will meet every week, select 1; will meet every two weeks, select 2; every 3 weeks, select 3, etc.
<br>* <strong>Repeat until</strong>: Select the last day of the meeting (the last day you want to take the recurring date of the event).';
$string['repeatasfollows'] = 'Repeat the event date above as follows';
$string['repeatevery'] = 'Repeat every';
$string['repeaton'] = 'Repeat on';
$string['repeatuntil'] = 'Repeat until';
$string['roomcreator'] = 'Organizer:';
$string['roomname'] = 'Room name';
$string['roomurl'] = 'Room url';
$string['roomurl_caution'] = '<strong>Caution!</strong> If the room URL or organizer email is changed, synchronized recordings can be removed in the next synchronization.';
$string['roomurl_desc'] = 'The room URL will be automatically generated.';
$string['roomurlexpanded'] = 'Room url expanded';
$string['roomurlexpanded_desc'] = 'Show the "Room url" settings as expanded by default when creating new Room.';
$string['sendinvites'] = 'Send Google invitations';
$string['sendinvites_desc'] = 'Google Calendar sends invitation and update e-mails to attendees.';
$string['servicenotenabled'] = 'Access not configured. Make sure the \'Google Drive API\' and \'Google Calendar API\' services are enabled.';
$string['sessionexpired'] = 'Your Google account session expired in the middle of the process, please login again.';
$string['show'] = 'Show';
$string['strftimedm'] = '%d %b';
$string['strftimedmweekday'] = '%a %d %b';
$string['strftimedmy'] = '%a. %d %b. %Y';
$string['strftimedmyhm'] = '%a. %d %b. %Y %H:%M';
$string['strftimehm'] = '%H:%M';
$string['syncparticipants'] = 'Sync participants';
$string['syncparticipants_help'] = 'Invites the students enrolled in the course to the Calendar event and makes teachers and tutors co-hosts of the room. The list follows enrolment changes automatically.';
$string['syncwithgoogledrive'] = 'Sync with Google Drive';
$string['sync_settings'] = 'Sync settings';
$string['sync_help_title'] = 'How sync works';
$string['sync_info'] = 'Wait at least 10 minutes for the recording file to be generated and saved in "My Drive > Meet Recordings" of the organizer.
<p></p>
To remove a recording first delete the recording file from Google Drive and after click the sync button above.
<p></p>
To record a meeting, make sure:
<ul>
    <li>You haven\'t met your personal Drive quota.</li>
    <li>Your organization hasn\'t met its Drive quota.</li>
</ul>
If you have space in your Drive, but your organization doesn\'t have space, you can\'t record the meeting.
<p></p>
For more information, look this Help Center article:
<br>
<a href="https://notifications.google.com/g/p/APNL1TjJltVk6EcLPyFTJ8V_9ty1FeTAD0XSSJVLiaWPezIaQKfIPd1kGURFUMVV3I5yHgVZoOgxkl4gySV-4SCf2pZ27Vk8Iy9DnHSQBqtK51uG3Gyz" target="_blank" rel="nofollow noopener">https://support.google.com/meet/answer/9308681</a>';
$string['sync_notloggedin'] = 'Log in to your Google account for the synchronize Google Meet recording with Moodle';
$string['sync_new_recordings'] = '{$a} new recording(s) added';
$string['sync_updated_recordings'] = '{$a} recording(s) updated';
$string['sync_deleted_recordings'] = '{$a} recording(s) removed';
$string['sync_trashed_recordings'] = '{$a} recording(s) moved to trash';
$string['sync_restored_recordings'] = '{$a} recording(s) restored from trash';
$string['sync_already_running'] = 'Sync already in progress. Try again in a few minutes.';
$string['sync_enrichment_queued'] = 'Transcripts, notes and permissions are being processed in the background.';
$string['sync_no_changes'] = 'Sync complete. {$a} recording(s) already up to date';
$string['sync_no_recordings_found'] = 'Sync complete. No recordings found in Google Drive for this meeting';
$string['systemaccountnotconnected'] = 'The Google system account is not connected. Ask the site administrator to connect it in the OAuth 2 services page.';
$string['systemheading'] = 'Central Google account';
$string['systemheading_desc'] = 'Select the Google OAuth 2 service above, choose "Central account" and save. Then connect the recording account as the system account at <a href="{$a}">OAuth 2 services</a>. Reconnect it whenever this plugin requests new scopes.';
$string['task_syncparticipants'] = 'Sync Google Meet participants';
$string['thereisnorecordingtoshow'] = 'There are no recorded classes yet.';
$string['timeahead'] = 'Is not possible to create multiple recurrences of the event date that exceed one year, adjust the start and end dates.';
$string['timedate'] = '%d/%m/%Y %H:%M';
$string['to'] = 'to';
$string['today'] = 'Today';
$string['upcomingevents'] = 'Upcoming events';
$string['event_status_live'] = 'Live now';
$string['event_status_soon'] = 'Starting soon';
$string['event_status_scheduled'] = 'Scheduled';
$string['event_countdown_started'] = 'Started';
$string['event_countdown_starts_in_prefix'] = 'Starts in';
$string['event_starts_in'] = 'Starts in {$a}';
$string['event_started_ago'] = 'Started {$a} ago';
$string['event_join_now'] = 'Join now';
$string['event_time_minutes'] = '{$a} min';
$string['event_time_hours'] = '{$a}h';
$string['event_time_days'] = '{$a}d';
$string['event_no_upcoming'] = 'No live classes scheduled';
$string['room_enter_live'] = 'LIVE · Join the class';
$string['room_enter_soon'] = 'Join the live class';
$string['room_enter_soon_countdown'] = 'Join the live class';
$string['room_enter_teacher'] = 'Prepare the live class · Join';
$string['room_next_class'] = 'Next class: {$a}';
$string['room_teacher_note'] = 'Available to teaching staff to prepare the live class.';
$string['url'] = '';
$string['url_failed'] = 'A valid Google Meet URL is required';
$string['url_help'] = 'E.g. https://meet.google.com/aaa-aaaa-aaa';
$string['visible'] = 'Visible';
$string['week'] = 'Week(s)';

// Holiday/exclusion periods.
$string['holidayperiods'] = 'Exclusion periods';
$string['holidayperiods_help'] = 'Define periods during which no events will be scheduled (e.g., Christmas holidays, Easter break). Events that would fall within these periods will be skipped.';
$string['addholidayperiod'] = 'Add exclusion period';
$string['removeholidayperiod'] = 'Remove';
$string['holidayname'] = 'Name (optional)';
$string['holidayname_placeholder'] = 'e.g., Christmas holidays';
$string['holidaystartdate'] = 'Start date';
$string['holidayenddate'] = 'End date';
$string['invalidholidayenddate'] = 'The end date of an exclusion period cannot be earlier than its start date';
$string['noholidayperiods'] = 'No exclusion periods defined';

// Cancelled dates.
$string['cancelleddates'] = 'Cancelled sessions';
$string['cancelleddates_help'] = 'Define individual dates when sessions are cancelled (e.g., sick day, public holiday). These sessions will appear with a "Cancelled" indicator rather than being hidden.';
$string['addcancelleddate'] = 'Add cancelled date';
$string['removecancelleddate'] = 'Remove';
$string['cancelleddate'] = 'Date';
$string['cancelledreason'] = 'Reason (optional)';
$string['cancelledreason_placeholder'] = 'e.g., Teacher illness';
$string['event_status_cancelled'] = 'Cancelled';

// Max upcoming events.
$string['maxupcomingevents'] = 'Maximum upcoming events';
$string['maxupcomingevents_help'] = 'Select the maximum number of upcoming events to display on the activity page.';

// Recordings settings.
$string['recordingssettings'] = 'Recordings display settings';
$string['maxrecordings'] = 'Recordings per page';
$string['maxrecordings_help'] = 'Select the maximum number of recordings to display per page. Additional recordings will be accessible via pagination.';
$string['recordingsorder'] = 'Recordings order';
$string['recordingsorder_help'] = 'Select whether to show newest or oldest recordings first.';
$string['recordingsorder_desc'] = 'Newest first';
$string['recordingsorder_desc_short'] = 'Recent';
$string['recordingsorder_asc'] = 'Oldest first';
$string['recordingsorder_asc_short'] = 'Oldest';
$string['recordingfilter'] = 'Recording name filter';
$string['recordingfilter_placeholder'] = 'e.g. Unit 3 class';
$string['recordingfilter_help'] = 'Enter a custom text pattern to filter recordings from Google Drive. The sync will only include recordings whose filename contains this text. This is useful when the recording name in Google Drive (from Google Calendar) differs from the activity name in Moodle. Leave empty to use the default filtering (activity name or meeting code).';
$string['autosynchours'] = 'Auto-sync hours after session end';
$string['autosynchours_help'] = 'Hours to wait after a scheduled session ends before automatically syncing recordings from Google Drive. Set to 0 to disable auto-sync (teachers still can sync manually). Retry policy is controlled site-wide via "Max sync attempts" and "Retry interval".';
$string['autosynchours_default'] = 'Auto-sync default hours';
$string['autosynchours_default_desc'] = 'Default value for "Auto-sync hours after session end" on newly-created Google Meet activities.';
$string['maxsyncattempts'] = 'Max sync attempts';
$string['maxsyncattempts_desc'] = 'Maximum number of auto-sync attempts per event before giving up. Set to 1 to keep the original single-attempt behaviour. Higher values let the task recover from transient failures (token revoked, Drive API errors, recording not yet processed).';
$string['syncretryinterval'] = 'Retry interval (seconds)';
$string['syncretryinterval_desc'] = 'Seconds to wait between two failed auto-sync attempts for the same event. Minimum 60.';
$string['process_autosync_task'] = 'Auto-sync Google Meet recordings after sessions end';
$string['process_recording_enrichment_task'] = 'Process Google Meet recording enrichment';
$string['recordings_pagination_info'] = 'Showing {$a->start} to {$a->end} of {$a->total} classes';
$string['recordings_page_previous'] = 'Previous';
$string['recordings_page_next'] = 'Next';
$string['recordings_sort_by'] = 'Sort by';
$string['recordings_showing'] = 'Showing';

// AI Features.
$string['ai_settings'] = 'AI Features (Gemini)';
$string['ai_settings_desc'] = 'Configure AI-powered features using Google Gemini to automatically generate summaries, key points, and transcripts from your meeting recordings.';
$string['enableai'] = 'Enable AI features';
$string['enableai_desc'] = 'Enable AI-powered analysis of meeting recordings using Google Gemini.';
$string['geminiapikey'] = 'Gemini API Key';
$string['geminiapikey_desc'] = 'Enter your Google Gemini API key. Get one free at <a href="https://aistudio.google.com/app/apikey" target="_blank">Google AI Studio</a>.';
$string['aimodel'] = 'AI Model';
$string['aicontext'] = 'Teaching context for AI';
$string['aicontext_desc'] = 'Short description of the kind of classes on this site (subject area, audience, exam or qualification being prepared). It is added to every Gemini prompt so summaries, topics, chapters and practice questions use the right focus and terminology. Example: "Live preparation classes for nursing licensing exams". Leave empty to send no context. Maximum 500 characters.';
$string['aimodel_desc'] = 'Select the Gemini model to use for analysis. Flash is faster and has a generous free tier, Pro is more capable but has lower free limits.';
$string['ai_autogenerate'] = 'Auto-generate analysis';
$string['ai_autogenerate_desc'] = 'Automatically generate AI analysis when new recordings are synced.';
$string['ai_analysis'] = 'AI analysis';
$string['ai_summary'] = 'Summary';
$string['ai_keypoints'] = 'Key Points';
$string['ai_transcript'] = 'Transcript';
$string['ai_topics'] = 'Topics';
$string['ai_generate'] = 'Generate AI Analysis';
$string['ai_regenerate'] = 'Regenerate';
$string['ai_generating'] = 'Generating analysis…';
$string['ai_status_pending'] = 'Pending';
$string['ai_status_processing'] = 'Processing';
$string['ai_status_completed'] = 'Completed';
$string['ai_status_failed'] = 'Failed';
$string['ai_noanalysis'] = 'No AI analysis available yet.';
$string['ai_notconfigured'] = 'AI analysis is not enabled for this site.';
$string['ai_noanalysis_hint'] = 'Click the button above to generate an AI summary, key points, and transcript.';
$string['ai_error'] = 'Error generating analysis: {$a}';
$string['ai_not_configured'] = 'AI features are not configured. Please contact your administrator.';
$string['googlemeet:generateai'] = 'Generate AI analysis for recordings';
$string['googlemeet:managequestions'] = 'Manage AI practice questions for recordings';
$string['ai_generated_on'] = 'Generated';
$string['ai_model'] = 'Model';
$string['ai_copy_transcript'] = 'Copy';
$string['ai_copied'] = 'Copied!';
$string['ai_process_task'] = 'Process pending AI analyses';
$string['ai_analysis_available'] = 'AI analysis available';
$string['ai_keypoints_count'] = '{$a} key point';
$string['ai_keypoints_count_plural'] = '{$a} key points';
$string['ai_transcript_loading'] = 'Loading transcript…';
$string['ai_transcript_unavailable'] = 'No transcript available for this recording.';
$string['ai_error_unknown'] = 'An unknown error occurred. Please try again.';
$string['ai_subtitles_unavailable'] = 'No auto-generated subtitles were found for this recording. Click "Transcribe from video" to download the full recording and generate a transcript instead.';
$string['ai_transcribe_from_video'] = 'Transcribe from video';
$string['ai_transcribe_from_video_confirm'] = 'This will download the full video (may be several GB). Do you want to continue?';
$string['ai_processing_background'] = 'Analysis in progress';
$string['ai_processing_background_hint'] = 'The recording transcript is being retrieved and analyzed (the video itself is not downloaded). This may take a few minutes. The page will automatically update when complete.';
$string['ai_check_status'] = 'Check status';
$string['ai_process_video_task'] = 'Process video AI analysis';
$string['ai_edit_manual'] = 'Edit analysis';
$string['ai_edit_manual_title'] = 'Edit AI Analysis';
$string['ai_edit_summary_placeholder'] = 'Enter a summary of the class…';
$string['ai_edit_keypoints_placeholder'] = 'Enter key points (one per line)…';
$string['ai_edit_topics_placeholder'] = 'Enter topics (comma or newline separated)…';
$string['ai_edit_transcript_placeholder'] = 'Paste the transcript here…';
$string['ai_edit_save'] = 'Save';
$string['ai_edit_cancel'] = 'Cancel';
$string['ai_edit_saving'] = 'Saving…';
$string['ai_edit_saved'] = 'Analysis saved successfully';
$string['ai_analyze_with_gemini'] = 'Analyze with Gemini';
$string['ai_analyze_transcript_hint'] = 'Paste the transcript from Google Meet and click "Analyze with Gemini" to auto-generate summary, key points and topics.';
$string['ai_analyze_empty_transcript'] = 'Please paste a transcript first';
$string['ai_analyzing'] = 'Analyzing…';
$string['ai_analyze_success'] = 'Analysis completed! Review and save the results.';
$string['hub_back_to_recordings'] = 'Back to lessons';
$string['hub_tab_summary'] = 'Summary';
$string['hub_tab_questions'] = 'Questions';
$string['hub_tab_transcript'] = 'Transcript';
$string['hub_tab_materials'] = 'Materials';
$string['attachmentsheader'] = 'Attachments';
$string['attachments'] = 'Files for students to download';
$string['attachments_help'] = 'Upload files here (PDFs, slides, documents, etc.). Enrolled students will see them as a download list on the activity page. Leave empty to display nothing.';
$string['material_saved'] = 'Materials saved';
$string['materials_invalidrecording'] = 'Choose a recording to manage its materials.';
$string['materials_empty_teacher'] = 'No materials yet; add the first one.';
$string['materials_manage'] = 'Manage materials';
$string['materials_none'] = 'No materials are available for this recording.';
$string['materials_upload'] = 'Materials';
$string['openindrive'] = 'Open in Drive';
$string['chapters_student_hint'] = 'The video cannot be played here; use the timestamps as a reference while watching it in Drive.';
$string['chapters_teacher_hint'] = 'The video cannot be played here; select a chapter to highlight its timestamp in the transcript.';
$string['chapters_show'] = 'Show';
$string['chapters_hide'] = 'Hide';
$string['chapter_seek_announce'] = 'Video moved to {$a}';
$string['timestamp_seek_aria'] = 'Jump to {$a} in the video';
$string['chapter_copy_link'] = 'Copy link to this moment';
$string['chapter_copy_link_aria'] = 'Copy link to {$a}';
$string['chapter_link_copied'] = 'Link to {$a} copied';
$string['chapter_link_copy_manual'] = 'Copy this link: {$a}';
$string['recording_resume_note'] = 'Last point you jumped to from Moodle (not the exact playback position).';
$string['transcript_search_label'] = 'Search the transcript';
$string['transcript_search_placeholder'] = 'Search the transcript… (Enter: next match)';
$string['transcript_search_count'] = '{$a} matches';
$string['transcript_search_none'] = 'No matches';
$string['transcript_search_match_aria'] = 'Match: jump to {$a} in the video';
$string['chapter_jump_aria'] = '{$a->title}, starts at {$a->timestamp}';
$string['chapter_no_transcript_error'] = 'No transcript is available to generate chapters.';
$string['chapter_timestamp_copied'] = 'Timestamp copied: {$a}';
$string['chapter_timestamp_reference'] = 'Timestamp: {$a}';
$string['chapter_transcript_highlighted'] = 'Transcript moved to {$a}';
$string['classroom_kicker'] = 'Live class';
$string['classroom_lessons'] = 'Recorded classes';
$string['continue_watching_cta'] = 'Continue watching';
$string['continue_watching_empty'] = 'Your next pending class will appear here once classes are recorded.';
$string['continue_watching_empty_title'] = 'No pending classes';
$string['continue_watching_label'] = 'Continue watching';
$string['continue_latest_cta'] = 'View class';
$string['continue_latest_label'] = 'Latest class';
$string['hero_campus_calendar_link'] = 'View in campus calendar';
$string['hero_full_schedule_link'] = 'View full schedule';
$string['hero_next_classes'] = 'Upcoming classes';
$string['lesson_has_test'] = 'Practice test';
$string['player_help_body'] = 'Sign in to Google or allow third-party cookies for drive.google.com. If the recording is very recent it may not be shared with you yet: try again later or open it in Drive.';
$string['recording_embed_unavailable_help'] = 'It may not be shared yet or it is not a Drive video file. Try opening it in Drive.';
$string['recording_embed_unavailable'] = 'This recording cannot be played embedded.';
$string['recording_hide_from_students_button'] = 'Hide from students';
$string['recording_mark_viewed'] = 'Mark as viewed';
$string['recording_progress_aria'] = 'Viewing status: {$a}';
$string['recording_progress_completed'] = 'Viewed';
$string['recording_progress_meter'] = 'Viewing progress';
$string['recording_progress_partial'] = 'Started';
$string['recording_progress_unseen'] = 'Not viewed';
$string['recording_progress_saving'] = 'Saving...';
$string['recording_show_to_students_button'] = 'Show to students';
$string['schedule_next_badge'] = 'Next';
$string['schedule_sync_note'] = 'Schedule set by the teaching team.';
$string['schedule_title'] = 'Class schedule';
$string['question_advanced_edit'] = 'Advanced edit in question bank';
$string['question_bulk_discard'] = 'Discard selected';
$string['question_category_name'] = 'Google Meet: {$a}';
$string['question_correct_answer'] = 'Correct answer';
$string['question_discard'] = 'Discard';
$string['question_discard_ready_error'] = 'Only draft questions can be discarded.';
$string['question_edit'] = 'Edit';
$string['question_empty_student'] = 'No questions have been published for this class yet.';
$string['question_empty_teacher'] = 'Generate questions with AI to create drafts for teacher review.';
$string['question_explanation'] = 'Explanation and reference';
$string['question_generate_ai'] = 'Generate questions with AI';
$string['question_generate_more'] = 'Generate more';
$string['question_generate_task'] = 'Generate Google Meet AI questions';
$string['question_generating'] = 'Generating questions...';
$string['question_no_reference'] = 'no reference detected';
$string['question_no_transcript_error'] = 'No transcript is available to generate questions.';
$string['question_publish'] = 'Publish';
$string['question_reference_label'] = 'Reference:';
$string['question_status_draft'] = 'Draft';
$string['question_status_published'] = 'Published';
$string['question_stem'] = 'Question';
$string['question_unpublish'] = 'Unpublish';
$string['practice_check'] = 'Check';
$string['practice_correct'] = 'Correct';
$string['practice_correct_answer'] = 'Correct answer:';
$string['practice_finish'] = 'Finish';
$string['practice_incorrect'] = 'Incorrect';
$string['practice_loading'] = 'Loading questions...';
$string['practice_next'] = 'Next';
$string['practice_retry'] = 'Retry';
$string['practice_title'] = 'Practice questions';
$string['practice_progress'] = 'Question {$a->current} of {$a->total}';
$string['showhide'] = 'Show/hide';

// Error handling and privacy (security/quality review 2026-05-30).
$string['ai_error_generic'] = 'Error generating analysis. Please try again later or contact your administrator.';
$string['ai_invalid_analysis'] = 'The AI returned an analysis that could not be parsed: {$a}';
$string['ai_video_not_public'] = 'Cannot download the recording for full-video analysis. This option requires the recording to be shared publicly ("Anyone with the link"), which is controlled by the "Make recordings public" setting, or for auto-generated subtitles to be available. The downloaded content was an error page, not a video.';
$string['makerecordingspublic'] = 'Make recordings publicly accessible';
$string['makerecordingspublic_desc'] = 'When enabled, synced recordings are granted "anyone with the link" read access on Google Drive so that enrolled students (who are not the Drive owner) can play the embedded recording. Disabling this improves privacy but breaks playback for everyone except the Google account that owns the recordings.';
$string['noeventswithperiod'] = 'With the selected days and "Repeat every N weeks" period, no events would fall within the chosen date range. Reduce the period or extend the end date.';
$string['privacy:metadata:core_oauth2'] = 'The Google Meet activity makes use of the OAuth 2 subsystem to authenticate users against Google services.';
$string['privacy:metadata:googlemeet'] = 'Information about the Google Meet activity instances.';
$string['privacy:metadata:googlemeet:creatoremail'] = 'The email address of the Google account used to create the Meet room. This identifies the creator but is stored as an activity property, not linked to a Moodle user account.';
$string['privacy:metadata:googlemeet_ai_analysis'] = 'AI-generated analysis of recordings. The transcript may incidentally contain the names or voices of session participants. The content is associated with a recording; the only Moodle user stored is the teacher who published it to students (reviewedby).';
$string['privacy:metadata:googlemeet_ai_analysis:summary'] = 'An AI-generated summary of the recording content.';
$string['privacy:metadata:googlemeet_ai_analysis:keypoints'] = 'AI-generated key points extracted from the recording content.';
$string['privacy:metadata:googlemeet_ai_analysis:topics'] = 'AI-generated topics discussed in the recording content.';
$string['privacy:metadata:googlemeet_ai_analysis:chapters'] = 'AI-generated timestamped chapters extracted from the recording transcript.';
$string['privacy:metadata:googlemeet_ai_analysis:transcript'] = 'A transcript of the recording, which may contain the names or voices of session participants.';
$string['privacy:metadata:googlemeet_recordings'] = 'Information about recordings synced from Google Drive, including the original Meet transcript. The transcript may contain the names or speech of session participants. The content is associated with a recording; the only Moodle user stored is the teacher who published it to students (reviewedby).';
$string['privacy:metadata:googlemeet_recordings:name'] = 'The name of the recording file.';
$string['privacy:metadata:googlemeet_recordings:webviewlink'] = 'The Google Drive link used to view the recording.';
$string['privacy:metadata:googlemeet_recordings:transcripttext'] = 'The original Google Meet transcript of the recording, which may contain the names or speech of session participants.';
$string['privacy:metadata:googlemeet_recordings:transcriptfileid'] = 'The Google Drive file identifier of the recording transcript.';
$string['privacy:metadata:googlemeet_recordings:notestext'] = 'The Gemini-generated meeting notes for the recording, which may contain the names or contributions of session participants.';
$string['privacy:metadata:googlemeet_recordings:notesdocid'] = 'The Google Drive document identifier of the recording notes.';
$string['privacy:metadata:google_gemini'] = 'Recording transcripts and, as a fallback, the full recording video are sent to the Google Gemini API to generate the analysis. These may contain personal data such as participants'."'".' names and voices.';
$string['privacy:metadata:google_gemini:transcript'] = 'The transcript text of the recording sent for analysis.';
$string['privacy:metadata:google_gemini:video'] = 'The full recording video file, sent for analysis when no transcript is available.';
$string['privacy:metadata:google_drive'] = 'Recordings are read from the user'."'".'s Google Drive on their behalf using their OAuth 2 authorisation.';
$string['privacy:metadata:google_drive:userid'] = 'The identity of the authenticated user is sent to Google Drive to access their recordings.';
$string['privacy:metadata:google_calendar'] = 'Calendar events and the Meet room are created and read in the user'."'".'s Google Calendar on their behalf using their OAuth 2 authorisation.';
$string['privacy:metadata:google_calendar:userid'] = 'The identity of the authenticated user is sent to Google Calendar to manage their events and Meet room.';
$string['subtitlelanguage'] = 'Subtitle language';
$string['subtitlelanguage_desc'] = 'Language code used when extracting auto-generated subtitles from Google Drive recordings (e.g. es, en, pt-BR). Defaults to es.';
$string['ytdlppath'] = 'yt-dlp path';
$string['ytdlppath_desc'] = 'Full path to the yt-dlp executable used to extract Google Drive auto-generated subtitles. Leave empty to auto-detect it from PATH. Use a path that only administrators can write to (never /tmp). If yt-dlp is not found, subtitle extraction is skipped and AI analysis falls back to uploading the full video.';
$string['googlemeet:subscriberecordings'] = 'Subscribe to new recording notifications';
$string['messageprovider:recordingavailable'] = 'Google Meet recording available';
$string['privacy:metadata:googlemeet_recording_subs'] = 'Stores users who have subscribed to notifications when new recordings are available for a Google Meet activity.';
$string['privacy:metadata:googlemeet_recording_subs:googlemeetid'] = 'The Google Meet activity ID.';
$string['privacy:metadata:googlemeet_recording_subs:userid'] = 'The user ID.';
$string['privacy:metadata:googlemeet_recording_subs:timecreated'] = 'The timestamp indicating when the user subscribed to recording notifications.';
$string['privacy:metadata:googlemeet_recording_progress'] = 'Stores each user\'s viewing progress for Google Meet recordings.';
$string['privacy:metadata:googlemeet_recording_progress:recordingid'] = 'The recording ID.';
$string['privacy:metadata:googlemeet_recording_progress:userid'] = 'The user ID.';
$string['privacy:metadata:googlemeet_recording_progress:watchedseconds'] = 'Accumulated visible-page seconds from the heartbeat proxy.';
$string['privacy:metadata:googlemeet_recording_progress:completed'] = 'Whether the recording has been marked as viewed.';
$string['privacy:metadata:googlemeet_recording_progress:timecreated'] = 'The timestamp when viewing progress was first created.';
$string['privacy:metadata:googlemeet_recording_progress:timemodified'] = 'The timestamp when viewing progress was last updated.';
$string['recordingprogress'] = 'Recording viewing progress';
$string['recordingavailable_body'] = '{$a->count} new recording(s) are available in {$a->name}.' . "\n\n" . 'Open the activity: {$a->url}';
$string['recordingavailable_subject'] = '{$a->count} new recording(s) available: {$a->name}';
$string['recordingavailable_subject_one'] = 'New recording available in {$a->name}';
$string['recordingavailable_subject_many'] = '{$a->count} new recordings available in {$a->name}';
$string['recordingavailable_body_one'] = 'Hi {$a->user},' . "\n\n" . 'A new recording is now available in "{$a->name}".' . "\n\n" . 'Watch it here: {$a->url}';
$string['recordingavailable_body_many'] = 'Hi {$a->user},' . "\n\n" . '{$a->count} new recordings are now available in "{$a->name}".' . "\n\n" . 'Watch them here: {$a->url}';
$string['recordingnotificationsubscription'] = 'Recording notification subscription';
$string['subscriberecordings'] = 'Get alerts';
$string['unsubscriberecordings'] = 'Stop alerts';
$string['ai_status_chip_processing'] = 'Analysis in progress';
$string['ai_status_chip_pending'] = 'Analysis queued';
$string['ai_status_chip_failed_student'] = 'Analysis unavailable';
$string['ai_status_chip_failed_teacher'] = 'Analysis error';
$string['ai_badge_label'] = 'AI analysis';
$string['recording_watch_cta'] = 'Open class';
$string['recording_new'] = 'New';
$string['recording_view_summary'] = 'View summary';
$string['recording_play_aria'] = 'Open recorded class';
$string['recordings_search_label'] = 'Search classes';
$string['recordings_search_placeholder'] = 'Search recorded classes…';
$string['recordings_search_placeholder_student'] = 'Search recorded classes…';
$string['recordings_search_button'] = 'Search';
$string['recordings_filter_clear'] = 'Clear filters';
$string['recordings_filter_all_topics'] = 'All topics';
$string['recordings_no_filter_results'] = 'No classes match the current filters.';
$string['recordings_topics_overflow_aria'] = '{$a} more topics';
$string['search_match_notes'] = 'Match in notes';
$string['search_match_transcript'] = 'Match in transcript';
$string['search_match_summary'] = 'Match in summary';
$string['search_match_topics'] = 'Match in topics';
$string['recordings_trash_count'] = 'Trash ({$a})';
$string['recordings_trash_created_at'] = 'Recorded';
$string['recordings_trash_deleted_at'] = 'Deleted';
$string['recording_restore'] = 'Restore';
$string['recording_purge'] = 'Delete permanently';
$string['recording_purge_confirm'] = 'Delete this recording permanently? Its AI analysis and attached materials will also be removed.';
$string['recording_trash'] = 'Delete';
$string['recording_trash_aria'] = 'Move recording to trash';
$string['recording_trash_confirm'] = 'This recording will be moved to the trash. You can restore it later.';
$string['recording_rename'] = 'Rename recording';
$string['recordings_view_label'] = 'View';
$string['recordings_view_cards'] = 'Cards';
$string['recordings_view_list'] = 'List';
$string['recordings_view_cards_aria'] = 'View recorded classes as cards';
$string['recordings_view_list_aria'] = 'View recorded classes as a list';
$string['materials_more'] = '+{$a} more';
$string['materials_more_aria'] = 'View {$a} more materials';
$string['question_discard_confirm'] = 'Discard this draft question?';
$string['question_bulk_discard_confirm'] = 'Discard the selected draft questions?';
$string['question_unpublish_confirm'] = 'Unpublish this question? Students will no longer see it.';
$string['messageprovider:stalerecurrence'] = 'Abandoned live-class recurrence alert';
$string['stalerecurrence_task'] = 'Check for abandoned Google Meet recurrences';
$string['stalerecurrence_heading'] = 'Abandoned recurrence alerts';
$string['stalerecurrence_heading_desc'] = 'Warn site admins when a Google Meet activity keeps scheduling future sessions but stopped recording — a sign its live classes ended and the recurrence should be closed.';
$string['stalerecurrence_enabled'] = 'Enable abandoned-recurrence alerts';
$string['stalerecurrence_enabled_desc'] = 'Run a weekly check and notify site admins about abandoned recurrences.';
$string['stalerecurrence_weeks'] = 'Weeks without recording';
$string['stalerecurrence_weeks_desc'] = 'How many weeks with no new recording (while future sessions are still scheduled) before an activity is flagged as abandoned.';
$string['stalerecurrence_renotifydays'] = 'Re-notify after (days)';
$string['stalerecurrence_renotifydays_desc'] = 'If an activity stays abandoned, remind admins again after this many days.';
$string['stalerecurrence_subject'] = 'Google Meet recurrence looks abandoned: {$a->activity}';
$string['stalerecurrence_body'] = 'The activity "{$a->activity}" in course "{$a->course}" still has {$a->futurecount} future session(s) scheduled, but its last recording was on {$a->lastrecording}. If its live classes have ended, close the recurrence by setting "Repeat until" to a past date here: {$a->editurl}';
$string['stalerecurrence_body_html'] = 'The activity "<strong>{$a->activity}</strong>" in course "<strong>{$a->course}</strong>" still has <strong>{$a->futurecount}</strong> future session(s) scheduled, but its last recording was on <strong>{$a->lastrecording}</strong>.<br>If its live classes have ended, close the recurrence by setting <em>Repeat until</em> to a past date: <a href="{$a->editurl}">edit the activity</a>.';
$string['stalerecurrence_editlink'] = 'Edit the activity';
$string['privacy:metadata:preference:lastjump'] = 'The last chapter or timestamp the user jumped to in each recording (one preference per recording), used to offer "Continue at". It is not the real playback position.';
$string['hub_lesson_nav_aria'] = 'Lesson navigation';
$string['hub_previous_lesson'] = 'Previous class';
$string['hub_next_lesson'] = 'Next class';
$string['hub_duration_label'] = 'Duration';
$string['hub_meta_chapters'] = '{$a} chapters';
$string['hub_ai_generated_note'] = 'Generated with AI from the class recording. Check it against your course materials.';
$string['hub_read_more'] = 'Read more';
$string['hub_read_less'] = 'Show less';
$string['hub_keypoints_reviewed'] = '{$a->done} of {$a->total} reviewed';
$string['hub_keypoints_hint'] = 'Tick each point once you master it. Your ticks are saved in your account.';
$string['hub_keypoint_check_aria'] = 'Mark key point {$a} as reviewed';
$string['hub_topics_hint'] = 'Tap a topic to see every class where it comes up.';
$string['hub_topic_link_aria'] = 'See the classes about {$a}';
$string['hub_tabs_aria'] = 'Lesson content';
$string['hub_tab_drafts'] = '{$a} draft';
$string['practice_live_score'] = 'Correct: {$a}';
$string['practice_score'] = '{$a->correct} of {$a->total} correct';
$string['practice_result_great'] = 'Excellent: you master this class. Review it again in a few days to lock it in.';
$string['practice_result_good'] = 'Good work. Review the questions you missed and try again.';
$string['practice_result_low'] = 'Go back to the summary and key points of this class, then retry the questions you missed.';
$string['practice_review_wrong'] = 'Review missed questions ({$a})';
$string['practice_retry_all'] = 'Repeat all';
$string['practice_back_to_summary'] = 'Back to the summary';
$string['practice_your_answer'] = 'Your answer';
$string['practice_right_option'] = 'Correct answer';
$string['practice_round_review'] = 'Reviewing missed questions';
$string['progress_summary'] = '{$a->watched} of {$a->total} classes viewed';
$string['recordings_filter_all'] = 'All';
$string['recordings_filter_pending'] = 'Not viewed ({$a})';
$string['recordings_pending_filter_aria'] = 'Filter by viewing status';
$string['recordings_pending_none'] = 'You have viewed every class. Well done!';
$string['recordings_pagination_aria'] = 'Lessons pagination';
$string['hero_progress_title'] = 'Your progress';
$string['hero_recorded_count'] = '{$a} recorded classes';
$string['hub_study_aside_aria'] = 'Study this class';
$string['hub_cta_practice_title'] = 'Test yourself';
$string['hub_cta_practice_text'] = '{$a} exam-style questions about this class.';
$string['hub_cta_practice_button'] = 'Start practice';
$string['hub_cta_materials_button'] = 'See the class materials';
$string['hub_print_summary'] = 'Print summary';

// track: keypoints
$string['privacy:metadata:preference:keypoints'] = 'The review checklist state of the key points in each recording (one preference per recording): which key points the user marked as reviewed.';

// track: hub
$string['hub_chapters_heading'] = 'Chapters';
$string['hub_chapters_hint_seek'] = 'Select one to jump to that time.';
$string['hub_player_fallback_text'] = 'Video not loading?';
$string['hub_player_fallback_link'] = 'Open in Google Drive';
$string['hub_player_help_why'] = 'Why does this happen?';
$string['hub_opens_new_tab'] = 'opens in a new tab';
$string['hub_tab_notes_meet'] = 'Meet notes';
$string['hub_notes_origin'] = 'Notes that Google Meet took automatically during this class. They only exist for classes where “Take notes” was turned on, which is why this tab is not shown for every class.';
$string['hub_resume_chapter'] = 'Continue with chapter “{$a->title}” ({$a->time})';
$string['hub_resume_time'] = 'Continue at {$a}';
$string['hub_resume_note'] = 'The last point you opened from here.';

// track: ai
$string['ai_replace_confirm_title'] = 'Replace the current analysis?';
$string['ai_replace_confirm_button'] = 'Replace';
$string['ai_analyze_replace_confirm'] = 'This will replace the current summary, key points and topics with the ones Gemini generates from the transcript, and they will be saved straight away. Chapters are not changed.';
$string['ai_regenerate_replace_confirm'] = 'This will replace the current summary, key points, topics and chapters with a new analysis of the recording.';
$string['ai_replace_manual_warning'] = 'This analysis was edited by hand: those changes will be lost.';
$string['question_bulk_actions'] = 'Actions for the selected questions';
$string['question_select_all'] = 'Select all';
$string['question_deselect_all'] = 'Deselect all';
$string['question_bulk_publish_count'] = 'Publish selected ({$a})';
$string['question_publish_recording'] = 'Publish all for this class';
$string['question_publish_recording_count'] = 'Publish all for this class ({$a})';
$string['question_publish_recording_confirm'] = 'The {$a} draft questions of this class will be published and students will see them in the practice.';
$string['question_publishing'] = 'Publishing…';
$string['question_published_count'] = '{$a} questions published.';
$string['question_publish_batch_failed'] = 'No question was published: a batch is published as a whole or not at all. Fix the question below and try again.';
$string['question_publish_error'] = 'The questions could not be published.';
$string['question_publish_activity'] = 'Publish all draft questions in the activity';
$string['question_publish_activity_count'] = 'Publish all drafts in the activity ({$a})';
$string['question_publish_activity_confirm'] = '{$a} draft questions from every class of this activity will be published and students will see them in the practice. Each class is published as a whole or not at all: if one of its questions fails the automatic check, that class stays in draft.';
$string['question_publish_activity_partial'] = '{$a} questions published. These classes stayed in draft:';
$string['question_publish_activity_none'] = 'There are no draft questions in this activity.';
$string['question_publish_recording_failed'] = '{$a} questions not published in';
$string['question_reload'] = 'Refresh the page';
$string['question_answer_correct'] = 'Correct';
$string['ai_queued_since'] = 'Queued since {$a}';

// track: list
$string['progress_count_started'] = '{$a} started';
$string['progress_count_started_one'] = '{$a} started';
$string['progress_count_watched'] = '{$a} viewed';
$string['progress_count_watched_one'] = '{$a} viewed';
$string['progress_summary_detail'] = '{$a->watched} · {$a->started} of {$a->total} classes';
$string['progress_summary_watchedonly'] = '{$a->watched} of {$a->total} classes';
$string['list_action_aipanel'] = 'View or generate AI analysis';
$string['list_action_editai'] = 'Edit AI analysis';
$string['list_action_rename'] = 'Rename';
$string['list_action_trash'] = 'Move to trash';
$string['list_actions'] = 'Actions';
$string['list_actions_aria'] = 'Actions for "{$a}"';
$string['list_teacherstats_completed'] = 'Fully viewed: {$a}';
$string['list_teacherstats_none'] = 'No student has opened it yet';
$string['list_teacherstats_opened'] = '{$a} students have opened it';
$string['list_teacherstats_opened_one'] = '{$a} student has opened it';
$string['recordings_filters'] = 'Filters';
$string['recordings_filters_active'] = 'Active filters: {$a}';
$string['recordings_no_query_results'] = 'No classes match "{$a}".';
$string['recordings_query_results'] = 'Classes containing "{$a->query}": {$a->total} (in the title, summary, topics, notes or transcript)';
$string['recordings_query_results_student'] = 'Classes containing "{$a->query}": {$a->total} (in the title, summary or topics)';

// track: analytics.
$string['googlemeet:viewreports'] = 'View the viewing and practice report';
$string['privacy:metadata:googlemeet_practice_attempts'] = 'Answers given by each user in the practice questions.';
$string['privacy:metadata:googlemeet_practice_attempts:recordingid'] = 'The recording the question belongs to.';
$string['privacy:metadata:googlemeet_practice_attempts:questionid'] = 'The question answered.';
$string['privacy:metadata:googlemeet_practice_attempts:userid'] = 'The user who answered.';
$string['privacy:metadata:googlemeet_practice_attempts:correct'] = 'Whether the answer was correct.';
$string['privacy:metadata:googlemeet_practice_attempts:timecreated'] = 'When the answer was given.';
$string['privacy:practiceattempts'] = 'Practice answers';
$string['practice_page_title'] = 'Practice';
$string['practice_back_activity'] = 'Back to the classes';
$string['practice_back_landing'] = 'Back to practice';
$string['practice_failed_button'] = 'Review my wrong answers ({$a})';
$string['practice_failed_title'] = 'Review my wrong answers';
$string['practice_failed_text'] = 'You have {$a} questions whose last answer was wrong, across all classes.';
$string['practice_failed_start'] = 'Start review';
$string['practice_failed_none'] = 'Nothing to review: you have no questions whose last answer was wrong.';
$string['practice_topic_title'] = 'Practise by topic';
$string['practice_topic_text'] = 'Questions from every class that covers the topic.';
$string['practice_topic_none'] = 'There are no topics with published questions yet.';
$string['practice_topic_meta'] = 'Classes: {$a->recordings} · Questions: {$a->questions}';
$string['practice_topic_button'] = 'Practise by topic';
$string['practice_topic_session_title'] = 'Topic: {$a}';
$string['practice_session_from'] = 'From the class: {$a}';
$string['practice_session_empty'] = 'There are no questions for this practice right now.';
$string['practice_session_result_great'] = 'Excellent. Come back in a few days to consolidate it.';
$string['practice_session_result_low'] = 'Go back to the classes these questions come from, then try again.';
$string['report_title'] = 'Viewing report';
$string['report_download'] = 'Download the report';
$string['report_filter_group'] = 'Group';
$string['report_filter_inactive'] = 'Only students with no activity in {$a} days';
$string['report_filter_apply'] = 'Filter';
$string['report_stat_students'] = 'students';
$string['report_stat_recordings'] = 'classes';
$string['report_stat_avg'] = 'classes completed (average)';
$string['report_stat_inactive'] = 'no activity in {$a} days';
$string['report_no_recordings'] = 'There are no recordings yet.';
$string['report_no_students'] = 'No students match the filters.';
$string['report_col_completed'] = 'Completed';
$string['report_col_lastaccess'] = 'Last activity';
$string['report_badge_inactive'] = 'Inactive';
$string['report_rec_completed'] = '{$a->n} of {$a->total} completed';
$string['report_cell_title'] = '{$a->pct}% · last activity: {$a->date}';
$string['report_failed_title'] = 'Most failed questions';
$string['report_failed_none'] = 'No wrong answers recorded yet.';
$string['report_failed_detail'] = '{$a->wrong} wrong of {$a->attempts} answers · {$a->users} students';
$string['report_question_deleted'] = '(deleted question)';

// Hub teacher questions panel: practice stats per question.
$string['question_practice_stats'] = 'Practice: {$a->pct}% correct ({$a->attempts} answers from {$a->users} students)';

// track: w2-data
$string['recordings_trash_purgeon'] = 'Will be deleted on {$a}';
$string['recordings_trash_purgesoon'] = 'Will be deleted shortly';
$string['trash_purge_dateformat'] = '%d/%m';
$string['trashretentiondays'] = 'Trash retention (days)';
$string['trashretentiondays_desc'] = 'Recordings that a teacher moved to the trash by hand and that stay there longer than this number of days are deleted permanently, together with their AI analysis, viewing progress, practice attempts, materials and practice questions (questions used elsewhere, e.g. in a quiz, are hidden instead). Recordings the Drive sync moved to the trash because they were missing from Google Drive are never deleted automatically. 0 = never delete automatically.';
$string['task_purge_trash'] = 'Purge expired recordings from the trash';
$string['reset_userdata'] = 'Delete viewing progress, practice attempts and subscriptions';
$string['reset_userdata_help'] = 'Deletes the students\' viewing progress, practice answers, "Continue at" and key point checklist state, new recording subscriptions and the attendance read from Google Meet of every Google Meet activity in the course. Recordings, AI summaries and practice questions are kept.';
$string['index_nextsession'] = 'Next session';
$string['index_nextsession_none'] = 'No sessions scheduled';
$string['index_nextsession_live'] = 'Live now';
$string['index_recordings'] = 'Recordings';
$string['index_myprogress'] = 'My progress';
$string['index_myprogress_value'] = '{$a->watched} of {$a->total} watched ({$a->pct}%)';

// track: w2-notify
$string['addtocalendar'] = 'Add to my calendar:';
$string['addtocalendar_google'] = 'Google Calendar (next class)';
$string['addtocalendar_ics'] = 'Download .ics (all upcoming classes)';
$string['autosync_authalert_action_api'] = 'Enable the Google Drive/Calendar API in the Google Cloud Console';
$string['autosync_authalert_action_token'] = 'Re-link the Google account from a Google Meet activity';
$string['autosync_authalert_body'] = 'Google Meet auto-sync is blocked.

Reason: {$a->reason}
Affected account: {$a->account}
Action required: {$a->action}';
$string['autosync_authalert_subject'] = '[googlemeet] Auto-sync blocked: {$a->reason}';
$string['autosyncfailed_body'] = 'Automatic sync could not find a recording in Google Drive for the session of {$a->date} in "{$a->name}" ({$a->course}) after {$a->attempts} attempts, and has stopped trying.

Check that the session was recorded and that the recording is in the organiser\'s Google Drive, then sync the recordings manually from the activity:
{$a->url}';
$string['autosyncfailed_subject'] = 'No recording found for "{$a->name}" ({$a->date})';
$string['calendar_ics_activity'] = 'Activity page: {$a}';
$string['calendar_ics_join'] = 'Join the class: {$a}';
$string['calendar_ics_name'] = '{$a->name} ({$a->course})';
$string['messageprovider:autosyncfailed'] = 'Google Meet: no recording found after automatic sync';
$string['notifyhoursbefore'] = 'Early reminder';
$string['notifyhoursbefore_desc'] = 'Default for new activities: send a second reminder this many hours before each session, in addition to the "Minutes before" one. "Off" disables it.';
$string['notifyhoursbefore_help'] = 'Sends a second reminder this many hours before each session (for example the day before), in addition to the reminder sent "Minutes before". Each reminder is sent once per student and session. Requires "Send notification to the student".';
$string['notifyhoursbefore_off'] = 'Off';
$string['privacy:metadata:googlemeet_notify_done:kind'] = 'Which reminder was sent (minutes before or hours before the session)';
$string['recordingnotice_button_many'] = 'Watch the recordings';
$string['recordingnotice_button_one'] = 'Watch the recording';
$string['recordingnotice_chapters'] = 'Chapters';
$string['recordingnotice_closing'] = 'Time to review! Going over the classes is one of the best ways to consolidate what you learned.';
$string['recordingnotice_greeting'] = 'Hi {$a},';
$string['recordingnotice_greeting_noname'] = 'Hi,';
$string['recordingnotice_intro_many'] = '{$a->count} new recordings are now available in "{$a->name}".';
$string['recordingnotice_intro_one'] = 'A new recording is now available in "{$a}".';
$string['recordingnotice_title_many'] = '{$a} new recordings available';
$string['recordingnotice_title_one'] = 'New recording available';
$string['reminder_subject_hours'] = 'Upcoming live class: {$a->name} - {$a->date} {$a->start}-{$a->end} ({$a->timezone})';
$string['reminder_subject_minutes'] = 'Starting soon: {$a->name} - {$a->date} {$a->start}-{$a->end} ({$a->timezone})';

// track: w2-aireview
// IA-04: teacher review of AI content before students see it.
$string['requireaireview'] = 'Review AI summaries before students see them';
$string['requireaireview_desc'] = 'When enabled, a new or regenerated AI analysis (summary, key points, topics and chapters) stays hidden from students until a teacher publishes it from the lesson page. Editing the analysis by hand also publishes it. Analyses that existed before this setting was introduced stay visible.';
$string['aireview_pending_title'] = 'Pending review — students cannot see it yet';
$string['aireview_pending_hint'] = 'Check the summary, key points, topics and chapters (for example, that no student personal data appears) and publish them. Saving a manual edit also publishes them.';
$string['aireview_publish'] = 'Publish summary';
$string['aireview_publish_failed'] = 'The summary could not be published. Reload the page and try again.';
$string['aireview_publish_all'] = 'Publish all reviewable summaries';
$string['aireview_publish_all_button'] = 'Publish all';
$string['aireview_publish_all_confirm'] = '{$a} AI summaries will become visible to students. Have you reviewed them?';
$string['aireview_bulk_message'] = '{$a} AI summaries are waiting for your review: students cannot see them yet.';
$string['aireview_bulk_message_one'] = '1 AI summary is waiting for your review: students cannot see it yet.';
$string['aireview_bulk_hint'] = 'Open each lesson to review it, or publish them all at once if you have already checked them.';
$string['aireview_chip'] = 'Pending review';
$string['privacy:metadata:googlemeet_ai_analysis:reviewedby'] = 'The teacher who published the AI content to students.';
$string['privacy:metadata:googlemeet_ai_analysis:timereviewed'] = 'When the AI content was published to students.';
$string['privacy:aireviews'] = 'Published AI summaries';
// IA-03: Gemini content safety.
$string['aisafetythreshold'] = 'Gemini safety threshold';
$string['aisafetythreshold_desc'] = 'Which content Gemini refuses to process. Class transcripts about law, health or security often contain words that stricter levels block by mistake.';
$string['aisafetythreshold_high'] = 'Block only high-probability harmful content (recommended)';
$string['aisafetythreshold_medium'] = 'Block medium and high probability';
$string['aisafetythreshold_low'] = 'Block low, medium and high probability (strictest)';
$string['aisafetythreshold_none'] = 'Do not block (subject to Google policy)';
$string['ai_error_safety'] = 'Gemini blocked this analysis with its content-safety filters (it considered the content sensitive). Check the transcript, or lower the safety threshold in the plugin settings, and regenerate it.';
// F-8: stuck analyses.
$string['aistuckminutes'] = 'Stuck analysis after (minutes)';
$string['aistuckminutes_desc'] = 'An AI analysis still "in progress" after this many minutes is shown to teachers as stuck (with a retry button), and the scheduled task marks it as failed. Minimum 45.';
$string['ai_status_stuck'] = 'The analysis seems stuck: it has been "in progress" for more than {$a} minutes. You can retry it.';
$string['ai_status_stuck_panel'] = 'The analysis seems stuck (it has been in progress for too long). Use "Regenerate" to retry it.';
$string['ai_status_chip_stuck'] = 'Analysis stuck';
$string['ai_stuck_retry'] = 'Retry analysis';
$string['ai_error_stuck'] = 'The analysis was stuck "in progress" for more than {$a} minutes and was stopped. It will be retried automatically; you can also regenerate it.';

// track: w2-calsync
$string['adminstatus'] = 'Google Meet sync status';
$string['adminstatus_autosync'] = 'Autosync with failures or given up (last {$a} days)';
$string['adminstatus_autosynchours'] = 'Autosync (hours after the session)';
$string['adminstatus_calendar'] = 'Google Calendar updates that failed (last {$a} days)';
$string['adminstatus_col_activity'] = 'Activity';
$string['adminstatus_col_creator'] = 'Room organizer';
$string['adminstatus_col_lastsync'] = 'Last sync';
$string['adminstatus_deleted'] = 'Deleted activity';
$string['adminstatus_exhausted'] = 'Sessions given up';
$string['adminstatus_failedruns'] = 'Failed runs';
$string['adminstatus_intro'] = 'Background Google work of all Google Meet activities: automatic recording sync, AI analyses and Google Calendar updates. Failures are kept for {$a} days.';
$string['adminstatus_kind_caldelete'] = 'Delete event';
$string['adminstatus_kind_calupdate'] = 'Update event';
$string['adminstatus_lastauto'] = 'Last autosync';
$string['adminstatus_lastfailure'] = 'Last failure';
$string['adminstatus_lastmanual'] = 'Last manual sync';
$string['adminstatus_lastsyncs'] = 'Last sync per activity (oldest first)';
$string['adminstatus_link'] = 'Open the sync status page (autosync failures, stuck AI analyses, last sync per activity)';
$string['adminstatus_none'] = 'Nothing to report.';
$string['adminstatus_operation'] = 'Operation';
$string['adminstatus_recording'] = 'Recording';
$string['adminstatus_retries'] = 'Retries';
$string['adminstatus_retrying'] = 'Sessions waiting for a retry';
$string['adminstatus_since'] = 'Since';
$string['adminstatus_status_error'] = 'Error';
$string['adminstatus_status_exhausted'] = 'Given up';
$string['adminstatus_status_queued'] = 'Queued';
$string['adminstatus_status_retry'] = 'Nothing yet, will retry';
$string['adminstatus_status_running'] = 'Running';
$string['adminstatus_status_success'] = 'OK';
$string['adminstatus_stuckai'] = 'AI analyses that look stuck';
$string['adminstatus_truncated'] = 'Only the first {$a} activities are listed.';
$string['calsync_failed_body_delete'] = 'The activity "{$a->name}" was deleted in Moodle, but its Google Calendar event could not be deleted: {$a->reason}

Delete the event by hand in Google Calendar if it is no longer needed.';
$string['calsync_failed_body_update'] = 'The changes to "{$a->name}" were saved in Moodle, but its Google Calendar event could not be updated: {$a->reason}

Check the event in Google Calendar (name, date, times and repetition) or save the activity again once the problem is solved.';
$string['calsync_failed_subject_delete'] = 'Google Calendar event of "{$a->name}" not deleted';
$string['calsync_failed_subject_update'] = 'Google Calendar event of "{$a->name}" not updated';
$string['calsync_reason_nocreator'] = 'no active Moodle user has the email of the Google account that created the room ({$a}).';
$string['calsync_reason_notlinked'] = 'the account that created the room ({$a}) is not linked to Google in Moodle, or its access has expired.';
$string['calsync_reason_shared'] = 'another activity (a copy) uses the same Google event; it was left unchanged.';
$string['sync_reload'] = 'Reload to see the changes';
$string['sync_status_notlinked'] = 'Your Google account is not linked (or its access has expired). Link it again and retry.';
$string['sync_status_nouser'] = 'The user who requested the sync no longer exists.';
$string['sync_status_queued'] = 'Sync queued. It will start in the background in a moment; you can keep working.';
$string['sync_status_requesting'] = 'Requesting the sync…';
$string['sync_status_running'] = 'Syncing with Google Drive…';
$string['sync_status_stale'] = 'The previous sync did not finish (the background task did not run). You can request it again.';
$string['task_calendar_delete_event'] = 'Delete the Google Calendar event of a deleted Google Meet activity';
$string['task_calendar_update_event'] = 'Update the Google Calendar event of an edited Google Meet activity';
$string['task_sync_recordings'] = 'Sync Google Meet recordings requested by a teacher';

// track: w2-completion
// ANA-01: custom completion rules.
$string['completionrecordings'] = 'Watch at least this number of classes';
$string['completionrecordings_help'] = 'The activity is completed when the student has watched at least this number of recorded classes. Only visible classes that are not in the trash count.

Progress is approximate while classes are played with the Google Drive player: a class counts as watched after enough time with the class page open, or when the student marks it as watched.';
$string['completionwatchpercent'] = 'Watch at least this percentage of the visible classes';
$string['completionwatchpercent_help'] = 'The activity is completed when the student has watched at least this percentage of the recorded classes that are visible to students. When new classes are added the percentage is recalculated the next time the student makes progress.

Progress is approximate while classes are played with the Google Drive player: a class counts as watched after enough time with the class page open, or when the student marks it as watched.';
$string['completionpractice'] = 'Answer at least this number of practice questions';
$string['completionpractice_help'] = 'The activity is completed when the student has answered at least this number of different practice questions of the classes, whether the answers are right or wrong.';
$string['completiondetail:recordings'] = 'Watch {$a} classes';
$string['completiondetail:watchpercent'] = 'Watch {$a}% of the classes';
$string['completiondetail:practice'] = 'Answer {$a} practice questions';
$string['completionrule_range'] = 'Enter a whole number between 1 and {$a}.';
// ANA-02: room entry event.
$string['eventroomentered'] = 'Live room entered';
$string['roomunavailable'] = 'The live class room is not available. Ask your teacher to check the room link.';
// ANA-03: real attendance from the Google Meet REST API.
$string['attendance_heading'] = 'Real attendance (Google Meet)';
$string['attendance_heading_desc'] = 'Reads who joined each live session from the Google Meet REST API after the session ends. The API only returns the meetings organised by the Google account linked in the activity, and gives display names and Google ids, not e-mail addresses: participants are matched to students by name and the teacher can link the rest by hand. The OAuth app must be allowed to use the scope meetings.space.readonly (a sensitive scope that Google may require to verify).';
$string['attendanceenabled'] = 'Enable real attendance';
$string['attendanceenabled_desc'] = 'Off by default. When enabled, Google is also asked for read access to Meet conference data, so the teachers who organise the meetings must unlink and link their Google account again. Each activity must also opt in.';
$string['attendance_header'] = 'Attendance';
$string['attendance_activity'] = 'Read real attendance from Google Meet';
$string['attendance_activity_help'] = 'After each session, the list of participants is read from Google Meet (who joined, when, and for how long) and matched to the enrolled students. Participants who join with another Google account or without one are listed apart so you can link them.';
$string['attendance_activity_relink'] = 'The Google account that organises the meetings must be linked again after this option is enabled for the site, to grant read access to Meet attendance.';
$string['attendance_title'] = 'Attendance';
$string['attendance_intro'] = 'Who joined each live session, read from Google Meet after the session ends. Durations add up all the times each person was in the room.';
$string['attendance_site_disabled'] = 'Real attendance is disabled for this site.';
$string['attendance_activity_disabled'] = 'Attendance is not enabled for this activity. <a href="{$a}">Enable it in the activity settings</a>.';
$string['attendance_relink_notice'] = 'To read real attendance, link your Google account again so that Google grants access to Meet attendance data: <a href="{$a}">unlink the Google account</a> and then log in again.';
$string['attendance_relink_done'] = 'The Google account has been unlinked. Log in again to grant access to Meet attendance.';
$string['attendance_login_needed'] = 'Log in with the Google account that organises the meetings to read their attendance.';
$string['attendance_no_sessions'] = 'There are no past sessions yet.';
$string['attendance_sessions'] = 'Sessions';
$string['attendance_session_heading'] = 'Session of {$a}';
$string['attendance_counts'] = '{$a->matched} matched of {$a->total}';
$string['attendance_refetch'] = 'Read attendance again';
$string['attendance_refetch_queued'] = 'Attendance will be read again in the next few minutes.';
$string['attendance_download'] = 'Download attendance';
$string['attendance_link'] = 'Link';
$string['attendance_link_choose'] = 'Choose a student…';
$string['attendance_link_label'] = 'Student for participant {$a}';
$string['attendance_linked'] = 'Participant linked. The same Google account will be matched automatically in later sessions.';
$string['attendance_link_duplicate'] = 'That student already appears in this session.';
$string['attendance_col_session'] = 'Session';
$string['attendance_col_status'] = 'Status';
$string['attendance_col_participants'] = 'Participants';
$string['attendance_col_student'] = 'Student';
$string['attendance_col_meetname'] = 'Name in Meet';
$string['attendance_col_joined'] = 'Joined';
$string['attendance_col_left'] = 'Left';
$string['attendance_col_minutes'] = 'Minutes';
$string['attendance_col_sessions'] = 'Joins';
$string['attendance_kind_present'] = 'Attended';
$string['attendance_kind_unmatched'] = 'Not matched';
$string['attendance_kind_absent'] = 'Did not attend';
$string['attendance_matchedby_email'] = 'by e-mail';
$string['attendance_matchedby_googleuser'] = 'by Google account';
$string['attendance_matchedby_name'] = 'by name';
$string['attendance_matchedby_manual'] = 'linked by hand';
$string['attendance_status_none'] = 'Not read';
$string['attendance_status_pending'] = 'Waiting to be read';
$string['attendance_status_done'] = 'Read';
$string['attendance_status_nodata'] = 'Google returned no meeting for this session';
$string['attendance_status_scope'] = 'The organiser must link Google again';
$string['attendance_status_error'] = 'Error reading attendance';
$string['fetch_attendance_task'] = 'Read real attendance from Google Meet';
$string['privacy:attendance'] = 'Attendance';
$string['privacy:metadata:googlemeet_attendance'] = 'Participants of each live session, read from Google Meet.';
$string['privacy:metadata:googlemeet_attendance:userid'] = 'The matched user.';
$string['privacy:metadata:googlemeet_attendance:email'] = 'The participant e-mail, when Google provides it.';
$string['privacy:metadata:googlemeet_attendance:displayname'] = 'The name shown in Google Meet.';
$string['privacy:metadata:googlemeet_attendance:googleuserid'] = 'The Google id of the signed-in participant.';
$string['privacy:metadata:googlemeet_attendance:timejoined'] = 'When the participant first joined.';
$string['privacy:metadata:googlemeet_attendance:timeleft'] = 'When the participant last left.';
$string['privacy:metadata:googlemeet_attendance:durationseconds'] = 'Total time in the session.';
$string['privacy:metadata:googlemeet_meetapi'] = 'Attendance is read from the Google Meet REST API with the organiser account: the meeting code and the session time window are sent to Google, and the participants\' names and Google ids are received from it.';
$string['privacy:metadata:googlemeet_meetapi:displayname'] = 'Participant names and Google ids returned by Google Meet.';
$string['privacy:metadata:preference:meetscope'] = 'When the user linked Google with access to Meet attendance.';
// UX-05: Moodle App.
$string['mobile_prev'] = 'Previous';
$string['mobile_next'] = 'Next';
$string['mobile_page_of'] = 'Page {$a->page} of {$a->pages}';
$string['mobile_open_drive'] = 'Watch in Google Drive';
$string['mobile_mark_watched'] = 'Mark as watched';
$string['mobile_keypoints'] = 'Key points';
$string['mobile_chapters'] = 'Chapters';
$string['mobile_materials'] = 'Materials';

// Integration 2.30.0 (wave 2 review fixes).
$string['aireview_publish_changed'] = 'This summary changed after you opened the page (a new AI run finished). The page will reload so you can review the new text before publishing it.';
$string['notifyhoursbefore_tooclose'] = 'The early reminder must be sent before the "Minutes before" reminder. Choose more hours, or turn it off.';
$string['attendance_unlink'] = 'Unlink';
$string['attendance_unlink_title'] = 'Undo the match of "{$a}" with this student';
$string['attendance_unlinked'] = 'The participant is no longer matched to a student and will stay unmatched on later reads.';
$string['attendance_matchedby_unlinked'] = 'unlinked by a teacher';
$string['attendance_relink_organiser'] = 'Attendance cannot be read until the organiser of the room ({$a}) links their Google account again from this activity.';
