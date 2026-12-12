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

// Cadenas base.
$string['at'] = 'a las';
$string['issuerid'] = 'Servicio OAuth';
$string['issuerid_desc'] = '<a href="https://github.com/ronefel/moodle-mod_googlemeet/wiki/How-to-create-Client-ID-and-Client-Secret" target="_blank">Cómo configurar un servicio OAuth</a>';
$string['cachedef_userinfo'] = 'Información de la cuenta de Google vinculada (por sesión)';
$string['calendar_action_enterroom'] = 'Ir al aula';
$string['calendareventname'] = 'Clase en directo: {$a}';
$string['checkweekdays'] = 'Selecciona los días de la semana que estén dentro del rango de fechas seleccionado.';
$string['creatoremail'] = 'Correo del organizador';
$string['creatoremail_error'] = 'Introduce una dirección de correo válida';
$string['creatoremail_changedenied'] = 'Solo un administrador del sitio, o el propietario de esa cuenta de Google con la sesión iniciada en ella, puede cambiar el correo del organizador.';
$string['creatoremail_help'] = 'Correo del organizador de la sesión';
$string['date'] = 'Fecha';
$string['duration'] = 'Duración';
$string['earlierto'] = 'La fecha de la sesión no puede ser anterior a la fecha de inicio del curso ({$a}).';
$string['emailcontent'] = 'Contenido del correo';
$string['emailcontent_default'] = '<p>Hola %userfirstname%,</p>
<p>Este recordatorio es para avisarte de que habrá una sesión de Google Meet en %coursename%</p>
<p><b>%googlemeetname%</b></p>
<p>Cuándo: %eventdate% %duration% %timezone%</p>
<p>Enlace de acceso: %url%</p>';
$string['emailcontent_help'] = 'Cuando se envía una notificación a estudiantes, el contenido del correo se toma de este campo. Se pueden usar los siguientes comodines:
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
$string['entertheroom'] = 'Entrar a la clase en directo';
$string['eventdate'] = 'Fecha de la sesión';
$string['eventdetails'] = 'Detalles de la sesión';
$string['from'] = 'de';
$string['googlemeet:addinstance'] = 'Añadir una nueva instancia de Google Meet';
$string['googlemeet:editrecording'] = 'Editar grabaciones';
$string['googlemeet:removerecording'] = 'Eliminar grabaciones';
$string['googlemeet:syncgoogledrive'] = 'Sincronizar con Google Drive';
$string['googlemeet:view'] = 'Ver Google Meet';
$string['googleeventcreationfailed'] = 'No se ha podido crear la sala de Google Meet o el evento de Calendar. La actividad se ha guardado; prueba a guardarla de nuevo más tarde o sincronízala desde la página de la actividad.';
$string['hide'] = 'Ocultar';
$string['invalideventenddate'] = 'Esta fecha no puede ser anterior a la "Fecha de la sesión"';
$string['invalideventendtime'] = 'La hora de fin debe ser posterior a la hora de inicio';
$string['invalidissuerid'] = 'El servicio OAuth seleccionado en la configuración de "Google Meet" no es compatible con Google';
$string['invalidstoredurl'] = 'No se puede mostrar este recurso; la URL de Google Meet no es válida.';
$string['invalidstoredurl_editor'] = 'La URL de Google Meet guardada en esta actividad no es válida, así que se oculta el botón para entrar. Los alumnos siguen viendo las grabaciones. <a href="{$a}">Edita los ajustes de la actividad</a> para corregirla.';
$string['recordingnotfound'] = 'Esta grabación ya no está disponible o se ha eliminado.';
$string['isnotcreatoremail'] = 'Iniciar sesión con la cuenta del organizador o cambiar el correo del organizador en la configuración para sincronizar grabaciones.';
$string['lastsync'] = 'Última sincronización:';
$string['loading'] = 'Cargando';
$string['logintoaccount'] = 'Iniciar sesión con tu cuenta de Google';
$string['logintoyourgoogleaccount'] = 'Iniciar sesión con tu cuenta de Google para que la URL de Google Meet pueda crearse automáticamente';
$string['loggedinaccount'] = 'Cuenta de Google conectada';
$string['logout'] = 'Cerrar sesión';
$string['manage'] = 'Gestionar';
$string['messageprovider:notification'] = 'Recordatorio de inicio de clase';
$string['minutesbefore'] = 'Minutos antes';
$string['minutesbefore_help'] = 'Número de minutos antes del inicio de la sesión en que debe enviarse la notificación.';
$string['modulename'] = 'Google Meet';
$string['modulename_help'] = 'El módulo Google Meet permite al profesor crear una sala de Google Meet como recurso del curso y, tras las sesiones, poner a disposición de los estudiantes las grabaciones guardadas en Google Drive.
<p>©2018 Google LLC All rights reserved.<br/>
Google Meet and the Google Meet logo are registered trademarks of Google LLC.</p>';
$string['modulenameplural'] = 'Instancias de Google Meet';
$string['multieventdateexpanded'] = 'Recurrencia de la fecha de la sesión expandida';
$string['multieventdateexpanded_desc'] = 'Mostrar la configuración de "Recurrencia de la fecha de la sesión" expandida por defecto al crear una sala nueva.';
$string['name'] = 'Nombre';
$string['never'] = 'Nunca';
$string['notification'] = 'Recordatorio de clase';
$string['notificationexpanded'] = 'Notificación expandida';
$string['notify'] = 'Enviar notificación a estudiantes';
$string['notify_help'] = 'Si se marca, se enviará una notificación a estudiantes sobre la fecha de inicio de la sesión.';
$string['notifycationexpanded_desc'] = 'Mostrar la configuración de "Notificación" expandida por defecto al crear una sala nueva.';
$string['notifytask'] = 'Tarea de notificación de Google Meet';
$string['or'] = 'o';
$string['play'] = 'Reproducir';
$string['pluginadministration'] = 'Administración de Google Meet';
$string['pluginname'] = 'Google Meet';
$string['privacy:metadata:googlemeet_notify_done'] = 'Registra las notificaciones enviadas a los usuarios sobre el inicio de las sesiones. Estos datos son temporales y se eliminan tras la fecha de inicio de la sesión.';
$string['privacy:metadata:googlemeet_notify_done:eventid'] = 'El ID del evento';
$string['privacy:metadata:googlemeet_notify_done:userid'] = 'El ID del usuario';
$string['privacy:metadata:googlemeet_notify_done:timesent'] = 'La marca de tiempo que indica cuándo recibió el usuario una notificación';
$string['recording'] = 'Grabación';
$string['recordings'] = 'Grabaciones';
$string['recordingswiththename'] = 'Grabaciones con el nombre:';
$string['recurrenceeventdate'] = 'Recurrencia de la fecha de la sesión';
$string['recurrenceeventdate_help'] = 'Esta función permite crear múltiples recurrencias a partir de la fecha de la sesión.
<br>* <strong>Repetir en</strong>: Selecciona los días de la semana en los que se celebrará la clase (por ejemplo, lunes / miércoles / viernes).
<br>* <strong>Repetir cada</strong>: Permite configurar la frecuencia. Si la clase se celebrará cada semana, selecciona 1; si será cada dos semanas, selecciona 2; cada 3 semanas, selecciona 3, etc.
<br>* <strong>Repetir hasta</strong>: Selecciona el último día de la reunión (el último día que se quiere usar para la fecha recurrente de la sesión).';
$string['repeatasfollows'] = 'Repetir la fecha de la sesión anterior de la siguiente forma';
$string['repeatevery'] = 'Repetir cada';
$string['repeaton'] = 'Repetir en';
$string['repeatuntil'] = 'Repetir hasta';
$string['roomcreator'] = 'Organizador:';
$string['roomname'] = 'Nombre de la sala';
$string['roomurl'] = 'URL de la sala';
$string['roomurl_caution'] = '<strong>¡Atención!</strong> Si se cambia la URL de la sala o el correo del organizador, las grabaciones sincronizadas pueden eliminarse en la siguiente sincronización.';
$string['roomurl_desc'] = 'La URL de la sala se generará automáticamente.';
$string['roomurlexpanded'] = 'URL de la sala expandida';
$string['roomurlexpanded_desc'] = 'Mostrar la configuración de "URL de la sala" expandida por defecto al crear una sala nueva.';
$string['servicenotenabled'] = 'Acceso no configurado. Comprueba que los servicios \'Google Drive API\' y \'Google Calendar API\' estén habilitados.';
$string['sessionexpired'] = 'La sesión de la cuenta de Google ha caducado durante el proceso; iniciar sesión de nuevo.';
$string['show'] = 'Mostrar';
$string['strftimedmy'] = '%a. %d %b. %Y';
$string['strftimedmyhm'] = '%a. %d %b. %Y %H:%M';
$string['strftimedmweekday'] = '%a %d %b';
$string['strftimehm'] = '%H:%M';
$string['syncwithgoogledrive'] = 'Sincronizar con Google Drive';
$string['sync_info'] = 'Esperar al menos 10 minutos para que el archivo de la grabación se genere y se guarde en "Mi unidad > Meet Recordings" del organizador.
<p></p>
Para eliminar una grabación, primero borrar el archivo de la grabación de Google Drive y después hacer clic en el botón de sincronización anterior.
<p></p>
Para grabar una reunión, comprobar que:
<ul>
    <li>No se haya alcanzado la cuota personal de Drive.</li>
    <li>La organización no haya alcanzado su cuota de Drive.</li>
</ul>
Si hay espacio en tu Drive, pero la organización no tiene espacio, no se puede grabar la reunión.
<p></p>
Para más información, consultar este artículo del Centro de Ayuda:
<br>
<a href="https://notifications.google.com/g/p/APNL1TjJltVk6EcLPyFTJ8V_9ty1FeTAD0XSSJVLiaWPezIaQKfIPd1kGURFUMVV3I5yHgVZoOgxkl4gySV-4SCf2pZ27Vk8Iy9DnHSQBqtK51uG3Gyz" target="_blank" rel="nofollow noopener">https://support.google.com/meet/answer/9308681</a>';
$string['sync_notloggedin'] = 'Iniciar sesión con tu cuenta de Google para sincronizar la grabación de Google Meet con Moodle';
$string['timeahead'] = 'No es posible crear múltiples recurrencias de la fecha de la sesión que superen un año; ajustar las fechas de inicio y fin.';
$string['timedate'] = '%d/%m/%Y %H:%M';
$string['to'] = 'a';
$string['today'] = 'Hoy';
$string['upcomingevents'] = 'Próximas sesiones';
$string['url'] = '';
$string['url_failed'] = 'Se requiere una URL válida de Google Meet';
$string['url_help'] = 'Ej. https://meet.google.com/aaa-aaaa-aaa';
$string['visible'] = 'Visible';
$string['week'] = 'Semana(s)';

