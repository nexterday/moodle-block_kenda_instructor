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

namespace block_kenda_instructor\output;

use block_kenda_instructor\local\presence;
use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;
use core\output\user_picture;
use moodle_url;
use stdClass;
use theme_kenda\local\course_teachers;

/**
 * The teachers of a course.
 *
 * @package    block_kenda_instructor
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class teacher_cards implements renderable, templatable {
    /** @var int Largest number of teachers. */
    public const MAX_LIMIT = 5;

    /** @var int Number of teachers, unless the block has another one. */
    public const DEFAULT_LIMIT = 3;

    /**
     * Creates the content of the block.
     *
     * @param stdClass $course The course.
     * @param string $officehours The office hours as plain text.
     * @param int $limit Number of teachers.
     */
    public function __construct(
        /** @var stdClass The course. */
        private readonly stdClass $course,
        /** @var string The office hours as plain text. */
        private readonly string $officehours,
        /** @var int Number of teachers. */
        private readonly int $limit = self::DEFAULT_LIMIT,
    ) {
    }

    /**
     * Returns the data for the template.
     *
     * @param renderer_base $output The renderer.
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        $people = course_teachers::get($this->course, max(1, min(self::MAX_LIMIT, $this->limit)));
        $teachers = array_map(fn(stdClass $person) => $this->export_person($person, $output), $people);
        return [
            'teachers' => $teachers,
            'hasteachers' => (bool) $teachers,
            'officehours' => $this->officehours === '' ? '' : format_text($this->officehours, FORMAT_PLAIN, [
                'context' => \context_course::instance($this->course->id),
            ]),
        ];
    }

    /**
     * Returns a teacher.
     *
     * @param stdClass $person The person.
     * @param renderer_base $output The renderer.
     * @return array
     */
    private function export_person(stdClass $person, renderer_base $output): array {
        $picture = new user_picture($person);
        $picture->link = false;
        $picture->alttext = false;
        $picture->size = 50;
        $params = ['id' => $person->id, 'course' => $this->course->id];
        return [
            'name' => fullname($person),
            'picture' => $output->render($picture),
            'online' => presence::is_online($person, $this->course),
            'profileurl' => $this->can_view_profile($person)
                ? (new moodle_url('/user/view.php', $params))->out(false) : '',
            'messageurl' => course_teachers::can_message($person)
                ? (new moodle_url('/message/index.php', ['id' => $person->id]))->out(false) : '',
        ];
    }

    /**
     * Tells whether the current person may open the profile of a teacher.
     *
     * @param stdClass $person The teacher.
     * @return bool
     */
    private function can_view_profile(stdClass $person): bool {
        global $CFG;

        // Moodle 5.3 moved the function.
        if (method_exists(\core\user::class, 'can_view_profile')) {
            return \core\user::can_view_profile($person, $this->course);
        }
        require_once("{$CFG->dirroot}/user/lib.php");
        return user_can_view_profile($person, $this->course);
    }
}
