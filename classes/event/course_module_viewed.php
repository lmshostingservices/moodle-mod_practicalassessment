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
 * AI Practical Assessment - Course module viewed event.
 *
 * @package    mod_practicalassessment
 * @copyright  2025 AI Grader <support@lmshostingservices.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_practicalassessment\event;

/**
 * Course module viewed.
 *
 * @package    mod_practicalassessment
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_module_viewed extends \core\event\course_module_viewed {
    /**
     * Init.
     */
    protected function init() {
        $this->data['crud'] = 'r';
        $this->data['edulevel'] = self::LEVEL_PARTICIPATING;
        $this->data['objecttable'] = 'practicalassessment';
    }

    /**
     * Get name.
     */
    public static function get_name() {
        return get_string('eventcourse_module_viewed', 'practicalassessment');
    }

    /**
     * Get description.
     */
    public function get_description() {
        return "The user with id '{$this->userid}' viewed the practical assessment with id '{$this->objectid}'.";
    }

    /**
     * Get url.
     */
    public function get_url() {
        return new \moodle_url('/mod/practicalassessment/view.php', ['id' => $this->contextinstanceid]);
    }
}
