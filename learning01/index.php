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
 * Version metadata for the local_learning01 plugin.
 *
 * @package   local_learning01
 * @copyright 2026, Ahmed Abdelhamid <a.a.beleihi@gmail.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../../config.php');
global $USER, $PAGE, $OUTPUT;

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/learning01/index.php'));
$PAGE->set_pagelayout('standard');

$PAGE->set_title(get_string('pluginname', 'local_learning01'));
$PAGE->set_heading(get_string('pluginname', 'local_learning01'));


// // Link the page to the navigation
// $PAGE->navigation->add(get_string('pluginname', 'local_learning01'), $PAGE->url);
// // Make sure the primary nav nodes are loaded
// $PAGE->set_primary_active_tab('site_home');

$OUTPUT->header();
$username = fullname($USER);
$greetingobj = new \local_learning01\greetingsmessage();
$renderable = new \local_learning01\output\greetingrenderable($greetingobj, $username);
$renderer = $PAGE->get_renderer('local_learning01');
echo $renderer->render($renderable);

$OUTPUT->footer();
