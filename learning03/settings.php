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
 * Version metadata for the filter_learning03 plugin.
 *
 * @package   filter_learning03
 * @copyright 2026, ahmed a.a.beleihi <[EMAIL_ADDRESS]>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('filter_learning03_settings', new lang_string('pluginname', 'filter_learning03'));
    // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedIf
    if ($ADMIN->fulltree) {


        // Text 1: Text to search for
        $settings->add(new admin_setting_configtext(
            'filter_learning03/text1',
            get_string('text1', 'filter_learning03'),
            get_string('text1_desc', 'filter_learning03'),
            get_string('text1_default', 'filter_learning03'),
            PARAM_TEXT
        ));

        // Text 1 modified: Text to replace with
        $settings->add(new admin_setting_configtext(
            'filter_learning03/modifiedtext1',
            get_string('modifiedtext1', 'filter_learning03'),
            get_string('modifiedtext1_desc', 'filter_learning03'),
            get_string('modifiedtext1_default', 'filter_learning03'),
            PARAM_TEXT
        ));        // Text 2: Text to search for
        $settings->add(new admin_setting_configtext(
            'filter_learning03/text2',
            get_string('text2', 'filter_learning03'),
            get_string('text2_desc', 'filter_learning03'),
            get_string('text2_default', 'filter_learning03'),
            PARAM_TEXT
        ));

        // Text 2 modified: Text to replace with
        $settings->add(new admin_setting_configtext(
            'filter_learning03/modifiedtext2',
            get_string('modifiedtext2', 'filter_learning03'),
            get_string('modifiedtext2_desc', 'filter_learning03'),
            get_string('modifiedtext2_default', 'filter_learning03'),
            PARAM_TEXT
        ));

        $settings->add(new admin_setting_configmulticheckbox(
            'filter_learning03/formats',
            get_string('settingformats', 'filter_learning03'),
            get_string('settingformats_desc', 'filter_learning03'),
            array(FORMAT_HTML => 1, FORMAT_PLAIN => 1),
            format_text_menu()
        ));
    }
}
