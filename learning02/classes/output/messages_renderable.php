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
 * @copyright 2026, Ahmed Abdelhamid <a.a.beleihi@gmail.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


namespace local_learning02\output;
defined('MOODLE_INTERNAL') || die();

use renderable;
use templatable;
use renderer_base;


class messages_renderable implements renderable, templatable {
	protected $message;
    public function __construct($messages, $context) {
        $this->messages = $messages->get_messages($context);
    }

    public function export_for_template(renderer_base $output) {
    return (object) [
        'messagesarea' => [
            'messages' => array_values($this->messages)
        ],
    ];
    }
}


