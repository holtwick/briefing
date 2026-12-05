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

namespace mod_briefing;

use mod_briefing\local\services;

/**
 * Tests of the services and the room color.
 *
 * @package    mod_briefing
 * @category   test
 * @copyright  2026 Dirk Holtwick
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \mod_briefing\local\services
 */
final class services_test extends \advanced_testcase {
    public function test_settings_from_before_1_1_are_kept(): void {
        $this->assertSame(services::STANDARD, services::default_of('', ''));
        $this->assertSame(services::STANDARD, services::default_of('', 'https://brie.fi/ng/'));
        $this->assertSame(services::GROUP, services::default_of('', 'https://group.brie.fi/'));
        $this->assertSame(services::CUSTOM, services::default_of('', 'https://meet.example.org/room'));
        $this->assertSame(services::STANDARD, services::default_of('', 'not a url'));
    }

    public function test_normalize_adds_scheme_and_slash(): void {
        $this->assertSame('https://meet.example.org/room/', services::normalize('meet.example.org/room'));
        $this->expectException(\InvalidArgumentException::class);
        services::normalize('http://meet.example.org/');
    }

    public function test_urls(): void {
        $this->assertSame('https://group.brie.fi/ng/', services::url_of(services::GROUP, ''));
        $this->assertSame('https://brie.fi/ng/', services::url_of(services::CUSTOM, ''));
        $this->assertSame('https://meet.example.org/', services::url_of(services::CUSTOM, 'https://meet.example.org/'));
    }

    public function test_available_and_default(): void {
        $this->resetAfterTest();
        $this->assertSame([services::STANDARD, services::GROUP], services::available());
        set_config('instance', 'https://group.brie.fi/', 'mod_briefing');
        $this->assertSame(services::GROUP, services::default_service());
        $this->assertSame('https://group.brie.fi/ng/', services::url(null));
        set_config('service', services::CUSTOM, 'mod_briefing');
        set_config('instance', 'https://meet.example.org/', 'mod_briefing');
        $this->assertSame([services::CUSTOM, services::STANDARD, services::GROUP], services::available());
        set_config('choice', '0', 'mod_briefing');
        $this->assertSame([services::CUSTOM], services::available());
    }

    public function test_room_color(): void {
        $this->resetAfterTest();
        $this->assertSame(services::theme_color(), services::room_color());
        set_config('colormode', services::COLOR_CUSTOM, 'mod_briefing');
        set_config('color', '#ABC', 'mod_briefing');
        $this->assertSame('#aabbcc', services::room_color());
        set_config('colormode', services::COLOR_NONE, 'mod_briefing');
        $this->assertNull(services::room_color());
    }
}