// New strings for UI redesign (v2.2.0-custom).
$string['event_status_live'] = 'En directo';
$string['event_status_soon'] = 'Comienza pronto';
$string['event_status_scheduled'] = 'Programado';
$string['event_countdown_started'] = 'Comenzando';
$string['event_countdown_starts_in_prefix'] = 'Comienza en';
$string['event_starts_in'] = 'Comienza en {$a}';
$string['event_started_ago'] = 'Comenzó hace {$a}';
$string['event_join_now'] = 'Unirse ahora';
$string['event_time_minutes'] = '{$a} min';
$string['event_time_hours'] = '{$a}h';
$string['event_time_days'] = '{$a}d';
$string['event_no_upcoming'] = 'No hay clases en directo programadas';
$string['room_enter_live'] = 'EN DIRECTO · Entrar a la clase';
$string['room_enter_soon'] = 'Entrar a la clase en directo';
$string['room_enter_soon_countdown'] = 'Entrar a la clase en directo';
$string['room_enter_teacher'] = 'Preparar la clase en directo · Entrar';
$string['room_next_class'] = 'Próxima clase: {$a}';
$string['room_teacher_note'] = 'Puedes entrar antes para preparar la clase. El botón del alumnado se habilita 30 minutos antes del inicio.';

$string['recordings_count'] = '{$a} grabación(es)';
$string['recording_watch'] = 'Ver grabación';
$string['recording_hidden'] = 'Oculta para alumnos';

$string['sync_settings'] = 'Configuración de sincronización';
$string['sync_help_title'] = 'Cómo funciona la sincronización';
$string['sync_new_recordings'] = '{$a} grabación(es) nueva(s) añadida(s)';
$string['sync_updated_recordings'] = '{$a} grabación(es) actualizada(s)';
$string['sync_deleted_recordings'] = '{$a} grabación(es) eliminada(s)';
$string['sync_trashed_recordings'] = '{$a} grabación(es) movida(s) a la papelera';
$string['sync_restored_recordings'] = '{$a} grabación(es) restaurada(s) desde la papelera';
$string['sync_already_running'] = 'Sincronización ya en curso, inténtalo en unos minutos.';
$string['sync_enrichment_queued'] = 'Las transcripciones, notas y permisos se están procesando en segundo plano.';
$string['sync_no_changes'] = 'Sincronización completa. {$a} grabación(es) ya estaban actualizadas';
$string['sync_no_recordings_found'] = 'Sincronización completa. No se encontraron grabaciones en Google Drive para esta reunión';

// Holiday/exclusion periods.
$string['holidayperiods'] = 'Períodos de exclusión';
$string['holidayperiods_help'] = 'Define períodos durante los cuales no se programarán eventos (ej. vacaciones de Navidad, Semana Santa). Los eventos que caigan en estos períodos serán omitidos.';
$string['addholidayperiod'] = 'Añadir período de exclusión';
$string['removeholidayperiod'] = 'Eliminar';
$string['holidayname'] = 'Nombre (opcional)';
$string['holidayname_placeholder'] = 'ej. Vacaciones de Navidad';
$string['holidaystartdate'] = 'Fecha de inicio';
$string['holidayenddate'] = 'Fecha de fin';
$string['invalidholidayenddate'] = 'La fecha de fin de un período de exclusión no puede ser anterior a su fecha de inicio';
$string['noholidayperiods'] = 'No hay períodos de exclusión definidos';

// Cancelled dates.
$string['cancelleddates'] = 'Sesiones canceladas';
$string['cancelleddates_help'] = 'Define fechas individuales cuando las sesiones están canceladas (ej. enfermedad, festivo). Estas sesiones aparecerán con un indicador "Cancelada" en lugar de ocultarse.';
$string['addcancelleddate'] = 'Añadir fecha cancelada';
$string['removecancelleddate'] = 'Eliminar';
$string['cancelleddate'] = 'Fecha';
$string['cancelledreason'] = 'Motivo (opcional)';
$string['cancelledreason_placeholder'] = 'ej. Enfermedad del profesor';
$string['event_status_cancelled'] = 'Cancelada';

// Max upcoming events.
$string['maxupcomingevents'] = 'Máximo de próximos eventos';
$string['maxupcomingevents_help'] = 'Selecciona el número máximo de próximos eventos a mostrar en la página de la actividad.';

// Recordings settings.
$string['recordingssettings'] = 'Configuración de visualización de grabaciones';
$string['maxrecordings'] = 'Grabaciones por página';
$string['maxrecordings_help'] = 'Selecciona el número máximo de grabaciones a mostrar por página. Las grabaciones adicionales serán accesibles mediante paginación.';
$string['recordingsorder'] = 'Orden de grabaciones';
$string['recordingsorder_help'] = 'Selecciona si mostrar primero las grabaciones más recientes o las más antiguas.';
$string['recordingsorder_desc'] = 'Más recientes primero';
$string['recordingsorder_desc_short'] = 'Recientes';
$string['recordingsorder_asc'] = 'Más antiguas primero';
$string['recordingsorder_asc_short'] = 'Antiguas';
$string['recordingfilter'] = 'Filtro de nombre de grabación';
$string['recordingfilter_placeholder'] = 'ej. Clase del tema 3';
$string['recordingfilter_help'] = 'Introduce un patrón de texto personalizado para filtrar las grabaciones de Google Drive. La sincronización solo incluirá grabaciones cuyo nombre de archivo contenga este texto. Esto es útil cuando el nombre de la grabación en Google Drive (del calendario de Google) difiere del nombre de la actividad en Moodle. Déjalo vacío para usar el filtrado predeterminado (nombre de actividad o código de reunión).';
$string['autosynchours'] = 'Horas tras finalizar la sesión para auto-sincronizar';
$string['autosynchours_help'] = 'Horas que hay que esperar tras el final de una sesión programada antes de sincronizar automáticamente las grabaciones de Google Drive. Poner 0 para desactivar (el profesor siempre puede sincronizar manualmente). La política de reintentos se controla a nivel de sitio mediante "Intentos máximos de sincronización" y "Intervalo entre reintentos".';
$string['autosynchours_default'] = 'Auto-sincronización: horas por defecto';
$string['autosynchours_default_desc'] = 'Valor por defecto para "Horas tras finalizar la sesión para auto-sincronizar" al crear nuevas actividades de Google Meet.';
$string['maxsyncattempts'] = 'Intentos máximos de sincronización';
$string['maxsyncattempts_desc'] = 'Número máximo de intentos de auto-sincronización por evento antes de rendirse. Poner 1 mantiene el comportamiento original de un solo intento. Valores más altos permiten recuperarse de fallos transitorios (token revocado, errores de la API de Drive, grabación aún no procesada).';
$string['syncretryinterval'] = 'Intervalo entre reintentos (segundos)';
$string['syncretryinterval_desc'] = 'Segundos a esperar entre dos intentos fallidos de auto-sincronización del mismo evento. Mínimo 60.';
$string['process_autosync_task'] = 'Auto-sincronizar grabaciones de Google Meet tras finalizar las sesiones';
$string['process_recording_enrichment_task'] = 'Procesar enriquecimiento de grabaciones de Google Meet';
$string['recordings_pagination_info'] = 'Mostrando {$a->start} a {$a->end} de {$a->total} clases';
$string['recordings_page_previous'] = 'Anterior';
$string['recordings_page_next'] = 'Siguiente';
$string['recordings_sort_by'] = 'Ordenar por';
$string['recordings_showing'] = 'Mostrando';

