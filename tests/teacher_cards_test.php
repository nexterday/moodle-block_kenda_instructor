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

namespace block_kenda_instructor;

use block_kenda_instructor\local\presence;
use block_kenda_instructor\output\teacher_cards;
use context_course;
use moodle_page;
use moodle_url;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for the content of the block.
 *
 * @package    block_kenda_instructor
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(teacher_cards::class)]
#[CoversClass(presence::class)]
#[CoversClass(\block_kenda_instructor::class)]
final class teacher_cards_test extends \advanced_testcase {
    /** @var \stdClass The course. */
    private \stdClass $course;

    /** @var \stdClass A teacher who is online. */
    private \stdClass $teacher;

    #[\Override]
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $this->course = $generator->create_course();
        $this->teacher = $generator->create_and_enrol($this->course, 'editingteacher', [
            'firstname' => 'Terry',
            'lastname' => 'Teacher',
            'lastaccess' => time(),
        ]);
        $this->setUser($generator->create_and_enrol($this->course));
    }

    /**
     * Returns the text of the block.
     *
     * @param array $config Settings of the block.
     * @return string HTML.
     */
    private function get_text(array $config = []): string {
        global $CFG;

        require_once("{$CFG->dirroot}/blocks/moodleblock.class.php");
        $page = new moodle_page();
        $page->set_url(new moodle_url('/course/view.php', ['id' => $this->course->id]));
        $page->set_course($this->course);
        $block = block_instance('kenda_instructor');
        $block->page = $page;
        $block->config = (object) $config;
        return $block->get_content()->text;
    }

    /**
     * The block has the teachers, a link to write to them and the office hours.
     */
    public function test_teachers(): void {
        $this->getDataGenerator()->create_and_enrol($this->course, 'student', ['firstname' => 'Other']);

        $html = $this->get_text(['officehours' => "Tuesday, 10:00\n<script>alert(1)</script>"]);
        $this->assertStringContainsString('Terry Teacher', $html);
        $this->assertStringContainsString("/message/index.php?id={$this->teacher->id}", $html);
        $this->assertStringContainsString("/user/view.php?id={$this->teacher->id}", $html);
        $this->assertStringContainsString('Tuesday, 10:00', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('Other', $html);

        set_config('messaging', 0);
        $this->assertStringNotContainsString('/message/index.php', $this->get_text());
    }

    /**
     * The block has as many teachers as its settings say.
     */
    public function test_limit(): void {
        for ($i = 0; $i < 6; $i++) {
            $this->getDataGenerator()->create_and_enrol($this->course, 'teacher');
        }
        $count = fn(array $config) => substr_count($this->get_text($config), 'block-kenda-instructor-person');

        $this->assertSame(teacher_cards::DEFAULT_LIMIT, $count([]));
        $this->assertSame(1, $count(['limit' => 1]));
        $this->assertSame(teacher_cards::MAX_LIMIT, $count(['limit' => 99]));
    }

    /**
     * Others only see that somebody is online if the site and the person allow it.
     */
    public function test_online(): void {
        $this->assertTrue(presence::is_online($this->teacher, $this->course));
        $this->assertStringContainsString('Online now', $this->get_text());

        $this->assertFalse(presence::is_online((object) ['id' => $this->teacher->id, 'lastaccess' => 0], $this->course));

        set_config('block_online_users_onlinestatushiding', 1);
        set_user_preference('block_online_users_uservisibility', 0, $this->teacher->id);
        $this->assertFalse(presence::is_online($this->teacher, $this->course));
        set_user_preference('block_online_users_uservisibility', 1, $this->teacher->id);
        $this->assertTrue(presence::is_online($this->teacher, $this->course));

        set_config('hiddenuserfields', 'city,lastaccess');
        $this->assertFalse(presence::is_online($this->teacher, $this->course));
        $roleid = $this->getDataGenerator()->create_role();
        $context = context_course::instance($this->course->id);
        assign_capability('moodle/course:viewhiddenuserfields', CAP_ALLOW, $roleid, $context);
        $this->getDataGenerator()->role_assign($roleid, $GLOBALS['USER']->id, $context->id);
        $this->assertTrue(presence::is_online($this->teacher, $this->course));
    }

    /**
     * Guests see nothing. A teacher is not in the own list.
     */
    public function test_nothing_to_show(): void {
        $this->setGuestUser();
        $this->assertSame('', $this->get_text(['officehours' => 'Tuesday']));
        $this->setUser($this->teacher);
        $this->assertSame('', $this->get_text());
        $this->assertStringContainsString('Tuesday', $this->get_text(['officehours' => 'Tuesday']));
    }

    /**
     * The block has the capabilities that Moodle asks for when somebody adds it.
     */
    public function test_capabilities(): void {
        foreach (['block/kenda_instructor:addinstance'] as $name) {
            $this->assertNotNull(get_capability_info($name));
        }
    }
}
