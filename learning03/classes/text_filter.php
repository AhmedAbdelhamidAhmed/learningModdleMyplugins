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
 * @copyright 2026, ahmed a.a.be
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */



namespace filter_learning03;

// Make sure you're using the correct base class
class text_filter extends \core_filters\text_filter
{
    // To replace the word "Moodle" with "Uni-Learn" in the text.
    public function filter($text, array $options = [])
    {
        // 1. Check if this format is enabled in settings
        $format = $options['originalformat'] ?? FORMAT_HTML;
        $enabledFormats = get_config('filter_learning03', 'formats');

        // Skip if this format is not enabled
        if (!isset($enabledFormats[$format]) || !$enabledFormats[$format]) {
            return $text;
        }
        // Get values
        $text1config = get_config('filter_learning03', 'text1');
        $text2config = get_config('filter_learning03', 'text2');

        // Get defaults from language
        $text1default = get_string('text1_default', 'filter_learning03'); // 'Moodle'
        $text2default = get_string('text2_default', 'filter_learning03'); // 'ahmed'

        // Use config if not empty, otherwise use default
        $text1 = !empty($text1config) ? $text1config : $text1default;
        $text2 = !empty($text2config) ? $text2config : $text2default;

        // Replace text
        $text = str_replace($text1, $text2, $text);

        return $text;
    }
}