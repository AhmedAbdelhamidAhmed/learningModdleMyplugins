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
 * Version metadata for the repository_pluginname plugin.
 *
 * @package   repository_pluginname
 * @copyright 2026, author_fullname <author_link>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


require_once('../../config.php');

require_login();
global $DB;
global $USER;
global $PAGE;
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_pagelayout('standard');
$PAGE->set_url(new moodle_url('/local/learning02/messages.php'));

$PAGE->set_title(get_string('pluginname', 'local_learning02'));
$PAGE->set_heading(get_string('pluginname', 'local_learning02'));




echo $OUTPUT->header();
$messageform = new \local_learning02\form\messageform();

$messageform->display();

// insert new message
if ($data = $messageform->get_data()) {
    $messagecontent = required_param('messagecontent', PARAM_TEXT);
    $record = [
        'messagecontent' => $messagecontent,
        'userid' => $USER->id,
        'timecreated' => time(),
    ];
    $DB->insert_record('allmessages', $record);

}

echo $OUTPUT->footer();
