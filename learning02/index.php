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
 * Version metadata for the local_learning02 plugin.
 *
 * @package   local_learning02
 * @copyright 2026, author_fullname <author_link>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

//
require_once('../../config.php');
require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_pagelayout('standard');
$PAGE->set_url(new moodle_url('/local/learning02/index.php'));

$PAGE->set_title(get_string('pluginname', 'local_learning02'));
$PAGE->set_heading(get_string('pluginname', 'local_learning02'));

// --- الجزء الأول: معالجة البيانات (يجب أن يكون قبل header) ---
#throw ane exception in case user is guest
if (isguestuser()) {
    throw new moodle_exception('nopermission', 'local_learning02');
}



// Check if the user has at least one of the capabilities
$caps = [
    'local/learning02:viewmessages',
    'local/learning02:addmessages',
    'local/learning02:deletemessages'
];

if (!has_any_capability($caps, $context)) {
    throw new moodle_exception('nopermissions', 'error', '', null, 'You do not have any required permissions.');
}



// Check if the user has each capability
$allowviewmessages = has_capability('local/learning02:viewmessages', $context);
$allowaddmessages = has_capability('local/learning02:addmessages', $context);
$allowdeletemessages = has_capability('local/learning02:deletemessages', $context);



if($allowaddmessages){
    $messageform = new \local_learning02\form\messageform();
}

// 1. معالجة الإدخال (يجب أن تكون قبل الـ Header للسماح بالـ redirect إذا لزم الأمر)
if($allowaddmessages && $data = $messageform->get_data()) {
    $handler = new \local_learning02\insertmessage();
    $handler->insert_message($data->messagecontent);
    
    // ممارسة فضلى: إعادة التوجيه لنفس الصفحة بعد الإرسال لمنع تكرار الإرسال عند تحديث الصفحة (Refresh)
    redirect($PAGE->url);
}
// 2. تجهيز البيانات للعرض
if($allowviewmessages){
    $messageobj = new \local_learning02\get_messages();
    $renderable = new \local_learning02\output\messages_renderable($messageobj, $context);
    $renderer = $PAGE->get_renderer('local_learning02');
}


// --- الجزء الثاني: بدء الإخراج (Output) ---
if ($action == 'del' && $allowdeletemessages) {
    require_sesskey();
    
        $id = required_param('id', PARAM_INT);
        if ($USER->id == $DB->get_record('allmessages', ['id' => $id])->userid) {
            $DB->delete_records('allmessages', ['id' => $id]);
            redirect($PAGE->url);

        } else {
            \core\notification::error('You are not authorized to delete messages!');
        }
    }

echo $OUTPUT->header();

// عرض النموذج
// check allow to add befor showing form
if($allowaddmessages){
    $messageform->display();
}




// عرض الرسائل باستخدام الـ Renderer
if($allowviewmessages){
    echo $renderer->render($renderable);
}

echo $OUTPUT->footer();