// AI features strings.
$string['ai_settings'] = 'Funciones IA (Gemini)';
$string['ai_settings_desc'] = 'Configura las funciones impulsadas por IA usando Google Gemini para generar automáticamente resúmenes, puntos clave y transcripciones de las grabaciones.';
$string['enableai'] = 'Habilitar análisis IA';
$string['enableai_desc'] = 'Habilitar análisis de grabaciones con IA usando Google Gemini.';
$string['geminiapikey'] = 'Clave API de Gemini';
$string['geminiapikey_desc'] = 'Introduce tu clave API de Google Gemini. Puedes obtener una gratis en <a href="https://aistudio.google.com/app/apikey" target="_blank">Google AI Studio</a>.';
$string['aimodel'] = 'Modelo de IA';
$string['aicontext'] = 'Contexto docente para la IA';
$string['aicontext_desc'] = 'Descripción breve del tipo de clases de este sitio (materia, público, examen o titulación que se prepara). Se añade a cada petición a Gemini para que los resúmenes, temas, capítulos y preguntas de práctica usen el enfoque y la terminología adecuados. Ejemplo: "Clases en directo de preparación de exámenes de enfermería". Déjalo vacío para no enviar contexto. Máximo 500 caracteres.';
$string['aimodel_desc'] = 'Selecciona el modelo de Gemini que se usará para el análisis. Flash es más rápido y tiene un nivel gratuito generoso; Pro ofrece mayor capacidad, pero tiene límites gratuitos más bajos.';
$string['googlemeet:generateai'] = 'Generar análisis IA';
$string['ai_autogenerate'] = 'Auto-generar análisis';
$string['ai_autogenerate_desc'] = 'Generar automáticamente el análisis IA cuando se sincronicen nuevas grabaciones.';
$string['ai_analysis'] = 'Análisis con IA';
$string['ai_summary'] = 'Resumen';
$string['ai_keypoints'] = 'Puntos clave';
$string['ai_transcript'] = 'Transcripción';
$string['ai_topics'] = 'Temas';
$string['ai_generate'] = 'Generar análisis IA';
$string['ai_regenerate'] = 'Regenerar';
$string['ai_generating'] = 'Generando análisis…';
$string['ai_status_pending'] = 'Pendiente';
$string['ai_status_processing'] = 'Procesando';
$string['ai_status_completed'] = 'Completado';
$string['ai_status_failed'] = 'Fallido';
$string['ai_noanalysis'] = 'No hay análisis IA disponible todavía.';
$string['ai_notconfigured'] = 'El análisis IA no está habilitado en este sitio.';
$string['ai_noanalysis_hint'] = 'Pulsa el botón de arriba para generar un resumen, puntos clave y transcripción con IA.';
$string['ai_error'] = 'Error generando análisis: {$a}';
$string['ai_not_configured'] = 'Las funciones IA no están configuradas. Por favor contacta con el administrador.';
$string['ai_generated_on'] = 'Generado';
$string['ai_model'] = 'Modelo';
$string['ai_copy_transcript'] = 'Copiar';
$string['ai_copied'] = '¡Copiado!';
$string['ai_process_task'] = 'Procesar análisis IA pendientes';
$string['ai_analysis_available'] = 'Análisis IA disponible';
$string['ai_keypoints_count'] = '{$a} punto clave';
$string['ai_keypoints_count_plural'] = '{$a} puntos clave';
$string['ai_transcript_loading'] = 'Cargando transcripción…';
$string['ai_transcript_unavailable'] = 'Transcripción no disponible para esta grabación.';
$string['ai_error_unknown'] = 'Ha ocurrido un error desconocido. Por favor, inténtalo de nuevo.';
$string['ai_subtitles_unavailable'] = 'No se han encontrado subtítulos automáticos para esta grabación. Pulsa "Transcribir desde vídeo" para descargar el vídeo completo y generar la transcripción a partir del audio.';
$string['ai_transcribe_from_video'] = 'Transcribir desde vídeo';
$string['ai_transcribe_from_video_confirm'] = 'Esto descargará el vídeo completo (puede pesar varios GB). ¿Quieres continuar?';
$string['ai_processing_background'] = 'Análisis en progreso';
$string['ai_processing_background_hint'] = 'Se está obteniendo la transcripción de la grabación y analizándola (no se descarga el vídeo). Esto puede tardar unos minutos. La página se actualizará automáticamente cuando termine.';
$string['ai_check_status'] = 'Comprobar estado';
$string['ai_process_video_task'] = 'Procesar análisis IA de vídeo';
$string['ai_edit_manual'] = 'Editar análisis';
$string['ai_edit_manual_title'] = 'Editar análisis';
$string['ai_edit_summary_placeholder'] = 'Introduce un resumen de la clase…';
$string['ai_edit_keypoints_placeholder'] = 'Introduce los puntos clave (uno por línea)…';
$string['ai_edit_topics_placeholder'] = 'Introduce los temas (separados por comas o líneas)…';
$string['ai_edit_transcript_placeholder'] = 'Pega la transcripción aquí…';
$string['ai_edit_save'] = 'Guardar';
$string['ai_edit_cancel'] = 'Cancelar';
$string['ai_edit_saving'] = 'Guardando…';
$string['ai_edit_saved'] = 'Análisis guardado correctamente';
$string['ai_analyze_with_gemini'] = 'Analizar con Gemini';
$string['ai_analyze_transcript_hint'] = 'Pega la transcripción de Google Meet y haz clic en "Analizar con Gemini" para generar automáticamente el resumen, puntos clave y temas.';
$string['ai_analyze_empty_transcript'] = 'Por favor, pega primero una transcripción';
$string['ai_analyzing'] = 'Analizando…';
$string['ai_analyze_success'] = '¡Análisis completado! Revisa y guarda los resultados.';
$string['googlemeet:managequestions'] = 'Gestionar preguntas de práctica con IA de las grabaciones';
$string['hub_back_to_recordings'] = 'Volver a lecciones';
$string['hub_tab_summary'] = 'Resumen';
$string['hub_tab_questions'] = 'Preguntas';
$string['hub_tab_transcript'] = 'Transcripción';
$string['hub_tab_materials'] = 'Materiales';
$string['attachmentsheader'] = 'Adjuntos';
$string['attachments'] = 'Archivos para que los alumnos descarguen';
$string['attachments_help'] = 'Sube archivos aquí (PDF, diapositivas, documentos, etc.). Los alumnos matriculados los verán como una lista de descarga en la página de la actividad. Déjalo en blanco para no mostrar nada.';
$string['material_saved'] = 'Materiales guardados';
$string['materials_invalidrecording'] = 'Elige una grabación para gestionar sus materiales.';
$string['materials_empty_teacher'] = 'No hay materiales; añade el primero.';
$string['materials_manage'] = 'Gestionar materiales';
$string['materials_none'] = 'No hay materiales disponibles para esta grabación.';
$string['materials_upload'] = 'Materiales';
$string['openindrive'] = 'Abrir en Drive';
$string['chapters_student_hint'] = 'El vídeo no se puede reproducir aquí; usa los tiempos como referencia mientras lo ves en Drive.';
$string['chapters_teacher_hint'] = 'El vídeo no se puede reproducir aquí; pulsa un capítulo para resaltar su marca temporal en la transcripción.';
$string['chapters_show'] = 'Mostrar';
$string['chapters_hide'] = 'Ocultar';
$string['chapter_seek_announce'] = 'Vídeo situado en {$a}';
$string['timestamp_seek_aria'] = 'Ir a {$a} en el vídeo';
$string['chapter_copy_link'] = 'Copiar enlace a este momento';
$string['chapter_copy_link_aria'] = 'Copiar enlace a {$a}';
$string['chapter_link_copied'] = 'Enlace a {$a} copiado';
$string['chapter_link_copy_manual'] = 'Copia este enlace: {$a}';
$string['recording_resume_note'] = 'Último punto al que saltaste desde Moodle (no es la posición exacta de reproducción).';
$string['transcript_search_label'] = 'Buscar en la transcripción';
$string['transcript_search_placeholder'] = 'Buscar en la transcripción… (Intro: siguiente coincidencia)';
$string['transcript_search_count'] = '{$a} coincidencias';
$string['transcript_search_none'] = 'Sin coincidencias';
$string['transcript_search_match_aria'] = 'Coincidencia: ir a {$a} en el vídeo';
$string['chapter_jump_aria'] = '{$a->title}, empieza en {$a->timestamp}';
$string['chapter_no_transcript_error'] = 'No hay transcripción para generar capítulos.';
$string['chapter_timestamp_copied'] = 'Tiempo copiado: {$a}';
$string['chapter_timestamp_reference'] = 'Tiempo: {$a}';
$string['chapter_transcript_highlighted'] = 'Transcripción desplazada a {$a}';
$string['classroom_kicker'] = 'Clase en directo';
$string['classroom_lessons'] = 'Clases grabadas';
$string['continue_watching_cta'] = 'Continuar viendo';
$string['continue_watching_empty'] = 'Tu próxima clase pendiente aparecerá aquí cuando haya clases grabadas.';
$string['continue_watching_empty_title'] = 'Sin clases pendientes';
$string['continue_watching_label'] = 'Continuar viendo';
$string['continue_latest_cta'] = 'Ver la clase';
$string['continue_latest_label'] = 'Última clase';
$string['hero_campus_calendar_link'] = 'Ver en el calendario del campus';
$string['hero_full_schedule_link'] = 'Ver horario completo';
$string['hero_next_classes'] = 'Próximas clases';
$string['lesson_has_test'] = 'Test de práctica';
$string['player_help_body'] = 'Inicia sesión en Google o permite cookies de terceros para drive.google.com. Si la grabación es muy reciente, puede que aún no esté compartida contigo: vuelve a intentarlo más tarde o ábrela en Drive.';
$string['recording_embed_unavailable_help'] = 'Puede que aún no esté compartida o que no sea un vídeo de Drive. Prueba a abrirla en Drive.';
$string['recording_embed_unavailable'] = 'Esta grabación no se puede reproducir incrustada.';
$string['recording_hide_from_students_button'] = 'Ocultar a alumnos';
$string['recording_mark_viewed'] = 'Marcar como vista';
$string['recording_progress_aria'] = 'Estado de visionado: {$a}';
$string['recording_progress_completed'] = 'Vista';
$string['recording_progress_meter'] = 'Progreso de visionado';
$string['recording_progress_partial'] = 'Empezada';
$string['recording_progress_unseen'] = 'No vista';
$string['recording_progress_saving'] = 'Guardando...';
$string['recording_show_to_students_button'] = 'Mostrar a alumnos';
$string['schedule_next_badge'] = 'Próxima';
$string['schedule_sync_note'] = 'Horario programado por el equipo docente.';
$string['schedule_title'] = 'Horario de clases';
$string['question_advanced_edit'] = 'Editar avanzado en banco de preguntas';
$string['question_bulk_discard'] = 'Descartar seleccionadas';
$string['question_category_name'] = 'Google Meet: {$a}';
$string['question_correct_answer'] = 'Respuesta correcta';
$string['question_discard'] = 'Descartar';
$string['question_discard_ready_error'] = 'Solo se pueden descartar preguntas en borrador.';
$string['question_edit'] = 'Editar';
$string['question_empty_student'] = 'Todavía no hay preguntas publicadas para esta clase.';
$string['question_empty_teacher'] = 'Genera preguntas con IA para crear borradores que pueda revisar el profesorado.';
$string['question_explanation'] = 'Explicación y referencia';
$string['question_generate_ai'] = 'Generar preguntas con IA';
$string['question_generate_more'] = 'Generar más';
$string['question_generate_task'] = 'Generar preguntas IA de Google Meet';
$string['question_generating'] = 'Generando preguntas...';
$string['question_no_reference'] = 'sin referencia detectada';
$string['question_no_transcript_error'] = 'No hay transcripción para generar preguntas.';
$string['question_publish'] = 'Publicar';
$string['question_reference_label'] = 'Referencia:';
$string['question_status_draft'] = 'Borrador';
$string['question_status_published'] = 'Publicado';
$string['question_stem'] = 'Pregunta';
$string['question_unpublish'] = 'Despublicar';
$string['practice_check'] = 'Comprobar';
$string['practice_correct'] = 'Correcto';
$string['practice_correct_answer'] = 'Respuesta correcta:';
$string['practice_finish'] = 'Finalizar';
$string['practice_incorrect'] = 'Incorrecto';
$string['practice_loading'] = 'Cargando preguntas...';
$string['practice_next'] = 'Siguiente';
$string['practice_retry'] = 'Reintentar';
$string['practice_title'] = 'Preguntas de práctica';
$string['practice_progress'] = 'Pregunta {$a->current} de {$a->total}';
$string['showhide'] = 'Mostrar/ocultar';

