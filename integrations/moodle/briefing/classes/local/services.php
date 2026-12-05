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

namespace mod_briefing\local;

/**
 * The Briefing services rooms open on, and the rooms' accent color.
 *
 * Services: the official instance (standard), the official one for larger
 * groups (group) and an own installation (custom). Same rules as the
 * Nextcloud app (lib/Service/Services.php), keep both in step.
 *
 * Plugin config:
 * - `service`: the default for new activities; unset in sites from before
 *   1.1.0, then derived from `instance` (see default_of()), so their setting
 *   is kept.
 * - `instance`: URL of the own installation; before 1.1.0 the one instance of
 *   all rooms.
 * - `choice`: 0 when teachers may not pick another service per activity.
 * - `colormode` and `color`: accent color sent with the links (`?color=`):
 *   the theme's brand color, an own one, or none.
 *
 * An activity stores the key of its service, not the URL. Activities from
 * before 1.1.0 have none and follow the default, as they did.
 *
 * @package    mod_briefing
 * @copyright  2026 Dirk Holtwick
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class services {
    /** The official instance */
    public const STANDARD = 'standard';

    /** The official instance for larger groups */
    public const GROUP = 'group';

    /** An own Briefing installation */
    public const CUSTOM = 'custom';

    /** All services in the order they are offered */
    public const ALL = [self::STANDARD, self::GROUP, self::CUSTOM];

    /** Accent color: the theme's brand color */
    public const COLOR_THEME = 'theme';

    /** Accent color: one set by the admin */
    public const COLOR_CUSTOM = 'custom';

    /** Accent color: none, Briefing's own blue */
    public const COLOR_NONE = 'none';

    /** Moodle's primary color (Boost) when the theme sets no brand color */
    public const MOODLE_BLUE = '#0f6cbf';

    /**
     * URL of the own installation, normalized, or ''.
     *
     * @return string
     */
    public static function custom_url(): string {
        return self::custom_of((string) get_config('mod_briefing', 'instance'));
    }

    /**
     * The service new activities get unless the teacher picks another.
     *
     * @return string
     */
    public static function default_service(): string {
        return self::default_of((string) get_config('mod_briefing', 'service'), (string) get_config('mod_briefing', 'instance'));
    }

    /**
     * Services a teacher can pick, the default first.
     *
     * @return string[]
     */
    public static function available(): array {
        $default = self::default_service();
        if (get_config('mod_briefing', 'choice') === '0') {
            return [$default];
        }
        $all = self::custom_url() !== '' ? self::ALL : [self::STANDARD, self::GROUP];
        return array_values(array_unique(array_merge([$default], $all)));
    }

    /**
     * The instance URL of an activity's service.
     *
     * @param string|null $service null or '' = the default
     * @return string
     */
    public static function url(?string $service): string {
        return self::url_of($service ?: self::default_service(), self::custom_url());
    }

    /**
     * A link into a new, empty room with the saved settings: default service
     * and room color. For the admin to see where rooms open and how they look;
     * random name and secret, so nobody else is in it.
     *
     * @return string
     */
    public static function test_link(): string {
        return link::url(self::url(null), link::room_name('test'), link::new_secret(), null, 'video', link::REF,
            self::room_color());
    }

    /**
     * The accent color the room links carry, null for Briefing's own.
     *
     * @return string|null
     */
    public static function room_color(): ?string {
        $mode = (string) get_config('mod_briefing', 'colormode');
        if ($mode === self::COLOR_NONE) {
            return null;
        }
        if ($mode === self::COLOR_CUSTOM) {
            return self::hex((string) get_config('mod_briefing', 'color'));
        }
        return self::theme_color();
    }

    /**
     * The site theme's brand color as `#rrggbb`, Moodle's blue if it sets none.
     *
     * @return string
     */
    public static function theme_color(): string {
        global $CFG;
        foreach ([$CFG->theme ?? '', 'boost'] as $theme) {
            $color = $theme !== '' ? self::hex((string) get_config('theme_' . $theme, 'brandcolor')) : null;
            if ($color) {
                return $color;
            }
        }
        return self::MOODLE_BLUE;
    }

    /**
     * An instance URL as typed by a person: without `https://` and without
     * the trailing slash is fine.
     *
     * @param string $url
     * @return string
     * @throws \InvalidArgumentException if unusable
     */
    public static function normalize(string $url): string {
        $url = trim($url);
        if (preg_match('/\s/', $url)) {
            throw new \InvalidArgumentException('Briefing instance must not contain spaces');
        }
        if ($url !== '' && !preg_match('~^[a-z][a-z0-9+.-]*://~i', $url)) {
            $url = 'https://' . $url;
        }
        return link::instance($url);
    }

    /**
     * Standard or group if the URL is an official instance, else null.
     *
     * @param string $url
     * @return string|null
     */
    public static function kind_of(string $url): ?string {
        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $path = rtrim($parts['path'] ?? '', '/');
        if ($host === 'brie.fi' && $path === '/ng') {
            return self::STANDARD;
        }
        // Up to 1.0.1 the setting pointed to https://group.brie.fi/, without /ng/.
        if ($host === 'group.brie.fi' && ($path === '' || $path === '/ng')) {
            return self::GROUP;
        }
        return null;
    }

    /**
     * The stored own URL, normalized; '' if none, unusable or an official one.
     *
     * @param string $stored
     * @return string
     */
    public static function custom_of(string $stored): string {
        try {
            $url = trim($stored) === '' ? '' : self::normalize($stored);
        } catch (\InvalidArgumentException $e) {
            return '';
        }
        return $url !== '' && self::kind_of($url) === null ? $url : '';
    }

    /**
     * The default service from the stored values, also for sites from before 1.1.0.
     *
     * @param string $service
     * @param string $instance
     * @return string
     */
    public static function default_of(string $service, string $instance): string {
        if (in_array($service, self::ALL, true)) {
            return $service === self::CUSTOM && self::custom_of($instance) === '' ? self::STANDARD : $service;
        }
        if (trim($instance) === '') {
            return self::STANDARD;
        }
        try {
            return self::kind_of(self::normalize($instance)) ?? self::CUSTOM;
        } catch (\InvalidArgumentException $e) {
            return self::STANDARD;
        }
    }

    /**
     * The instance URL of a service; the own one without URL falls back to the official instance.
     *
     * @param string $service
     * @param string $customurl
     * @return string
     */
    public static function url_of(string $service, string $customurl): string {
        if ($service === self::GROUP) {
            return link::GROUP_INSTANCE;
        }
        if ($service === self::CUSTOM && $customurl !== '') {
            return $customurl;
        }
        return link::DEFAULT_INSTANCE;
    }

    /**
     * A hex color as `#rrggbb` (`#` optional, `#rgb` expanded), null for anything else.
     *
     * @param string $color
     * @return string|null
     */
    public static function hex(string $color): ?string {
        $m = strtolower(ltrim(trim($color), '#'));
        if (preg_match('/^[0-9a-f]{3}$/', $m)) {
            $m = $m[0] . $m[0] . $m[1] . $m[1] . $m[2] . $m[2];
        }
        return preg_match('/^[0-9a-f]{6}$/', $m) ? '#' . $m : null;
    }

    /**
     * Host and path of an instance URL, for showing it.
     *
     * @param string $url
     * @return string
     */
    public static function host(string $url): string {
        return rtrim((string) preg_replace('~^https?://~', '', $url), '/');
    }

    /**
     * Name, address and one line on what each service is for.
     *
     * @param string $customurl '' if there is no own installation
     * @return array<string, array{title: string, host: string, text: string}>
     */
    public static function cards(string $customurl): array {
        return [
            self::STANDARD => [
                'title' => get_string('service_standard', 'mod_briefing'),
                'host' => 'brie.fi',
                'text' => get_string('service_standard_desc', 'mod_briefing'),
            ],
            self::GROUP => [
                'title' => get_string('service_group', 'mod_briefing'),
                'host' => 'group.brie.fi',
                'text' => get_string('service_group_desc', 'mod_briefing'),
            ],
            self::CUSTOM => [
                'title' => get_string('service_custom', 'mod_briefing'),
                'host' => $customurl !== '' ? self::host($customurl) : get_string('service_custom_host', 'mod_briefing'),
                'text' => get_string('service_custom_desc', 'mod_briefing'),
            ],
        ];
    }
}
