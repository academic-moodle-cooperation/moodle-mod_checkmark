<?php
// This file is part of mod_checkmark for Moodle - http://moodle.org/
//
// It is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// It is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Tests for the mod_checkmark library callbacks.
 *
 * @package   mod_checkmark
 * @copyright 2026 Academic Moodle Cooperation {@link http://www.academic-moodle-cooperation.org}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_checkmark;

/**
 * Tests for the mod_checkmark library callbacks.
 *
 * @package   mod_checkmark
 * @copyright 2026 Academic Moodle Cooperation {@link http://www.academic-moodle-cooperation.org}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class lib_test extends \advanced_testcase {
    /**
     * Loads the Checkmark instance class used by the update callback.
     */
    public static function setUpBeforeClass(): void {
        global $CFG;

        require_once($CFG->libdir . '/completionlib.php');
        require_once($CFG->dirroot . '/mod/checkmark/locallib.php');
        parent::setUpBeforeClass();
    }

    /**
     * Tests the completion reminder event lifecycle.
     *
     * @covers ::checkmark_add_instance
     * @covers ::checkmark_update_instance
     */
    public function test_completion_expected_event_lifecycle(): void {
        global $CFG, $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $CFG->enablecompletion = 1;

        $course = $this->getDataGenerator()->create_course(['enablecompletion' => \COMPLETION_ENABLED]);
        $completionexpected = time() + \DAYSECS;
        $checkmark = $this->getDataGenerator()->create_module('checkmark', [
            'course' => $course->id,
            'completion' => \COMPLETION_TRACKING_MANUAL,
            'completionexpected' => $completionexpected,
        ]);

        $eventconditions = [
            'modulename' => 'checkmark',
            'instance' => $checkmark->id,
            'eventtype' => \core_completion\api::COMPLETION_EVENT_TYPE_DATE_COMPLETION_EXPECTED,
        ];
        $event = $DB->get_record('event', $eventconditions, '*', \MUST_EXIST);
        $this->assertEquals($completionexpected, $event->timestart);
        $this->assertEquals($completionexpected, $event->timesort);
        $this->assertEquals(\CALENDAR_EVENT_TYPE_ACTION, $event->type);

        $newcompletionexpected = $completionexpected + \DAYSECS;
        $examples = array_values($DB->get_records('checkmark_examples', ['checkmarkid' => $checkmark->id], 'id ASC'));
        $firstexample = reset($examples);
        $checkmark->examplecount = count($examples);
        $checkmark->examplestart = (int) $firstexample->name;
        $checkmark->examplenames = implode(\checkmark::DELIMITER, array_column($examples, 'name'));
        $checkmark->examplegrades = implode(\checkmark::DELIMITER, array_column($examples, 'grade'));
        $checkmark->instance = $checkmark->id;
        $checkmark->coursemodule = $checkmark->cmid;
        $checkmark->cmidnumber = '';
        $checkmark->completionexpected = $newcompletionexpected;
        $this->assertTrue(checkmark_update_instance($checkmark));

        $event = $DB->get_record('event', $eventconditions, '*', \MUST_EXIST);
        $this->assertEquals($newcompletionexpected, $event->timestart);
        $this->assertEquals($newcompletionexpected, $event->timesort);

        $checkmark->completionexpected = 0;
        $this->assertTrue(checkmark_update_instance($checkmark));
        $this->assertFalse($DB->record_exists('event', $eventconditions));
    }
}
