<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

use block_kenda_instructor\output\teacher_cards;

/**
 * Block with the teachers of a course, their office hours and a way to write to them.
 *
 * @package    block_kenda_instructor
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_kenda_instructor extends block_base {
    /**
     * Sets the title.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_kenda_instructor');
    }

    /**
     * Returns where the block can be added.
     *
     * @return bool[]
     */
    public function applicable_formats() {
        return ['course-view' => true, 'mod' => true, 'all' => false];
    }

    /**
     * Returns the content. Without teachers and office hours there is none, and the block does not show.
     *
     * @return stdClass
     */
    public function get_content() {
        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = (object) ['text' => '', 'footer' => ''];
        if (!isloggedin() || isguestuser()) {
            return $this->content;
        }
        $cards = new teacher_cards(
            $this->page->course,
            trim($this->config->officehours ?? ''),
            (int) ($this->config->limit ?? teacher_cards::DEFAULT_LIMIT),
        );
        $output = $this->page->get_renderer('core');
        $data = $cards->export_for_template($output);
        if ($data['hasteachers'] || $data['officehours']) {
            $this->content->text = $output->render_from_template('block_kenda_instructor/teachers', $data);
        } else if ($this->page->user_is_editing()) {
            $this->content->text = html_writer::tag('p', get_string('note', 'block_kenda_instructor'), ['class' => 'mb-0']);
        }
        return $this->content;
    }
}
