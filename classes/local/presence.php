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

namespace block_kenda_instructor\local;

use context_course;
use stdClass;

/**
 * Tells who is online, as far as others may know it.
 *
 * The rules are those of the core block with people who are online: the site can hide the last access, and everybody can hide
 * from others if the site allows it.
 *
 * @package    block_kenda_instructor
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class presence {
    /** @var int Minutes after which somebody is no longer online, if the site has not chosen a number. */
    private const DEFAULT_MINUTES = 5;

    /**
     * Tells whether a person is online.
     *
     * @param stdClass $person The person, with id and lastaccess.
     * @param stdClass $course The course where this is shown.
     * @return bool False as well if others may not know it.
     */
    public static function is_online(stdClass $person, stdClass $course): bool {
        global $CFG;

        $minutes = (int) ($CFG->block_online_users_timetosee ?? 0) ?: self::DEFAULT_MINUTES;
        if ($person->lastaccess < time() - $minutes * MINSECS || !self::shows_access($course)) {
            return false;
        }
        return empty($CFG->block_online_users_onlinestatushiding)
            || (int) get_user_preferences('block_online_users_uservisibility', 1, $person->id) === 1;
    }

    /**
     * Tells whether the current person may know when others were here.
     *
     * @param stdClass $course The course.
     * @return bool
     */
    private static function shows_access(stdClass $course): bool {
        global $CFG;

        return !in_array('lastaccess', explode(',', $CFG->hiddenuserfields ?? ''), true)
            || has_capability('moodle/course:viewhiddenuserfields', context_course::instance($course->id));
    }
}
