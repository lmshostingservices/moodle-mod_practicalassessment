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
 * mod_practicalassessment file.
 *
 * @package    mod_practicalassessment
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/practicalassessment/backup/moodle2/backup_practicalassessment_stepslib.php');

/**
 * Backup practicalassessment activity task.
 *
 * @package    mod_practicalassessment
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class backup_practicalassessment_activity_task extends backup_activity_task {
    /**
     * Define my settings.
     */
    protected function define_my_settings() {
    }

    /**
     * Define my steps.
     */
    protected function define_my_steps() {
        $this->add_step(new backup_practicalassessment_activity_structure_step(
            'practicalassessment_structure',
            'practicalassessment.xml'
        ));
    }

    /**
     * Encode content links.
     *
     * @param mixed $content
     */
    public static function encode_content_links($content) {
        global $CFG;
        $base = preg_quote($CFG->wwwroot, '/');
        $search = '/(' . $base . '\/mod\/practicalassessment\/view.php\?id=)([0-9]+)/';
        $content = preg_replace($search, '$@PRACTICALASSESSMENTVIEWBYID*$2@$', $content);
        $search = '/(' . $base . '\/mod\/practicalassessment\/index.php\?id=)([0-9]+)/';
        $content = preg_replace($search, '$@PRACTICALASSESSMENTINDEX*$2@$', $content);
        return $content;
    }
}