// Manejo de errores y privacidad (revisión seguridad/calidad 2026-05-30).
$string['ai_error_generic'] = 'Error al generar el análisis. Inténtalo de nuevo más tarde o contacta con el administrador.';
$string['ai_invalid_analysis'] = 'La IA devolvió un análisis que no se pudo procesar: {$a}';
$string['ai_video_not_public'] = 'No se puede descargar la grabación para el análisis de vídeo completo. Esta opción requiere que la grabación esté compartida públicamente ("Cualquier persona con el enlace"), lo cual depende de la opción "Hacer públicas las grabaciones", o que haya subtítulos autogenerados disponibles. El contenido descargado era una página de error, no un vídeo.';
$string['makerecordingspublic'] = 'Hacer las grabaciones accesibles públicamente';
$string['makerecordingspublic_desc'] = 'Si está activado, las grabaciones sincronizadas reciben acceso de lectura "cualquier persona con el enlace" en Google Drive para que los estudiantes matriculados (que no son los propietarios en Drive) puedan reproducir la grabación incrustada. Desactivarlo mejora la privacidad, pero impide la reproducción a todos excepto a la cuenta de Google propietaria de las grabaciones.';
$string['noeventswithperiod'] = 'Con los días seleccionados y el período de "Repetir cada N semanas", no se generaría ningún evento en el rango de fechas. Reduce el período o amplía la fecha de fin.';
$string['privacy:metadata:core_oauth2'] = 'La actividad Google Meet utiliza el subsistema OAuth 2 para autenticar a los usuarios frente a los servicios de Google.';
$string['privacy:metadata:googlemeet'] = 'Información sobre las instancias de la actividad Google Meet.';
$string['privacy:metadata:googlemeet:creatoremail'] = 'La dirección de correo de la cuenta de Google usada para crear la sala de Meet. Identifica al creador pero se almacena como propiedad de la actividad, no vinculada a una cuenta de usuario de Moodle.';
$string['privacy:metadata:googlemeet_ai_analysis'] = 'Análisis generado por IA de las grabaciones. La transcripción puede contener de forma incidental los nombres o las voces de los participantes de la sesión. El contenido se asocia a una grabación; el único usuario de Moodle que se guarda es el profesor que lo publicó para los alumnos (reviewedby).';
$string['privacy:metadata:googlemeet_ai_analysis:summary'] = 'Un resumen del contenido de la grabación generado por IA.';
$string['privacy:metadata:googlemeet_ai_analysis:keypoints'] = 'Puntos clave extraídos del contenido de la grabación generados por IA.';
$string['privacy:metadata:googlemeet_ai_analysis:topics'] = 'Temas tratados en el contenido de la grabación generados por IA.';
$string['privacy:metadata:googlemeet_ai_analysis:chapters'] = 'Capítulos con marcas temporales generados por IA a partir de la transcripción de la grabación.';
$string['privacy:metadata:googlemeet_ai_analysis:transcript'] = 'Una transcripción de la grabación, que puede contener los nombres o las voces de los participantes de la sesión.';
$string['privacy:metadata:googlemeet_recordings'] = 'Información sobre las grabaciones sincronizadas desde Google Drive, incluida la transcripción original de Meet. La transcripción puede contener los nombres o el habla de los participantes de la sesión. Estos datos están asociados a una grabación, no a un usuario concreto de Moodle.';
$string['privacy:metadata:googlemeet_recordings:name'] = 'El nombre del archivo de la grabación.';
$string['privacy:metadata:googlemeet_recordings:webviewlink'] = 'El enlace de Google Drive utilizado para ver la grabación.';
$string['privacy:metadata:googlemeet_recordings:transcripttext'] = 'La transcripción original de Google Meet de la grabación, que puede contener los nombres o el habla de los participantes de la sesión.';
$string['privacy:metadata:googlemeet_recordings:transcriptfileid'] = 'El identificador del archivo de Google Drive de la transcripción de la grabación.';
$string['privacy:metadata:googlemeet_recordings:notestext'] = 'Las notas de la reunión generadas por Gemini de la grabación, que pueden contener los nombres o las aportaciones de los participantes de la sesión.';
$string['privacy:metadata:googlemeet_recordings:notesdocid'] = 'El identificador del documento de Google Drive de las notas de la grabación.';
$string['privacy:metadata:google_gemini'] = 'Las transcripciones de las grabaciones y, como alternativa, el vídeo completo de la grabación se envían a la API de Google Gemini para generar el análisis. Pueden contener datos personales como los nombres y las voces de los participantes.';
$string['privacy:metadata:google_gemini:transcript'] = 'El texto de la transcripción de la grabación enviado para su análisis.';
$string['privacy:metadata:google_gemini:video'] = 'El archivo de vídeo completo de la grabación, enviado para su análisis cuando no hay transcripción disponible.';
$string['privacy:metadata:google_drive'] = 'Las grabaciones se leen del Google Drive del usuario en su nombre mediante su autorización OAuth 2.';
$string['privacy:metadata:google_drive:userid'] = 'La identidad del usuario autenticado se envía a Google Drive para acceder a sus grabaciones.';
$string['privacy:metadata:google_calendar'] = 'Los eventos de calendario y la sala de Meet se crean y leen en el Google Calendar del usuario en su nombre mediante su autorización OAuth 2.';
$string['privacy:metadata:google_calendar:userid'] = 'La identidad del usuario autenticado se envía a Google Calendar para gestionar sus eventos y la sala de Meet.';
$string['subtitlelanguage'] = 'Idioma de los subtítulos';
$string['subtitlelanguage_desc'] = 'Código de idioma usado al extraer los subtítulos generados automáticamente de las grabaciones de Google Drive (p. ej. es, en, pt-BR). El valor por defecto es es.';
$string['ytdlppath'] = 'Ruta de yt-dlp';
$string['ytdlppath_desc'] = 'Ruta completa al ejecutable yt-dlp usado para extraer subtítulos generados automáticamente de Google Drive. Déjala vacía para detectarlo desde PATH. Usa una ruta en la que solo puedan escribir los administradores (nunca /tmp). Si no se encuentra yt-dlp, se omite la extracción de subtítulos y el análisis con IA sube el vídeo completo.';
$string['googlemeet:subscriberecordings'] = 'Suscribirse a notificaciones de nuevas grabaciones';
$string['messageprovider:recordingavailable'] = 'Grabación de Google Meet disponible';
$string['privacy:metadata:googlemeet_recording_subs'] = 'Almacena los usuarios suscritos a notificaciones cuando hay nuevas grabaciones disponibles en una actividad Google Meet.';
$string['privacy:metadata:googlemeet_recording_subs:googlemeetid'] = 'El ID de la actividad Google Meet.';
$string['privacy:metadata:googlemeet_recording_subs:userid'] = 'El ID del usuario.';
$string['privacy:metadata:googlemeet_recording_subs:timecreated'] = 'La marca de tiempo que indica cuándo el usuario se suscribió a las notificaciones de grabaciones.';
$string['privacy:metadata:googlemeet_recording_progress'] = 'Almacena el progreso de visionado de cada usuario para las grabaciones de Google Meet.';
$string['privacy:metadata:googlemeet_recording_progress:recordingid'] = 'El ID de la grabación.';
$string['privacy:metadata:googlemeet_recording_progress:userid'] = 'El ID del usuario.';
$string['privacy:metadata:googlemeet_recording_progress:watchedseconds'] = 'Segundos acumulados con la página visible mediante el proxy de heartbeat.';
$string['privacy:metadata:googlemeet_recording_progress:completed'] = 'Indica si la grabación se ha marcado como vista.';
$string['privacy:metadata:googlemeet_recording_progress:timecreated'] = 'La marca de tiempo en que se creó el progreso de visionado.';
$string['privacy:metadata:googlemeet_recording_progress:timemodified'] = 'La marca de tiempo de la última actualización del progreso de visionado.';
$string['recordingprogress'] = 'Progreso de visionado de grabaciones';
$string['recordingavailable_body'] = 'Hay {$a->count} nueva(s) grabación(es) disponible(s) en {$a->name}.' . "\n\n" . 'Abre la actividad: {$a->url}';
$string['recordingavailable_subject'] = '{$a->count} nueva(s) grabación(es) disponible(s): {$a->name}';
$string['recordingavailable_subject_one'] = 'Ya puedes ver la grabación de {$a->name}';
$string['recordingavailable_subject_many'] = '{$a->count} grabaciones nuevas te esperan en {$a->name}';
$string['recordingavailable_body_one'] = 'Hola {$a->user},' . "\n\n" . '¿No pudiste asistir o quieres repasar con calma? Ya tienes disponible la grabación de la clase en «{$a->name}».' . "\n\n" . 'Verla ahora: {$a->url}';
$string['recordingavailable_body_many'] = 'Hola {$a->user},' . "\n\n" . 'Tienes {$a->count} grabaciones nuevas esperándote en «{$a->name}», perfectas para repasar a tu ritmo.' . "\n\n" . 'Verlas ahora: {$a->url}';
$string['recordingnotificationsubscription'] = 'Suscripción a notificaciones de grabaciones';
$string['subscriberecordings'] = 'Recibir avisos';
$string['unsubscriberecordings'] = 'Dejar de recibir avisos';
$string['ai_status_chip_processing'] = 'Análisis en curso';
$string['ai_status_chip_pending'] = 'Análisis en cola';
$string['ai_status_chip_failed_student'] = 'Análisis no disponible';
$string['ai_status_chip_failed_teacher'] = 'Error de análisis';
$string['ai_badge_label'] = 'Análisis IA';
$string['recording_watch_cta'] = 'Abrir clase';
$string['recording_new'] = 'Nueva';
$string['recording_view_summary'] = 'Ver resumen';
$string['recording_play_aria'] = 'Abrir clase grabada';
$string['recordings_search_label'] = 'Buscar clases';
$string['recordings_search_placeholder'] = 'Buscar en las clases grabadas…';
$string['recordings_search_placeholder_student'] = 'Buscar en las clases grabadas…';
$string['recordings_search_button'] = 'Buscar';
$string['recordings_filter_clear'] = 'Quitar filtros';
$string['recordings_filter_all_topics'] = 'Todos los temas';
$string['recordings_no_filter_results'] = 'No hay clases que coincidan con los filtros.';
$string['recordings_topics_overflow_aria'] = '{$a} temas más';
$string['search_match_notes'] = 'Coincidencia en las notas';
$string['search_match_transcript'] = 'Coincidencia en la transcripción';
$string['search_match_summary'] = 'Coincidencia en el resumen';
$string['search_match_topics'] = 'Coincidencia en los temas';
$string['recordings_trash_count'] = 'Papelera ({$a})';
$string['recordings_trash_created_at'] = 'Grabada';
$string['recordings_trash_deleted_at'] = 'Eliminada';
$string['recording_restore'] = 'Restaurar';
$string['recording_purge'] = 'Eliminar definitivamente';
$string['recording_purge_confirm'] = '¿Eliminar definitivamente esta grabación? También se eliminarán su análisis con IA y los materiales adjuntos.';
$string['recording_trash'] = 'Eliminar';
$string['recording_trash_aria'] = 'Mover grabación a la papelera';
$string['recording_trash_confirm'] = 'Se moverá a la papelera; podrás restaurarla más adelante.';
$string['recording_rename'] = 'Renombrar grabación';
$string['recordings_view_label'] = 'Vista';
$string['recordings_view_cards'] = 'Tarjetas';
$string['recordings_view_list'] = 'Lista';
$string['recordings_view_cards_aria'] = 'Ver las clases grabadas como tarjetas';
$string['recordings_view_list_aria'] = 'Ver las clases grabadas como lista';
$string['materials_more'] = '+{$a} más';
$string['materials_more_aria'] = 'Ver {$a} materiales más';
$string['question_discard_confirm'] = '¿Descartar esta pregunta en borrador?';
$string['question_bulk_discard_confirm'] = '¿Descartar las preguntas en borrador seleccionadas?';
$string['question_unpublish_confirm'] = '¿Despublicar esta pregunta? El alumnado dejará de verla.';
$string['thereisnorecordingtoshow'] = 'Todavía no hay clases grabadas.';
$string['strftimedm'] = '%d %b';
$string['messageprovider:stalerecurrence'] = 'Aviso de recurrencia de clases en directo abandonada';
$string['stalerecurrence_task'] = 'Comprobar recurrencias de Google Meet abandonadas';
$string['stalerecurrence_heading'] = 'Avisos de recurrencia abandonada';
$string['stalerecurrence_heading_desc'] = 'Avisa a los administradores cuando una actividad de Google Meet sigue programando sesiones futuras pero dejó de grabar — señal de que sus clases en directo terminaron y hay que cerrar la recurrencia.';
$string['stalerecurrence_enabled'] = 'Activar avisos de recurrencia abandonada';
$string['stalerecurrence_enabled_desc'] = 'Ejecuta una comprobación semanal y notifica a los administradores sobre recurrencias abandonadas.';
$string['stalerecurrence_weeks'] = 'Semanas sin grabar';
$string['stalerecurrence_weeks_desc'] = 'Cuántas semanas sin grabación nueva (con sesiones futuras aún programadas) antes de marcar una actividad como abandonada.';
$string['stalerecurrence_renotifydays'] = 'Reavisar tras (días)';
$string['stalerecurrence_renotifydays_desc'] = 'Si la actividad sigue abandonada, recuerda a los administradores de nuevo pasados estos días.';
$string['stalerecurrence_subject'] = 'Recurrencia de Google Meet posiblemente abandonada: {$a->activity}';
$string['stalerecurrence_body'] = 'La actividad "{$a->activity}" del curso "{$a->course}" tiene aún {$a->futurecount} sesión(es) futura(s) programada(s), pero su última grabación fue el {$a->lastrecording}. Si sus clases en directo han terminado, cierra la recurrencia poniendo "Repetir hasta" en una fecha pasada aquí: {$a->editurl}';
$string['stalerecurrence_body_html'] = 'La actividad "<strong>{$a->activity}</strong>" del curso "<strong>{$a->course}</strong>" tiene aún <strong>{$a->futurecount}</strong> sesión(es) futura(s) programada(s), pero su última grabación fue el <strong>{$a->lastrecording}</strong>.<br>Si sus clases en directo han terminado, cierra la recurrencia poniendo <em>Repetir hasta</em> en una fecha pasada: <a href="{$a->editurl}">editar la actividad</a>.';
$string['stalerecurrence_editlink'] = 'Editar la actividad';
$string['privacy:metadata:preference:lastjump'] = 'El último capítulo o marca de tiempo al que el usuario saltó en cada grabación (una preferencia por grabación), usado para ofrecer "Continuar en". No es la posición real de reproducción.';
$string['hub_lesson_nav_aria'] = 'Navegación entre clases';
$string['hub_previous_lesson'] = 'Clase anterior';
$string['hub_next_lesson'] = 'Clase siguiente';
$string['hub_duration_label'] = 'Duración';
$string['hub_meta_chapters'] = '{$a} capítulos';
$string['hub_ai_generated_note'] = 'Generado con IA a partir de la grabación. Contrástalo con tus materiales del curso.';
$string['hub_read_more'] = 'Leer más';
$string['hub_read_less'] = 'Leer menos';
$string['hub_keypoints_reviewed'] = '{$a->done} de {$a->total} repasados';
$string['hub_keypoints_hint'] = 'Marca cada punto cuando lo domines. Se guarda en tu cuenta.';
$string['hub_keypoint_check_aria'] = 'Marcar el punto clave {$a} como repasado';
$string['hub_topics_hint'] = 'Pulsa un tema para ver todas las clases en las que aparece.';
$string['hub_topic_link_aria'] = 'Ver las clases sobre {$a}';
$string['hub_tabs_aria'] = 'Contenido de la clase';
$string['hub_tab_drafts'] = '{$a} en borrador';
$string['practice_live_score'] = 'Aciertos: {$a}';
$string['practice_score'] = '{$a->correct} de {$a->total} correctas';
$string['practice_result_great'] = 'Excelente: dominas esta clase. Vuelve a repasarla en unos días para fijarla.';
$string['practice_result_good'] = 'Buen trabajo. Repasa las que has fallado y vuelve a intentarlo.';
$string['practice_result_low'] = 'Vuelve al resumen y a los puntos clave de esta clase y repite las que has fallado.';
$string['practice_review_wrong'] = 'Repasar falladas ({$a})';
$string['practice_retry_all'] = 'Repetir todas';
$string['practice_back_to_summary'] = 'Volver al resumen';
$string['practice_your_answer'] = 'Tu respuesta';
$string['practice_right_option'] = 'Respuesta correcta';
$string['practice_round_review'] = 'Repasando falladas';
$string['progress_summary'] = '{$a->watched} de {$a->total} clases vistas';
$string['recordings_filter_all'] = 'Todas';
$string['recordings_filter_pending'] = 'Pendientes ({$a})';
$string['recordings_pending_filter_aria'] = 'Filtrar por estado de visionado';
$string['recordings_pending_none'] = 'Has visto todas las clases. ¡Buen trabajo!';
$string['recordings_pagination_aria'] = 'Paginación de lecciones';
$string['hero_progress_title'] = 'Tu progreso';
$string['hero_recorded_count'] = '{$a} clases grabadas';
$string['hub_study_aside_aria'] = 'Estudia esta clase';
$string['hub_cta_practice_title'] = 'Ponte a prueba';
$string['hub_cta_practice_text'] = '{$a} preguntas tipo examen sobre esta clase.';
$string['hub_cta_practice_button'] = 'Empezar a practicar';
$string['hub_cta_materials_button'] = 'Ver materiales de la clase';
$string['hub_print_summary'] = 'Imprimir resumen';

