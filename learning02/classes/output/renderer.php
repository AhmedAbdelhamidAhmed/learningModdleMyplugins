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
use plugin_renderer_base;
defined('MOODLE_INTERNAL') || die();

class renderer extends plugin_renderer_base {
    public function render_messages_renderable(messages_renderable $messages) : string {
        $data = $messages->export_for_template($this);
        return $this->render_from_template('local_learning02/messages_display', $data);
    }
}
