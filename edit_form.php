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
 * Settings of a block.
 *
 * @package    block_kenda_instructor
 * @copyright  2026 Nexterday {@link https://github.com/Nexterday}
 * @author     Nexterday
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_kenda_instructor_edit_form extends block_edit_form {
    /**
     * Adds the fields.
     *
     * @param MoodleQuickForm $mform The form.
     */
    protected function specific_definition($mform) {
        $mform->addElement('header', 'configheader', get_string('blocksettings', 'block'));

        $title = get_string('officehours', 'block_kenda_instructor');
        $mform->addElement('textarea', 'config_officehours', $title, ['rows' => 4, 'cols' => 40]);
        $mform->setType('config_officehours', PARAM_TEXT);
        $mform->addHelpButton('config_officehours', 'officehours', 'block_kenda_instructor');

        $numbers = range(1, teacher_cards::MAX_LIMIT);
        $title = get_string('limit', 'block_kenda_instructor');
        $mform->addElement('select', 'config_limit', $title, array_combine($numbers, $numbers));
        $mform->setDefault('config_limit', teacher_cards::DEFAULT_LIMIT);
    }

    /**
     * Shows the settings as soon as somebody adds the block.
     *
     * @return bool
     */
    public static function display_form_when_adding(): bool {
        return true;
    }
}