// track: keypoints
$string['privacy:metadata:preference:keypoints'] = 'El estado de la lista de repaso de los puntos clave de cada grabación (una preferencia por grabación): qué puntos clave ha marcado el usuario como repasados.';

// track: hub
$string['hub_chapters_heading'] = 'Capítulos';
$string['hub_chapters_hint_seek'] = 'Pulsa uno para saltar a ese minuto.';
$string['hub_player_fallback_text'] = '¿No carga el vídeo?';
$string['hub_player_fallback_link'] = 'Abrir en Google Drive';
$string['hub_player_help_why'] = '¿Por qué pasa?';
$string['hub_opens_new_tab'] = 'se abre en una pestaña nueva';
$string['hub_tab_notes_meet'] = 'Notas de Meet';
$string['hub_notes_origin'] = 'Notas que Google Meet tomó automáticamente durante esta clase. Solo existen en las clases en las que se activó «Tomar notas», por eso esta pestaña no aparece en todas.';
$string['hub_resume_chapter'] = 'Seguir por el capítulo «{$a->title}» ({$a->time})';
$string['hub_resume_time'] = 'Seguir en {$a}';
$string['hub_resume_note'] = 'Es el último punto que abriste desde aquí.';

// track: ai
$string['ai_replace_confirm_title'] = '¿Sustituir el análisis actual?';
$string['ai_replace_confirm_button'] = 'Sustituir';
$string['ai_analyze_replace_confirm'] = 'Esto sustituirá el resumen, los puntos clave y los temas actuales por los que genere Gemini a partir de la transcripción, y se guardarán en ese momento. Los capítulos no cambian.';
$string['ai_regenerate_replace_confirm'] = 'Esto sustituirá el resumen, los puntos clave, los temas y los capítulos actuales por un análisis nuevo de la grabación.';
$string['ai_replace_manual_warning'] = 'Este análisis se editó a mano: perderás esos cambios.';
$string['question_bulk_actions'] = 'Acciones con las preguntas seleccionadas';
$string['question_select_all'] = 'Seleccionar todas';
$string['question_deselect_all'] = 'Deseleccionar todas';
$string['question_bulk_publish_count'] = 'Publicar seleccionadas ({$a})';
$string['question_publish_recording'] = 'Publicar todas las de esta clase';
$string['question_publish_recording_count'] = 'Publicar todas las de esta clase ({$a})';
$string['question_publish_recording_confirm'] = 'Se publicarán las {$a} preguntas en borrador de esta clase y los alumnos las verán en la práctica.';
$string['question_publishing'] = 'Publicando…';
$string['question_published_count'] = 'Se han publicado {$a} preguntas.';
$string['question_publish_batch_failed'] = 'No se ha publicado ninguna pregunta: el lote se publica entero o no se publica. Corrige la pregunta indicada y vuelve a intentarlo.';
$string['question_publish_error'] = 'No se han podido publicar las preguntas.';
$string['question_publish_activity'] = 'Publicar todas las preguntas en borrador de la actividad';
$string['question_publish_activity_count'] = 'Publicar todos los borradores de la actividad ({$a})';
$string['question_publish_activity_confirm'] = 'Se publicarán {$a} preguntas en borrador de todas las clases de esta actividad y los alumnos las verán en la práctica. Cada clase se publica entera o no se publica: si una de sus preguntas no pasa la revisión automática, esa clase se queda en borrador.';
$string['question_publish_activity_partial'] = 'Se han publicado {$a} preguntas. Estas clases se han quedado en borrador:';
$string['question_publish_activity_none'] = 'No hay preguntas en borrador en esta actividad.';
$string['question_publish_recording_failed'] = '{$a} preguntas sin publicar en';
$string['question_reload'] = 'Actualizar la página';
$string['question_answer_correct'] = 'Correcta';
$string['ai_queued_since'] = 'En cola desde las {$a}';

