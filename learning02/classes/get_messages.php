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

namespace local_learning02;

defined('MOODLE_INTERNAL') || die();

class get_messages {
    public function get_messages($context) {
        global $DB;

    $userfields = \core_user\fields::for_name()->with_identity($context);
    $userfieldssql = $userfields->get_sql('u');

    // FIXED SQL - added joins
    $sql = "SELECT m.id, m.message, m.timecreated, m.userid 
               {$userfieldssql->selects}
        FROM {allmessages} m
        JOIN {user} u ON u.id = m.userid
        {$userfieldssql->joins}
        ORDER BY m.timecreated DESC";
    $messages = $DB->get_records_sql($sql, $userfieldssql->params);
    return $messages;
    }
}