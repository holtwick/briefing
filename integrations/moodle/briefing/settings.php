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
 * Admin settings of mod_briefing.
 *
 * @package    mod_briefing
 * @copyright  2026 Dirk Holtwick
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

use mod_briefing\local\services;

if ($ADMIN->fulltree) {
    $settings->add(new \mod_briefing\admin\setting_service());

    $settings->add(new admin_setting_configcheckbox(
        'mod_briefing/choice',
        get_string('choice', 'mod_briefing'),
        get_string('choice_desc', 'mod_briefing'),
        1
    ));

    $settings->add(new admin_setting_heading(
        'mod_briefing/colorheading',
        get_string('colorheading', 'mod_briefing'),
        get_string('colorheading_desc', 'mod_briefing')
    ));
    $settings->add(new admin_setting_configselect(
        'mod_briefing/colormode',
        get_string('colormode', 'mod_briefing'),
        '',
        services::COLOR_THEME,
        [
            services::COLOR_THEME => get_string('colormode_theme', 'mod_briefing', services::theme_color()),
            services::COLOR_CUSTOM => get_string('colormode_custom', 'mod_briefing'),
            services::COLOR_NONE => get_string('colormode_none', 'mod_briefing'),
        ]
    ));
    $settings->add(new admin_setting_configcolourpicker(
        'mod_briefing/color',
        get_string('color', 'mod_briefing'),
        '',
        services::theme_color()
    ));
    $settings->hide_if('mod_briefing/color', 'mod_briefing/colormode', 'neq', services::COLOR_CUSTOM);

    // A fresh room with the saved settings, made when the page is shown.
    $settings->add(new admin_setting_heading(
        'mod_briefing/testheading',
        get_string('test', 'mod_briefing'),
        ''
    ));
    $settings->add(new admin_setting_description(
        'mod_briefing/testlink',
        '',
        html_writer::tag('p', s(get_string('test_desc', 'mod_briefing', services::host(services::url(null)))))
        . html_writer::div(html_writer::link(services::test_link(), get_string('test_open', 'mod_briefing'), [
            'class' => 'btn btn-secondary',
            'target' => '_blank',
            'rel' => 'noopener noreferrer',
        ]), 'briefing-test')
    ));
}