// track: list
$string['progress_count_started'] = '{$a} empezadas';
$string['progress_count_started_one'] = '{$a} empezada';
$string['progress_count_watched'] = '{$a} vistas';
$string['progress_count_watched_one'] = '{$a} vista';
$string['progress_summary_detail'] = '{$a->watched} · {$a->started} de {$a->total} clases';
$string['progress_summary_watchedonly'] = '{$a->watched} de {$a->total} clases';
$string['list_action_aipanel'] = 'Ver o generar análisis IA';
$string['list_action_editai'] = 'Editar análisis IA';
$string['list_action_rename'] = 'Renombrar';
$string['list_action_trash'] = 'Mover a la papelera';
$string['list_actions'] = 'Acciones';
$string['list_actions_aria'] = 'Acciones de «{$a}»';
$string['list_teacherstats_completed'] = 'Vista completa: {$a}';
$string['list_teacherstats_none'] = 'Ningún alumno la ha abierto';
$string['list_teacherstats_opened'] = '{$a} alumnos la han abierto';
$string['list_teacherstats_opened_one'] = '{$a} alumno la ha abierto';
$string['recordings_filters'] = 'Filtros';
$string['recordings_filters_active'] = 'Filtros activos: {$a}';
$string['recordings_no_query_results'] = 'No hay clases que coincidan con «{$a}».';
$string['recordings_query_results'] = 'Clases que contienen «{$a->query}»: {$a->total} (en el título, el resumen, los temas, las notas o la transcripción)';
$string['recordings_query_results_student'] = 'Clases que contienen «{$a->query}»: {$a->total} (en el título, el resumen o los temas)';

// track: analytics.
$string['googlemeet:viewreports'] = 'Ver el informe de visionado y práctica';
$string['privacy:metadata:googlemeet_practice_attempts'] = 'Respuestas de cada usuario en las preguntas de práctica.';
$string['privacy:metadata:googlemeet_practice_attempts:recordingid'] = 'La grabación a la que pertenece la pregunta.';
$string['privacy:metadata:googlemeet_practice_attempts:questionid'] = 'La pregunta respondida.';
$string['privacy:metadata:googlemeet_practice_attempts:userid'] = 'El usuario que respondió.';
$string['privacy:metadata:googlemeet_practice_attempts:correct'] = 'Si la respuesta fue correcta.';
$string['privacy:metadata:googlemeet_practice_attempts:timecreated'] = 'Cuándo se respondió.';
$string['privacy:practiceattempts'] = 'Respuestas de práctica';
$string['practice_page_title'] = 'Práctica';
$string['practice_back_activity'] = 'Volver a las clases';
$string['practice_back_landing'] = 'Volver a práctica';
$string['practice_failed_button'] = 'Repasar mis falladas ({$a})';
$string['practice_failed_title'] = 'Repasar mis falladas';
$string['practice_failed_text'] = 'Tienes {$a} preguntas cuya última respuesta fue incorrecta, de todas las clases.';
$string['practice_failed_start'] = 'Empezar repaso';
$string['practice_failed_none'] = 'Nada que repasar: no tienes preguntas cuya última respuesta fuera incorrecta.';
$string['practice_topic_title'] = 'Practicar por tema';
$string['practice_topic_text'] = 'Preguntas de todas las clases que tratan el tema.';
$string['practice_topic_none'] = 'Todavía no hay temas con preguntas publicadas.';
$string['practice_topic_meta'] = 'Clases: {$a->recordings} · Preguntas: {$a->questions}';
$string['practice_topic_button'] = 'Practicar por tema';
$string['practice_topic_session_title'] = 'Tema: {$a}';
$string['practice_session_from'] = 'De la clase: {$a}';
$string['practice_session_empty'] = 'Ahora mismo no hay preguntas para esta práctica.';
$string['practice_session_result_great'] = 'Excelente. Vuelve en unos días para afianzarlo.';
$string['practice_session_result_low'] = 'Vuelve a las clases de las que salen estas preguntas e inténtalo de nuevo.';
$string['report_title'] = 'Informe de visionado';
$string['report_download'] = 'Descargar el informe';
$string['report_filter_group'] = 'Grupo';
$string['report_filter_inactive'] = 'Solo alumnos sin actividad en {$a} días';
$string['report_filter_apply'] = 'Filtrar';
$string['report_stat_students'] = 'alumnos';
$string['report_stat_recordings'] = 'clases';
$string['report_stat_avg'] = 'clases completadas (media)';
$string['report_stat_inactive'] = 'sin actividad en {$a} días';
$string['report_no_recordings'] = 'Todavía no hay grabaciones.';
$string['report_no_students'] = 'Ningún alumno coincide con los filtros.';
$string['report_col_completed'] = 'Completadas';
$string['report_col_lastaccess'] = 'Última actividad';
$string['report_badge_inactive'] = 'Inactivo';
$string['report_rec_completed'] = '{$a->n} de {$a->total} completada';
$string['report_cell_title'] = '{$a->pct} % · última actividad: {$a->date}';
$string['report_failed_title'] = 'Preguntas más falladas';
$string['report_failed_none'] = 'Todavía no hay respuestas incorrectas registradas.';
$string['report_failed_detail'] = '{$a->wrong} fallos de {$a->attempts} respuestas · {$a->users} alumnos';
$string['report_question_deleted'] = '(pregunta eliminada)';

// Hub teacher questions panel: practice stats per question.
$string['question_practice_stats'] = 'Práctica: {$a->pct}% de aciertos ({$a->attempts} respuestas de {$a->users} alumnos)';

// track: w2-data
$string['recordings_trash_purgeon'] = 'Se eliminará el {$a}';
$string['recordings_trash_purgesoon'] = 'Se eliminará en breve';
$string['trash_purge_dateformat'] = '%d/%m';
$string['trashretentiondays'] = 'Días en la papelera';
$string['trashretentiondays_desc'] = 'Las grabaciones que un profesor haya enviado a mano a la papelera y que permanezcan en ella más de este número de días se eliminan definitivamente, junto con su análisis IA, progreso de visionado, intentos de práctica, materiales y preguntas de práctica (las preguntas usadas en otro sitio, p. ej. en un cuestionario, se ocultan en lugar de borrarse). Las grabaciones que la sincronización con Drive envió a la papelera porque ya no estaban en Google Drive nunca se eliminan automáticamente. 0 = no eliminar nunca automáticamente.';
$string['task_purge_trash'] = 'Vaciar las grabaciones caducadas de la papelera';
$string['reset_userdata'] = 'Eliminar progreso de visionado, intentos de práctica y suscripciones';
$string['reset_userdata_help'] = 'Elimina el progreso de visionado de los alumnos, sus respuestas de práctica, el estado de "Continuar en" y de la lista de puntos clave, las suscripciones a nuevas grabaciones y la asistencia leída de Google Meet de todas las actividades Google Meet del curso. Las grabaciones, los resúmenes IA y las preguntas de práctica se conservan.';
$string['index_nextsession'] = 'Próxima sesión';
$string['index_nextsession_none'] = 'Sin sesiones programadas';
$string['index_nextsession_live'] = 'En directo ahora';
$string['index_recordings'] = 'Grabaciones';
$string['index_myprogress'] = 'Mi progreso';
$string['index_myprogress_value'] = '{$a->watched} de {$a->total} vistas ({$a->pct} %)';

// track: w2-notify
$string['addtocalendar'] = 'Añadir a mi calendario:';
$string['addtocalendar_google'] = 'Google Calendar (próxima clase)';
$string['addtocalendar_ics'] = 'Descargar .ics (todas las próximas clases)';
$string['autosync_authalert_action_api'] = 'Habilita la API de Google Drive/Calendar en Google Cloud Console';
$string['autosync_authalert_action_token'] = 'Vuelve a vincular la cuenta de Google desde una actividad de Google Meet';
$string['autosync_authalert_body'] = 'La sincronización automática de Google Meet está bloqueada.

Motivo: {$a->reason}
Cuenta afectada: {$a->account}
Acción requerida: {$a->action}';
$string['autosync_authalert_subject'] = '[googlemeet] Sincronización automática bloqueada: {$a->reason}';
$string['autosyncfailed_body'] = 'La sincronización automática no ha encontrado en Google Drive la grabación de la sesión del {$a->date} en «{$a->name}» ({$a->course}) tras {$a->attempts} intentos y ha dejado de intentarlo.

Comprueba que la sesión se grabó y que la grabación está en el Google Drive del organizador; después sincroniza las grabaciones manualmente desde la actividad:
{$a->url}';
$string['autosyncfailed_subject'] = 'No se ha encontrado la grabación de «{$a->name}» ({$a->date})';
$string['calendar_ics_activity'] = 'Página de la actividad: {$a}';
$string['calendar_ics_join'] = 'Entrar a la clase: {$a}';
$string['calendar_ics_name'] = '{$a->name} ({$a->course})';
$string['messageprovider:autosyncfailed'] = 'Google Meet: grabación no encontrada tras la sincronización automática';
$string['notifyhoursbefore'] = 'Recordatorio anticipado';
$string['notifyhoursbefore_desc'] = 'Valor por defecto para las nuevas actividades: enviar un segundo recordatorio estas horas antes de cada sesión, además del de «Minutos antes». «Desactivado» lo anula.';
$string['notifyhoursbefore_help'] = 'Envía un segundo recordatorio estas horas antes de cada sesión (por ejemplo, el día anterior), además del que se envía «Minutos antes». Cada recordatorio se envía una sola vez por alumno y sesión. Requiere «Enviar notificación a estudiantes».';
$string['notifyhoursbefore_off'] = 'Desactivado';
$string['privacy:metadata:googlemeet_notify_done:kind'] = 'Qué recordatorio se envió (minutos u horas antes de la sesión)';
$string['recordingnotice_button_many'] = 'Ver las grabaciones';
$string['recordingnotice_button_one'] = 'Ver la grabación';
$string['recordingnotice_chapters'] = 'Capítulos';
$string['recordingnotice_closing'] = '¡A repasar! Revisar las clases es una de las mejores formas de afianzar lo aprendido.';
$string['recordingnotice_greeting'] = 'Hola {$a},';
$string['recordingnotice_greeting_noname'] = 'Hola,';
$string['recordingnotice_intro_many'] = 'Ya tienes disponibles {$a->count} nuevas grabaciones en «{$a->name}».';
$string['recordingnotice_intro_one'] = 'Ya tienes disponible una nueva grabación en «{$a}».';
$string['recordingnotice_title_many'] = '{$a} nuevas grabaciones disponibles';
$string['recordingnotice_title_one'] = 'Nueva grabación disponible';
$string['reminder_subject_hours'] = 'Próxima clase en directo: {$a->name} - {$a->date} {$a->start}-{$a->end} ({$a->timezone})';
$string['reminder_subject_minutes'] = 'Empieza en breve: {$a->name} - {$a->date} {$a->start}-{$a->end} ({$a->timezone})';

