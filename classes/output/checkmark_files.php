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
 * Renderable file tree for the checkmark module.
 *
 * @package   mod_checkmark
 * @copyright 2020 Academic Moodle Cooperation {@link http://www.academic-moodle-cooperation.org}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_checkmark\output;

/**
 * Renderable file tree for the checkmark module.
 *
 * @package   mod_checkmark
 * @author    Daniel Binder (Based on the work of NetSpot {@link http://www.netspot.com.au})
 * @copyright 2020 Academic Moodle Cooperation {@link http://www.academic-moodle-cooperation.org}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class checkmark_files implements \renderable {
    /** @var \context The context. */
    public $context;
    /** @var array The file tree. */
    public $dir;
    /** @var \stdClass The course module. */
    public $cm;
    /** @var \stdClass The course. */
    public $course;
    /** @var string The file area. */
    public $filearea;
    /** @var string The component. */
    public $component;

    /**
     * Constructor.
     *
     * @param \context $context The context.
     * @param int $sid The item ID.
     * @param string $filearea The file area.
     * @param string $component The component.
     */
    public function __construct(\context $context, $sid, $filearea, $component) {
        $this->context = $context;
        $this->filearea = $filearea;
        $this->component = $component;
        [$context, $course, $cm] = get_context_info_array($context->id);
        $this->cm = $cm;
        $this->course = $course;
        $fs = get_file_storage();
        $this->dir = $fs->get_area_tree($context->id, $component, $filearea, $sid);
    }
}
