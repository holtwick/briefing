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

namespace mod_briefing\admin;

use mod_briefing\local\services;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/adminlib.php');

/**
 * Admin setting: the service new rooms open on, as cards, with the URL field
 * of the own installation. Writes two config values, `service` and `instance`.
 *
 * @package    mod_briefing
 * @copyright  2026 Dirk Holtwick
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_service extends \admin_setting {
    /**
     * Constructor.
     */
    public function __construct() {
        parent::__construct(
            'mod_briefing/service',
            get_string('service', 'mod_briefing'),
            get_string('service_admin_desc', 'mod_briefing'),
            ['service' => services::STANDARD, 'instance' => '']
        );
    }

    /**
     * The current value; for sites from before 1.1.0 derived from `instance`.
     *
     * @return array
     */
    public function get_setting() {
        return ['service' => services::default_service(), 'instance' => services::custom_url()];
    }

    /**
     * Save service and URL; the URL may come without `https://` or trailing slash.
     *
     * @param mixed $data
     * @return string '' or an error message
     */
    public function write_setting($data) {
        $service = is_array($data) ? (string) ($data['service'] ?? '') : '';
        $url = is_array($data) ? trim((string) ($data['instance'] ?? '')) : '';
        if (!in_array($service, services::ALL, true)) {
            $service = services::STANDARD;
        }
        try {
            $url = $url === '' ? '' : services::normalize($url);
        } catch (\InvalidArgumentException $e) {
            return get_string('service_error_url', 'mod_briefing');
        }
        if ($service === services::CUSTOM) {
            if ($url === '') {
                return get_string('service_error_empty', 'mod_briefing');
            }
            // The address of an official instance typed in as own one.
            $service = services::kind_of($url) ?? services::CUSTOM;
        }
        set_config('service', $service, 'mod_briefing');
        set_config('instance', services::kind_of($url) ? '' : $url, 'mod_briefing');
        return '';
    }

    /**
     * The cards, and the URL field below the own installation.
     *
     * @param mixed $data
     * @param string $query
     * @return string
     */
    public function output_html($data, $query = '') {
        $current = is_array($data) ? $data : $this->get_setting();
        $name = $this->get_full_name();
        $html = '';
        foreach (services::cards(services::custom_url()) as $key => $card) {
            $id = $this->get_id() . '_' . $key;
            $radio = \html_writer::empty_tag('input', [
                'type' => 'radio',
                'class' => 'briefing-services__radio',
                'name' => $name . '[service]',
                'id' => $id,
                'value' => $key,
            ] + (($current['service'] ?? '') === $key ? ['checked' => 'checked'] : []));
            $label = \html_writer::tag('label',
                \html_writer::tag('strong', s($card['title']))
                . \html_writer::span(s($card['host']), 'briefing-services__host')
                . \html_writer::span(s($card['text']), 'briefing-services__text'),
                ['for' => $id, 'class' => 'briefing-services__card']);
            $extra = '';
            if ($key === services::CUSTOM) {
                $extra = \html_writer::div(
                    \html_writer::tag('label', s(get_string('service_custom_url', 'mod_briefing')), ['for' => $this->get_id()])
                    . \html_writer::empty_tag('input', [
                        'type' => 'text',
                        'class' => 'form-control',
                        'name' => $name . '[instance]',
                        'id' => $this->get_id(),
                        'value' => (string) ($current['instance'] ?? ''),
                        'placeholder' => 'meet.example.org/room/',
                        'spellcheck' => 'false',
                    ]),
                    'briefing-services__url');
            }
            $html .= \html_writer::div($radio . $label . $extra, 'briefing-services__item');
        }
        $html = \html_writer::div($html, 'briefing-services', ['role' => 'radiogroup']);
        return format_admin_setting($this, $this->visiblename, $html, $this->description, false, '', null, $query);
    }
}