// track: w2-aireview
// IA-04: revisión docente del contenido IA antes de que lo vean los alumnos.
$string['requireaireview'] = 'Revisar los resúmenes IA antes de que los vean los alumnos';
$string['requireaireview_desc'] = 'Si está activado, un análisis IA nuevo o regenerado (resumen, puntos clave, temas y capítulos) queda oculto para los alumnos hasta que un profesor lo publique desde la página de la clase. Editar el análisis a mano también lo publica. Los análisis que ya existían antes de este ajuste siguen visibles.';
$string['aireview_pending_title'] = 'Pendiente de revisión — los alumnos aún no lo ven';
$string['aireview_pending_hint'] = 'Revisa el resumen, los puntos clave, los temas y los capítulos (por ejemplo, que no aparezcan datos personales de alumnos) y publícalos. Guardar una edición manual también los publica.';
$string['aireview_publish'] = 'Publicar resumen';
$string['aireview_publish_failed'] = 'No se ha podido publicar el resumen. Recarga la página e inténtalo de nuevo.';
$string['aireview_publish_all'] = 'Publicar todos los resúmenes revisables';
$string['aireview_publish_all_button'] = 'Publicar todos';
$string['aireview_publish_all_confirm'] = '{$a} resúmenes IA pasarán a ser visibles para los alumnos. ¿Los has revisado?';
$string['aireview_bulk_message'] = '{$a} resúmenes IA esperan tu revisión: los alumnos aún no los ven.';
$string['aireview_bulk_message_one'] = '1 resumen IA espera tu revisión: los alumnos aún no lo ven.';
$string['aireview_bulk_hint'] = 'Abre cada clase para revisarlo o publícalos todos a la vez si ya los has comprobado.';
$string['aireview_chip'] = 'Pendiente de revisión';
$string['privacy:metadata:googlemeet_ai_analysis:reviewedby'] = 'El profesor que publicó el contenido IA para los alumnos.';
$string['privacy:metadata:googlemeet_ai_analysis:timereviewed'] = 'Cuándo se publicó el contenido IA para los alumnos.';
$string['privacy:aireviews'] = 'Resúmenes IA publicados';
// IA-03: seguridad de contenido de Gemini.
$string['aisafetythreshold'] = 'Umbral de seguridad de Gemini';
$string['aisafetythreshold_desc'] = 'Qué contenido se niega a procesar Gemini. Las transcripciones de clases de materias como derecho, sanidad o seguridad contienen a menudo palabras que los niveles más estrictos bloquean por error.';
$string['aisafetythreshold_high'] = 'Bloquear solo contenido dañino con probabilidad alta (recomendado)';
$string['aisafetythreshold_medium'] = 'Bloquear probabilidad media y alta';
$string['aisafetythreshold_low'] = 'Bloquear probabilidad baja, media y alta (más estricto)';
$string['aisafetythreshold_none'] = 'No bloquear (sujeto a la política de Google)';
$string['ai_error_safety'] = 'Gemini ha bloqueado este análisis con sus filtros de seguridad de contenido (ha considerado el contenido sensible). Revisa la transcripción, o baja el umbral de seguridad en la configuración del plugin, y regenéralo.';
// F-8: análisis atascados.
$string['aistuckminutes'] = 'Análisis atascado tras (minutos)';
$string['aistuckminutes_desc'] = 'Un análisis IA que sigue «en curso» pasado este tiempo se muestra al profesor como atascado (con botón de reintento) y la tarea programada lo marca como fallido. Mínimo 45.';
$string['ai_status_stuck'] = 'El análisis parece atascado: lleva más de {$a} minutos «en curso». Puedes reintentarlo.';
$string['ai_status_stuck_panel'] = 'El análisis parece atascado (lleva demasiado tiempo en curso). Pulsa «Regenerar» para reintentarlo.';
$string['ai_status_chip_stuck'] = 'Análisis atascado';
$string['ai_stuck_retry'] = 'Reintentar análisis';
$string['ai_error_stuck'] = 'El análisis se quedó atascado «en curso» más de {$a} minutos y se ha detenido. Se reintentará automáticamente; también puedes regenerarlo.';

// track: w2-calsync
$string['adminstatus'] = 'Estado de sincronización de Google Meet';
$string['adminstatus_autosync'] = 'Autosincronización con fallos o abandonada (últimos {$a} días)';
$string['adminstatus_autosynchours'] = 'Autosincronización (horas tras la sesión)';
$string['adminstatus_calendar'] = 'Actualizaciones de Google Calendar fallidas (últimos {$a} días)';
$string['adminstatus_col_activity'] = 'Actividad';
$string['adminstatus_col_creator'] = 'Organizador de la sala';
$string['adminstatus_col_lastsync'] = 'Última sincronización';
$string['adminstatus_deleted'] = 'Actividad eliminada';
$string['adminstatus_exhausted'] = 'Sesiones abandonadas';
$string['adminstatus_failedruns'] = 'Ejecuciones fallidas';
$string['adminstatus_intro'] = 'Trabajo en segundo plano con Google de todas las actividades Google Meet: sincronización automática de grabaciones, análisis IA y actualizaciones de Google Calendar. Los fallos se conservan {$a} días.';
$string['adminstatus_kind_caldelete'] = 'Borrar evento';
$string['adminstatus_kind_calupdate'] = 'Actualizar evento';
$string['adminstatus_lastauto'] = 'Última autosincronización';
$string['adminstatus_lastfailure'] = 'Último fallo';
$string['adminstatus_lastmanual'] = 'Última sincronización manual';
$string['adminstatus_lastsyncs'] = 'Última sincronización por actividad (las más antiguas primero)';
$string['adminstatus_link'] = 'Abrir la página de estado de sincronización (fallos de autosincronización, análisis IA atascados, última sincronización por actividad)';
$string['adminstatus_none'] = 'Nada que destacar.';
$string['adminstatus_operation'] = 'Operación';
$string['adminstatus_recording'] = 'Grabación';
$string['adminstatus_retries'] = 'Reintentos';
$string['adminstatus_retrying'] = 'Sesiones pendientes de reintento';
$string['adminstatus_since'] = 'Desde';
$string['adminstatus_status_error'] = 'Error';
$string['adminstatus_status_exhausted'] = 'Abandonada';
$string['adminstatus_status_queued'] = 'En cola';
$string['adminstatus_status_retry'] = 'Aún nada, se reintentará';
$string['adminstatus_status_running'] = 'En curso';
$string['adminstatus_status_success'] = 'Correcta';
$string['adminstatus_stuckai'] = 'Análisis IA que parecen atascados';
$string['adminstatus_truncated'] = 'Solo se muestran las primeras {$a} actividades.';
$string['calsync_failed_body_delete'] = 'La actividad «{$a->name}» se eliminó en Moodle, pero no se pudo borrar su evento de Google Calendar: {$a->reason}

Borra el evento a mano en Google Calendar si ya no lo necesitas.';
$string['calsync_failed_body_update'] = 'Los cambios de «{$a->name}» se guardaron en Moodle, pero no se pudo actualizar su evento de Google Calendar: {$a->reason}

Revisa el evento en Google Calendar (nombre, fecha, horario y repetición) o vuelve a guardar la actividad cuando se resuelva el problema.';
$string['calsync_failed_subject_delete'] = 'No se borró el evento de Google Calendar de «{$a->name}»';
$string['calsync_failed_subject_update'] = 'No se actualizó el evento de Google Calendar de «{$a->name}»';
$string['calsync_reason_nocreator'] = 'ningún usuario activo de Moodle tiene el email de la cuenta de Google que creó la sala ({$a}).';
$string['calsync_reason_notlinked'] = 'la cuenta que creó la sala ({$a}) no está vinculada a Google en Moodle o su acceso ha caducado.';
$string['calsync_reason_shared'] = 'otra actividad (una copia) usa el mismo evento de Google; se ha dejado sin cambios.';
$string['sync_reload'] = 'Recargar para ver los cambios';
$string['sync_status_notlinked'] = 'Tu cuenta de Google no está vinculada (o su acceso ha caducado). Vuelve a vincularla y reinténtalo.';
$string['sync_status_nouser'] = 'El usuario que pidió la sincronización ya no existe.';
$string['sync_status_queued'] = 'Sincronización en cola. Empezará en segundo plano en unos instantes; puedes seguir trabajando.';
$string['sync_status_requesting'] = 'Solicitando la sincronización…';
$string['sync_status_running'] = 'Sincronizando con Google Drive…';
$string['sync_status_stale'] = 'La sincronización anterior no terminó (la tarea en segundo plano no se ejecutó). Puedes volver a pedirla.';
$string['task_calendar_delete_event'] = 'Borrar el evento de Google Calendar de una actividad Google Meet eliminada';
$string['task_calendar_update_event'] = 'Actualizar el evento de Google Calendar de una actividad Google Meet editada';
$string['task_sync_recordings'] = 'Sincronizar grabaciones de Google Meet a petición de un profesor';

// track: w2-completion
// ANA-01: custom completion rules.
$string['completionrecordings'] = 'Ver al menos este número de clases';
$string['completionrecordings_help'] = 'La actividad se completa cuando el alumno ha visto al menos este número de clases grabadas. Solo cuentan las clases visibles que no están en la papelera.

Con el reproductor de Google Drive el progreso es aproximado: una clase cuenta como vista tras pasar suficiente tiempo con la página de la clase abierta o cuando el alumno la marca como vista.';
$string['completionwatchpercent'] = 'Marcar como vistas al menos este % de las grabaciones visibles';
$string['completionwatchpercent_help'] = 'La actividad se completa cuando el alumno ha visto al menos este porcentaje de las clases grabadas visibles para los alumnos. Si se añaden clases nuevas, el porcentaje se recalcula la próxima vez que el alumno avance.

