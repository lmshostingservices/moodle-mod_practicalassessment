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
 * AI Practical Assessment - Grading helper.
 *
 * @package    mod_practicalassessment
 * @copyright  2025 AI Grader <support@lmshostingservices.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_practicalassessment;

/**
 * Grading.
 *
 * @package    mod_practicalassessment
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class grading {
    /**
     * Calculate auto grade.
     *
     * @param mixed $submission
     * @param mixed $assessment
     * @return float
     */
    public static function calculate_auto_grade($submission, $assessment): float {
        $skillscompleted = json_decode($submission->skills_completed, true) ?? [];
        $skillsjson = json_decode($assessment->skills_json, true) ?? [];

        if (empty($skillsjson)) {
            return 0;
        }

        $totalskills = count($skillsjson);
        $completedcount = count($skillscompleted);

        if ($totalskills === 0) {
            return 0;
        }

        return round(($completedcount / $totalskills) * 100, 2);
    }

    /**
     * Is supervisor verified.
     *
     * @param mixed $submissionid
     * @return bool
     */
    public static function is_supervisor_verified($submissionid): bool {
        global $DB;

        $supervisor = $DB->get_record('practicalassessment_supervisor', [
            'submissionid' => $submissionid,
        ]);

        return $supervisor && $supervisor->decision === 'approved';
    }

    /**
     * Get completion status.
     *
     * @param mixed $submission
     * @return string
     */
    public static function get_completion_status($submission): string {
        if (empty($submission)) {
            return 'notstarted';
        }

        return $submission->status ?? 'draft';
    }

    /**
     * Push to gradebook.
     *
     * @param mixed $assessment
     * @param mixed $submission
     */
    public static function push_to_gradebook($assessment, $submission) {
        $grade = new \stdClass();
        $grade->userid = $submission->userid;
        $grade->rawgrade = $submission->grade;

        practicalassessment_grade_item_update($assessment, $grade);
    }
}
