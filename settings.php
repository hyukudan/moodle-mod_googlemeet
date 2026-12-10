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
 * Plugin administration pages are defined here.
 *
 * @package     mod_googlemeet
 * @category    admin
 * @copyright   2020 Rone Santos <ronefel@hotmail.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $DB;

// Track w2-calsync (OPS-04): admin page with autosync failures, stuck AI analyses and last syncs.
if ($hassiteconfig) {
    $ADMIN->add('modsettings', new admin_externalpage(
        'mod_googlemeet_status',
        get_string('adminstatus', 'googlemeet'),
        new moodle_url('/mod/googlemeet/admin_status.php'),
        'moodle/site:config'
    ));
}

if ($ADMIN->fulltree) {
    // Track w2-calsync (OPS-04): link to the status page from the plugin settings.
    $settings->add(new admin_setting_heading(
        'googlemeet/adminstatus_heading',
        '',
        html_writer::link(new moodle_url('/mod/googlemeet/admin_status.php'), get_string('adminstatus_link', 'googlemeet'))
    ));


    $options = [''];
    $issuers = \core\oauth2\api::get_all_issuers();

    foreach ($issuers as $issuer) {
        $options[$issuer->get('id')] = s($issuer->get('name'));
    }

    $settings->add(new admin_setting_configselect(
        'googlemeet/issuerid',
        get_string('issuerid', 'googlemeet'),
        get_string('issuerid_desc', 'googlemeet'),
        0,
        $options
    ));

    // NIEAD/UFAC: central (system) Google account.
    $settings->add(new admin_setting_heading('googlemeet/systemheading',
        get_string('systemheading', 'googlemeet'),
        get_string('systemheading_desc', 'googlemeet',
            (new moodle_url('/admin/tool/oauth2/issuers.php'))->out(false))));

    $settings->add(new admin_setting_configselect('googlemeet/mode',
        get_string('mode', 'googlemeet'), get_string('mode_desc', 'googlemeet'), 'teacher', [
            'teacher' => get_string('mode_teacher', 'googlemeet'),
            'system' => get_string('mode_system', 'googlemeet'),
        ]));

    $settings->add(new admin_setting_configselect('googlemeet/accesstype',
        get_string('accesstype', 'googlemeet'), get_string('accesstype_desc', 'googlemeet'), 'TRUSTED', [
            'OPEN' => get_string('accesstype_open', 'googlemeet'),
            'TRUSTED' => get_string('accesstype_trusted', 'googlemeet'),
            'RESTRICTED' => get_string('accesstype_restricted', 'googlemeet'),
        ]));

    $settings->add(new admin_setting_configcheckbox('googlemeet/defaultautorecord',
        get_string('defaultautorecord', 'googlemeet'), get_string('defaultautorecord_desc', 'googlemeet'), 1));

    $settings->add(new admin_setting_configcheckbox('googlemeet/defaultsyncparticipants',
        get_string('defaultsyncparticipants', 'googlemeet'), get_string('defaultsyncparticipants_desc', 'googlemeet'), 1));

    $settings->add(new admin_setting_configcheckbox('googlemeet/sendinvites',
        get_string('sendinvites', 'googlemeet'), get_string('sendinvites_desc', 'googlemeet'), 1));

    if (!during_initial_install()) {
        $rolemenu = [];
        foreach (role_fix_names(get_all_roles(), context_system::instance(), ROLENAME_ORIGINAL) as $role) {
            $rolemenu[$role->id] = $role->localname;
        }
        $defaultids = function(array $archetypes): array {
            $ids = [];
            foreach ($archetypes as $archetype) {
                foreach (get_archetype_roles($archetype) as $role) {
                    $ids[$role->id] = 1;
                }
            }
            return $ids;
        };
        $settings->add(new admin_setting_configmultiselect('googlemeet/cohostroles',
            get_string('cohostroles', 'googlemeet'), get_string('cohostroles_desc', 'googlemeet'),
            $defaultids(['editingteacher', 'teacher']), $rolemenu));
        $settings->add(new admin_setting_configmultiselect('googlemeet/attendeeroles',
            get_string('attendeeroles', 'googlemeet'), get_string('attendeeroles_desc', 'googlemeet'),
            $defaultids(['student']), $rolemenu));

        $fieldmenu = ['' => get_string('googleemailfield_moodle', 'googlemeet')];
        foreach ($DB->get_records('user_info_field', null, 'sortorder', 'id, shortname, name') as $field) {
            $fieldmenu[$field->shortname] = format_string($field->name) . ' (' . $field->shortname . ')';
        }
        $settings->add(new admin_setting_configselect('googlemeet/googleemailfield',
            get_string('googleemailfield', 'googlemeet'), get_string('googleemailfield_desc', 'googlemeet'),
            '', $fieldmenu));
    }

    $settings->add(new admin_setting_configtext('googlemeet/cohostdomains',
        get_string('cohostdomains', 'googlemeet'), get_string('cohostdomains_desc', 'googlemeet'), '', PARAM_RAW_TRIMMED));

    $settings->add(new admin_setting_configcheckbox(
        'googlemeet/multieventdateexpanded',
        get_string('multieventdateexpanded', 'googlemeet'),
        get_string('multieventdateexpanded_desc', 'googlemeet'),
        0
    ));

    $settings->add(new admin_setting_configcheckbox(
        'googlemeet/roomurlexpanded',
        get_string('roomurlexpanded', 'googlemeet'),
        get_string('roomurlexpanded_desc', 'googlemeet'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'googlemeet/notificationexpanded',
        get_string('notificationexpanded', 'googlemeet'),
        get_string('notifycationexpanded_desc', 'googlemeet'),
        0
    ));

    $settings->add(new admin_setting_configcheckbox(
        'googlemeet/notify',
        get_string('notify', 'googlemeet'),
        get_string('notify_help', 'googlemeet'),
        1
    ));

    $minutes = array();
    for ($i = 0; $i <= 120; $i = $i + 5) {
        $minutes[$i] = $i;
    }

    $settings->add(new admin_setting_configselect(
        'googlemeet/minutesbefore',
        get_string('minutesbefore', 'googlemeet'),
        get_string('minutesbefore_help', 'googlemeet'),
        10,
        $minutes
    ));

    // NOT-04 (track: w2-notify): default for the second, earlier reminder (0 = off).
    $settings->add(new admin_setting_configselect(
        'googlemeet/notifyhoursbefore',
        get_string('notifyhoursbefore', 'googlemeet'),
        get_string('notifyhoursbefore_desc', 'googlemeet'),
        24,
        \mod_googlemeet\local\reminders::hours_options()
    ));

    $settings->add(new admin_setting_confightmleditor(
        'googlemeet/emailcontent',
        get_string('emailcontent', 'googlemeet'),
        get_string('emailcontent_help', 'googlemeet'),
        get_string('emailcontent_default', 'googlemeet'),
        PARAM_RAW
    ));

    $settings->add(new admin_setting_configtext(
        'googlemeet/autosynchours_default',
        get_string('autosynchours_default', 'googlemeet'),
        get_string('autosynchours_default_desc', 'googlemeet'),
        4,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'googlemeet/maxsyncattempts',
        get_string('maxsyncattempts', 'googlemeet'),
        get_string('maxsyncattempts_desc', 'googlemeet'),
        3,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'googlemeet/syncretryinterval',
        get_string('syncretryinterval', 'googlemeet'),
        get_string('syncretryinterval_desc', 'googlemeet'),
        10800,
        PARAM_INT
    ));

    // AI Features section.
    $settings->add(new admin_setting_heading(
        'googlemeet/aiheading',
        get_string('ai_settings', 'googlemeet'),
        get_string('ai_settings_desc', 'googlemeet')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'googlemeet/enableai',
        get_string('enableai', 'googlemeet'),
        get_string('enableai_desc', 'googlemeet'),
        0
    ));

    $settings->add(new admin_setting_configpasswordunmask(
        'googlemeet/geminiapikey',
        get_string('geminiapikey', 'googlemeet'),
        get_string('geminiapikey_desc', 'googlemeet'),
        ''
    ));

    // The list must stay in sync with gemini_client::DEFAULT_MODEL / FALLBACK_MODEL,
    // otherwise the configured model never matches what the code actually requests.
    $aimodels = [
        'gemini-3.5-flash' => 'Gemini 3.5 Flash (Stable, default)',
        'gemini-3.1-flash-lite' => 'Gemini 3.1 Flash Lite (Stable, cheap/fast, fallback)',
        'gemini-3.1-pro-preview' => 'Gemini 3.1 Pro (Preview, most capable)',
        'gemini-3-flash-preview' => 'Gemini 3 Flash (Preview)',
        'gemini-2.5-flash' => 'Gemini 2.5 Flash (Fast)',
        'gemini-2.5-pro' => 'Gemini 2.5 Pro (More capable)',
    ];

    $settings->add(new admin_setting_configselect(
        'googlemeet/aimodel',
        get_string('aimodel', 'googlemeet'),
        get_string('aimodel_desc', 'googlemeet'),
        'gemini-3.5-flash',
        $aimodels
    ));

    // Domain context injected into every Gemini prompt (subject area, audience, exam type).
    $settings->add(new admin_setting_configtextarea(
        'googlemeet/aicontext',
        get_string('aicontext', 'googlemeet'),
        get_string('aicontext_desc', 'googlemeet'),
        \mod_googlemeet\gemini_client::DEFAULT_AI_CONTEXT,
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configcheckbox(
        'googlemeet/ai_autogenerate',
        get_string('ai_autogenerate', 'googlemeet'),
        get_string('ai_autogenerate_desc', 'googlemeet'),
        0
    ));

    // track: w2-aireview.
    // IA-04: AI summaries/key points/topics/chapters stay hidden from students until a teacher publishes them.
    $settings->add(new admin_setting_configcheckbox(
        'googlemeet/requireaireview',
        get_string('requireaireview', 'googlemeet'),
        get_string('requireaireview_desc', 'googlemeet'),
        1
    ));

    // IA-03: Gemini content-safety threshold.
    $settings->add(new admin_setting_configselect(
        'googlemeet/aisafetythreshold',
        get_string('aisafetythreshold', 'googlemeet'),
        get_string('aisafetythreshold_desc', 'googlemeet'),
        \mod_googlemeet\gemini_client::DEFAULT_SAFETY_THRESHOLD,
        [
            'BLOCK_ONLY_HIGH' => get_string('aisafetythreshold_high', 'googlemeet'),
            'BLOCK_MEDIUM_AND_ABOVE' => get_string('aisafetythreshold_medium', 'googlemeet'),
            'BLOCK_LOW_AND_ABOVE' => get_string('aisafetythreshold_low', 'googlemeet'),
            'BLOCK_NONE' => get_string('aisafetythreshold_none', 'googlemeet'),
        ]
    ));

    // F-8: minutes in "processing" before an analysis is shown as stuck and the cleanup marks it failed.
    $settings->add(new admin_setting_configtext(
        'googlemeet/aistuckminutes',
        get_string('aistuckminutes', 'googlemeet'),
        get_string('aistuckminutes_desc', 'googlemeet'),
        \mod_googlemeet\ai_service::DEFAULT_STUCK_MINUTES,
        PARAM_INT
    ));

    // When enabled, synced recordings are granted "anyone with the link" read access on Google
    // Drive so enrolled students (who are not the Drive owner) can play the embedded recording.
    // Default 1 preserves prior behaviour; disabling improves privacy but breaks playback for
    // everyone except the Google account that owns the recordings.
    $settings->add(new admin_setting_configcheckbox(
        'googlemeet/makerecordingspublic',
        get_string('makerecordingspublic', 'googlemeet'),
        get_string('makerecordingspublic_desc', 'googlemeet'),
        1
    ));

    // Language code used when extracting Google Drive auto-generated subtitles
    // (e.g. es, en, pt-BR). PARAM_ALPHANUMEXT allows the regional-variant hyphen.
    $settings->add(new admin_setting_configtext(
        'googlemeet/subtitlelanguage',
        get_string('subtitlelanguage', 'googlemeet'),
        get_string('subtitlelanguage_desc', 'googlemeet'),
        'es',
        PARAM_ALPHANUMEXT
    ));

    $settings->add(new admin_setting_configtext(
        'googlemeet/ytdlppath',
        get_string('ytdlppath', 'googlemeet'),
        get_string('ytdlppath_desc', 'googlemeet'),
        '',
        PARAM_RAW_TRIMMED
    ));

    // Abandoned-recurrence alerts.
    $settings->add(new admin_setting_heading(
        'googlemeet/stalerecurrence_heading',
        get_string('stalerecurrence_heading', 'googlemeet'),
        get_string('stalerecurrence_heading_desc', 'googlemeet')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'googlemeet/stalerecurrence_enabled',
        get_string('stalerecurrence_enabled', 'googlemeet'),
        get_string('stalerecurrence_enabled_desc', 'googlemeet'),
        1
    ));

    $settings->add(new admin_setting_configtext(
        'googlemeet/stalerecurrence_weeks',
        get_string('stalerecurrence_weeks', 'googlemeet'),
        get_string('stalerecurrence_weeks_desc', 'googlemeet'),
        3,
        PARAM_INT
    ));

    $settings->add(new admin_setting_configtext(
        'googlemeet/stalerecurrence_renotifydays',
        get_string('stalerecurrence_renotifydays', 'googlemeet'),
        get_string('stalerecurrence_renotifydays_desc', 'googlemeet'),
        28,
        PARAM_INT
    ));

    // Track w2-data (OPS-03): automatic purge of the recordings trash.
    $settings->add(new admin_setting_configtext(
        'googlemeet/trashretentiondays',
        get_string('trashretentiondays', 'googlemeet'),
        get_string('trashretentiondays_desc', 'googlemeet'),
        30,
        PARAM_INT
    ));

    // track: w2-completion. ANA-03: real attendance from the Google Meet REST API (off by default).
    $settings->add(new admin_setting_heading(
        'googlemeet/attendance_heading',
        get_string('attendance_heading', 'googlemeet'),
        get_string('attendance_heading_desc', 'googlemeet')
    ));
    $attendancesetting = new admin_setting_configcheckbox(
        'googlemeet/attendanceenabled',
        get_string('attendanceenabled', 'googlemeet'),
        get_string('attendanceenabled_desc', 'googlemeet'),
        0
    );
    $settings->add($attendancesetting);
}