Con el reproductor de Google Drive el progreso es aproximado: una clase cuenta como vista tras pasar suficiente tiempo con la página de la clase abierta o cuando el alumno la marca como vista.';
$string['completionpractice'] = 'Responder al menos este número de preguntas de práctica';
$string['completionpractice_help'] = 'La actividad se completa cuando el alumno ha respondido al menos este número de preguntas de práctica distintas de las clases, acierte o falle.';
$string['completiondetail:recordings'] = 'Ver {$a} clases';
$string['completiondetail:watchpercent'] = 'Ver el {$a} % de las clases';
$string['completiondetail:practice'] = 'Responder {$a} preguntas de práctica';
$string['completionrule_range'] = 'Introduce un número entero entre 1 y {$a}.';
// ANA-02: room entry event.
$string['eventroomentered'] = 'Entrada a la sala en directo';
$string['roomunavailable'] = 'La sala de la clase en directo no está disponible. Pide a tu profesor que revise el enlace de la sala.';
// ANA-03: real attendance from the Google Meet REST API.
$string['attendance_heading'] = 'Asistencia real (Google Meet)';
$string['attendance_heading_desc'] = 'Lee quién se conectó a cada sesión en directo desde la API REST de Google Meet cuando termina la sesión. La API solo devuelve las reuniones organizadas por la cuenta de Google vinculada en la actividad y da nombres visibles e identificadores de Google, no correos: los participantes se casan con los alumnos por nombre y el profesor puede vincular a mano el resto. La aplicación OAuth debe poder usar el ámbito meetings.space.readonly (ámbito sensible que Google puede exigir verificar).';
$string['attendanceenabled'] = 'Activar la asistencia real';
$string['attendanceenabled_desc'] = 'Desactivado por defecto. Al activarlo también se pide a Google acceso de lectura a los datos de las reuniones de Meet, por lo que los profesores que organizan las reuniones tienen que desvincular y volver a vincular su cuenta de Google. Además, cada actividad debe activarlo.';
$string['attendance_header'] = 'Asistencia';
$string['attendance_activity'] = 'Leer la asistencia real desde Google Meet';
$string['attendance_activity_help'] = 'Tras cada sesión se lee de Google Meet la lista de participantes (quién entró, cuándo y cuánto tiempo estuvo) y se casa con los alumnos matriculados. Quien entra con otra cuenta de Google o sin cuenta aparece aparte para que puedas vincularlo.';
$string['attendance_activity_relink'] = 'Tras activar esta opción en el sitio, la cuenta de Google que organiza las reuniones tiene que volver a vincularse para conceder acceso de lectura a la asistencia de Meet.';
$string['attendance_title'] = 'Asistencia';
$string['attendance_intro'] = 'Quién se conectó a cada sesión en directo, leído de Google Meet al terminar la sesión. La duración suma todas las veces que cada persona estuvo en la sala.';
$string['attendance_site_disabled'] = 'La asistencia real está desactivada en este sitio.';
$string['attendance_activity_disabled'] = 'La asistencia no está activada en esta actividad. <a href="{$a}">Actívala en los ajustes de la actividad</a>.';
$string['attendance_relink_notice'] = 'Para leer la asistencia real, vuelve a vincular tu cuenta de Google para que conceda acceso a los datos de asistencia de Meet: <a href="{$a}">desvincula la cuenta de Google</a> y vuelve a iniciar sesión.';
$string['attendance_relink_done'] = 'Se ha desvinculado la cuenta de Google. Vuelve a iniciar sesión para conceder acceso a la asistencia de Meet.';
$string['attendance_login_needed'] = 'Inicia sesión con la cuenta de Google que organiza las reuniones para leer su asistencia.';
$string['attendance_no_sessions'] = 'Todavía no hay sesiones pasadas.';
$string['attendance_sessions'] = 'Sesiones';
$string['attendance_session_heading'] = 'Sesión del {$a}';
$string['attendance_counts'] = '{$a->matched} identificados de {$a->total}';
$string['attendance_refetch'] = 'Volver a leer la asistencia';
$string['attendance_refetch_queued'] = 'La asistencia se volverá a leer en los próximos minutos.';
$string['attendance_download'] = 'Descargar la asistencia';
$string['attendance_link'] = 'Vincular';
$string['attendance_link_choose'] = 'Elige un alumno…';
$string['attendance_link_label'] = 'Alumno para el participante {$a}';
$string['attendance_linked'] = 'Participante vinculado. La misma cuenta de Google se reconocerá automáticamente en las próximas sesiones.';
$string['attendance_link_duplicate'] = 'Ese alumno ya aparece en esta sesión.';
$string['attendance_col_session'] = 'Sesión';
$string['attendance_col_status'] = 'Estado';
$string['attendance_col_participants'] = 'Participantes';
$string['attendance_col_student'] = 'Alumno';
$string['attendance_col_meetname'] = 'Nombre en Meet';
$string['attendance_col_joined'] = 'Entrada';
$string['attendance_col_left'] = 'Salida';
$string['attendance_col_minutes'] = 'Minutos';
$string['attendance_col_sessions'] = 'Conexiones';
$string['attendance_kind_present'] = 'Asistió';
$string['attendance_kind_unmatched'] = 'Sin identificar';
$string['attendance_kind_absent'] = 'No asistió';
$string['attendance_matchedby_email'] = 'por correo';
$string['attendance_matchedby_googleuser'] = 'por cuenta de Google';
$string['attendance_matchedby_name'] = 'por nombre';
$string['attendance_matchedby_manual'] = 'vinculado a mano';
$string['attendance_status_none'] = 'Sin leer';
$string['attendance_status_pending'] = 'Pendiente de leer';
$string['attendance_status_done'] = 'Leída';
$string['attendance_status_nodata'] = 'Google no devolvió ninguna reunión para esta sesión';
$string['attendance_status_scope'] = 'El organizador tiene que volver a vincular Google';
$string['attendance_status_error'] = 'Error al leer la asistencia';
$string['fetch_attendance_task'] = 'Leer la asistencia real desde Google Meet';
$string['privacy:attendance'] = 'Asistencia';
$string['privacy:metadata:googlemeet_attendance'] = 'Participantes de cada sesión en directo, leídos de Google Meet.';
$string['privacy:metadata:googlemeet_attendance:userid'] = 'El usuario identificado.';
$string['privacy:metadata:googlemeet_attendance:email'] = 'El correo del participante, cuando Google lo facilita.';
$string['privacy:metadata:googlemeet_attendance:displayname'] = 'El nombre que se muestra en Google Meet.';
$string['privacy:metadata:googlemeet_attendance:googleuserid'] = 'El identificador de Google del participante con sesión iniciada.';
$string['privacy:metadata:googlemeet_attendance:timejoined'] = 'Cuándo entró por primera vez.';
$string['privacy:metadata:googlemeet_attendance:timeleft'] = 'Cuándo salió por última vez.';
$string['privacy:metadata:googlemeet_attendance:durationseconds'] = 'Tiempo total en la sesión.';
$string['privacy:metadata:googlemeet_meetapi'] = 'La asistencia se lee de la API REST de Google Meet con la cuenta del organizador: se envían a Google el código de la reunión y la franja horaria de la sesión, y se reciben de Google los nombres y los identificadores de Google de los participantes.';
$string['privacy:metadata:googlemeet_meetapi:displayname'] = 'Nombres e identificadores de Google de los participantes devueltos por Google Meet.';
$string['privacy:metadata:preference:meetscope'] = 'Cuándo vinculó el usuario Google con acceso a la asistencia de Meet.';
// UX-05: Moodle App.
$string['mobile_prev'] = 'Anterior';
$string['mobile_next'] = 'Siguiente';
$string['mobile_page_of'] = 'Página {$a->page} de {$a->pages}';
$string['mobile_open_drive'] = 'Ver en Google Drive';
$string['mobile_mark_watched'] = 'Marcar como vista';
$string['mobile_keypoints'] = 'Puntos clave';
$string['mobile_chapters'] = 'Capítulos';
$string['mobile_materials'] = 'Materiales';

// Integration 2.30.0 (wave 2 review fixes).
$string['aireview_publish_changed'] = 'Este resumen ha cambiado desde que abriste la página (ha terminado una nueva ejecución de la IA). La página se recargará para que revises el texto nuevo antes de publicarlo.';
$string['notifyhoursbefore_tooclose'] = 'El aviso anticipado debe enviarse antes que el aviso de «Minutos antes». Elige más horas o desactívalo.';
$string['attendance_unlink'] = 'Desvincular';
$string['attendance_unlink_title'] = 'Deshacer el emparejamiento de «{$a}» con este alumno';
$string['attendance_unlinked'] = 'El participante ya no está emparejado con ningún alumno y seguirá sin emparejar en las próximas lecturas.';
$string['attendance_matchedby_unlinked'] = 'desvinculado por un profesor';
$string['attendance_relink_organiser'] = 'La asistencia no se podrá leer hasta que el organizador de la sala ({$a}) vuelva a vincular su cuenta de Google desde esta actividad.';

// Classroom overview and course entry.
$string['classroom_next_class'] = 'Próxima clase';
$string['classroom_open'] = 'Ir al aula';
$string['classroom_browse_recordings'] = 'Ver grabaciones';
$string['classroom_hidden_count'] = '{$a} ocultas al alumnado';
$string['classroom_timezone'] = 'Horario: {$a}';
$string['classroom_recordings_after'] = 'Las grabaciones aparecerán aquí después de las clases.';
$string['classroom_subtitle'] = 'Sigue tus clases y repasa a tu ritmo.';
$string['classroom_information'] = 'Información adicional del aula';
$string['classroom_access_before'] = 'El acceso se abrirá 30 minutos antes de la clase';
$string['classroom_hidden_recording'] = 'Oculta al alumnado';
$string['classroom_recordings_title'] = 'Clases grabadas';
$string['classroom_recordings_pending'] = 'Tus clases, también para repasar';
$string['classroom_recordings_ready'] = 'Consulta las grabaciones y vuelve a los temas que quieras repasar.';
$string['classroom_dateformat'] = '%A, %d de %B';
$string['classroom_summary_available'] = 'Resumen disponible';
$string['classroom_filter_topic'] = 'Tema';
$string['classroom_schedule_hint'] = 'Consulta las próximas sesiones y sus horarios';
$string['classroom_information_hint'] = 'Indicaciones y enlaces del equipo docente';

// Recording hub presentation.
$string['hub_recorded_lesson'] = 'Clase grabada';
$string['hub_manage_lesson'] = 'Gestionar clase';
$string['hub_study_heading'] = 'Repaso de la clase';
$string['hub_study_kicker'] = 'Tu repaso, en un vistazo';
$string['hub_summary_heading'] = 'Lo que hemos trabajado';
$string['hub_keypoints_heading'] = 'Quédate con estas ideas';

$string['chapter_seek_play'] = 'Momento seleccionado: {$a}. Si el vídeo no comienza automáticamente, pulsa ▶ para reproducir desde ese punto.';
