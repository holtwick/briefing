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

/**
 * Settings form of a Briefing activity.
 *
 * @package    mod_briefing
 * @copyright  2026 Dirk Holtwick
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/moodleform_mod.php');

use mod_briefing\local\link;
use mod_briefing\local\services;

/**
 * Settings form of a Briefing activity.
 */
class mod_briefing_mod_form extends moodleform_mod {
    /**
     * Form definition.
     */
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('header', 'general', get_string('general', 'form'));
        $mform->addElement('text', 'name', get_string('name'), ['size' => '48']);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addRule('name', get_string('maximumchars', '', 255), 'maxlength', 255, 'client');
        $this->standard_intro_elements();

        // Not named 'room': the form would put the activity's room name into the heading.
        $mform->addElement('header', 'roomhdr', get_string('room', 'mod_briefing'));

        // The service as cards, when the site lets teachers pick one.
        $available = services::available();
        if (count($available) > 1) {
            $cards = services::cards(services::custom_url());
            $radios = [];
            foreach ($available as $key) {
                $card = $cards[$key];
                $text = html_writer::tag('strong', s($card['title']))
                    . html_writer::span(s($card['host']), 'briefing-services__host')
                    . html_writer::span(s($card['text']), 'briefing-services__text');
                $radios[] = $mform->createElement('radio', 'service', '', html_writer::span($text, 'briefing-services__body'), $key);
            }
            $mform->addGroup($radios, 'servicegroup', get_string('service', 'mod_briefing'), '', false);
            $mform->addHelpButton('servicegroup', 'service', 'mod_briefing');
            $mform->setDefault('service', $available[0]);
        }

        $mform->addElement('advcheckbox', 'moderated', get_string('moderated', 'mod_briefing'));
        $mform->addHelpButton('moderated', 'moderated', 'mod_briefing');
        $mform->setDefault('moderated', 1);

        // Not a column: the choice is the mark in the room's secret.
        $mform->addElement('advcheckbox', 'quantum', get_string('quantum', 'mod_briefing'));
        $mform->addHelpButton('quantum', 'quantum', 'mod_briefing');
        $mform->setDefault('quantum', 0);

        $mform->addElement('select', 'roommode', get_string('roommode', 'mod_briefing'), [
            'video' => get_string('roommode_video', 'mod_briefing'),
            'chat' => get_string('roommode_chat', 'mod_briefing'),
        ]);
        $mform->setDefault('roommode', 'video');

        if (!empty($this->_instance)) {
            $mform->addElement('advcheckbox', 'newroom', get_string('newroom', 'mod_briefing'));
            $mform->addHelpButton('newroom', 'newroom', 'mod_briefing');
        }

        $this->standard_coursemodule_elements();
        $this->add_action_buttons();
    }

    /**
     * An activity from before 1.1.0 has no service: show the site default.
     * Whether the room is quantum-safe is read from its secret.
     *
     * @param array $defaultvalues
     */
    public function data_preprocessing(&$defaultvalues) {
        parent::data_preprocessing($defaultvalues);
        if (empty($defaultvalues['service'])) {
            $defaultvalues['service'] = services::default_service();
        }
        if (!empty($defaultvalues['secret'])) {
            $defaultvalues['quantum'] = link::is_quantum((string) $defaultvalues['secret']) ? 1 : 0;
        }
    }
}
