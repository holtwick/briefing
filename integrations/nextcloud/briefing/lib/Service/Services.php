<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Briefing\Service;

use OCA\Briefing\AppInfo\Application;
use OCP\Defaults;
use OCP\IAppConfig;

/**
 * The Briefing services rooms open on: the official instance (standard), the
 * official one for larger groups (group) and an own installation (custom).
 *
 * App config:
 * - `service`: the default for new rooms; unset in installs from before 1.1.0,
 *   then derived from `instance` (see defaultOf()), so their setting is kept.
 * - `instance`: URL of the own installation; before 1.1.0 the one instance of
 *   all rooms, empty for the official one.
 * - `choice`: `no` when users may not pick another service per room.
 * - `color`: accent color sent with the links (`?color=`): '' = Nextcloud's
 *   theme color, `none` = Briefing's own, or `#rrggbb`.
 *
 * A room stores the key of its service, not the URL. Rooms from before 1.1.0
 * have none and follow the default, as they did.
 */
final class Services {
	public const STANDARD = 'standard';
	public const GROUP = 'group';
	public const CUSTOM = 'custom';

	public const ALL = [self::STANDARD, self::GROUP, self::CUSTOM];

	/** Accent color of the rooms: Nextcloud's theme color, Briefing's own, or one set here */
	public const COLOR_THEME = 'theme';
	public const COLOR_NONE = 'none';
	public const COLOR_CUSTOM = 'custom';

	/** Nextcloud's primary color when the theming app has none set */
	public const NEXTCLOUD_BLUE = '#00679e';

	public function __construct(
		private IAppConfig $config,
		private Defaults $defaults,
	) {
	}

	/** URL of the own installation, normalized, or '' */
	public function customUrl(): string {
		return self::customOf($this->get(Application::CONFIG_INSTANCE));
	}

	/** The service new rooms get unless the user picks another */
	public function default(): string {
		return self::defaultOf($this->get(Application::CONFIG_SERVICE), $this->get(Application::CONFIG_INSTANCE));
	}

	/** Whether users pick the service per room */
	public function userChoice(): bool {
		return $this->get(Application::CONFIG_CHOICE) !== 'no';
	}

	/**
	 * Services a user can pick for a new room, the default first.
	 *
	 * @return list<string>
	 */
	public function available(): array {
		$default = $this->default();
		if (!$this->userChoice()) {
			return [$default];
		}
		$all = $this->customUrl() !== '' ? self::ALL : [self::STANDARD, self::GROUP];
		return array_values(array_unique([$default, ...$all]));
	}

	/** How the rooms' accent color is chosen, one of COLOR_* */
	public function colorMode(): string {
		return self::colorModeOf($this->get(Application::CONFIG_COLOR));
	}

	/** The own accent color as `#rrggbb`, '' if none is set */
	public function customColor(): string {
		return self::hex($this->get(Application::CONFIG_COLOR)) ?? '';
	}

	/** Nextcloud's theme color as `#rrggbb`, '' if unknown */
	public function themeColor(): string {
		$color = self::hex((string)$this->defaults->getColorPrimary());
		if ($color) {
			return $color;
		}
		// The theming app's stored value: `primary_color` since Nextcloud 28, `color` before
		foreach (['primary_color', 'color'] as $key) {
			$color = self::hex($this->config->getValueString('theming', $key));
			if ($color) {
				return $color;
			}
		}
		// Nothing set in the theming app: Nextcloud's default blue (since Nextcloud 28)
		return self::NEXTCLOUD_BLUE;
	}

	/** The accent color the room links carry, null for Briefing's own */
	public function roomColor(): ?string {
		return match ($this->colorMode()) {
			self::COLOR_THEME => self::hex($this->themeColor()),
			self::COLOR_CUSTOM => self::hex($this->customColor()),
			default => null,
		};
	}

	/**
	 * A link into a new, empty room with the saved settings: default service
	 * and room color. For the admin to see where rooms open and how they look;
	 * random name and secret, so nobody else is in it.
	 */
	public function testLink(): string {
		return BriefingLink::url($this->url(null), BriefingLink::roomName('test'), BriefingLink::newSecret(), null,
			'video', BriefingLink::REF, $this->roomColor());
	}

	/** The instance URL of a room's service; null = the default */
	public function url(?string $service): string {
		return self::urlOf($service ?? $this->default(), $this->customUrl());
	}

	/**
	 * Save the admin setting. Throws InvalidArgumentException for an unusable
	 * URL, or for the own installation without one; then nothing is saved.
	 */
	public function save(string $service, string $url, bool $choice, string $colorMode = self::COLOR_THEME, string $color = ''): void {
		$url = trim($url) === '' ? '' : self::normalize($url);
		if (!in_array($service, self::ALL, true)) {
			$service = self::STANDARD;
		}
		if ($service === self::CUSTOM) {
			if ($url === '') {
				throw new \InvalidArgumentException('own installation without URL');
			}
			// The address of an official instance typed in as own one
			$service = self::kindOf($url) ?? self::CUSTOM;
		}
		$this->config->setValueString(Application::APP_ID, Application::CONFIG_SERVICE, $service);
		$this->config->setValueString(Application::APP_ID, Application::CONFIG_INSTANCE, self::kindOf($url) ? '' : $url);
		$this->config->setValueString(Application::APP_ID, Application::CONFIG_CHOICE, $choice ? 'yes' : 'no');
		$this->config->setValueString(Application::APP_ID, Application::CONFIG_COLOR, match ($colorMode) {
			self::COLOR_NONE => self::COLOR_NONE,
			self::COLOR_CUSTOM => self::hex($color) ?? '',
			default => '',
		});
	}

	private function get(string $key): string {
		return $this->config->getValueString(Application::APP_ID, $key);
	}

	/**
	 * An instance URL as typed by a person: without `https://` and without the
	 * trailing slash is fine. Throws InvalidArgumentException if unusable.
	 */
	public static function normalize(string $url): string {
		$url = trim($url);
		if (preg_match('/\s/', $url)) {
			throw new \InvalidArgumentException('Briefing instance must not contain spaces');
		}
		if ($url !== '' && !preg_match('~^[a-z][a-z0-9+.-]*://~i', $url)) {
			$url = 'https://' . $url;
		}
		return BriefingLink::instance($url);
	}

	/** A hex color as `#rrggbb` (`#` optional, `#rgb` expanded), null for anything else */
	public static function hex(string $color): ?string {
		$m = strtolower(ltrim(trim($color), '#'));
		if (preg_match('/^[0-9a-f]{3}$/', $m)) {
			$m = $m[0] . $m[0] . $m[1] . $m[1] . $m[2] . $m[2];
		}
		return preg_match('/^[0-9a-f]{6}$/', $m) ? '#' . $m : null;
	}

	/** The color mode from the stored value */
	public static function colorModeOf(string $stored): string {
		if ($stored === self::COLOR_NONE) {
			return self::COLOR_NONE;
		}
		return self::hex($stored) ? self::COLOR_CUSTOM : self::COLOR_THEME;
	}

	/** standard or group if the URL is an official instance, else null */
	public static function kindOf(string $url): ?string {
		$parts = parse_url($url);
		$host = strtolower($parts['host'] ?? '');
		$path = rtrim($parts['path'] ?? '', '/');
		if ($host === 'brie.fi' && $path === '/ng') {
			return self::STANDARD;
		}
		// Up to 1.0.1 the setting pointed to https://group.brie.fi/, without /ng/
		if ($host === 'group.brie.fi' && ($path === '' || $path === '/ng')) {
			return self::GROUP;
		}
		return null;
	}

	/** The stored own URL, normalized; '' if none or unusable */
	public static function customOf(string $stored): string {
		try {
			$url = trim($stored) === '' ? '' : self::normalize($stored);
		} catch (\InvalidArgumentException) {
			return '';
		}
		return $url !== '' && self::kindOf($url) === null ? $url : '';
	}

	/** The default service from the stored values, also for installs from before 1.1.0 */
	public static function defaultOf(string $service, string $instance): string {
		if (in_array($service, self::ALL, true)) {
			return $service === self::CUSTOM && self::customOf($instance) === '' ? self::STANDARD : $service;
		}
		if (trim($instance) === '') {
			return self::STANDARD;
		}
		try {
			return self::kindOf(self::normalize($instance)) ?? self::CUSTOM;
		} catch (\InvalidArgumentException) {
			return self::STANDARD;
		}
	}

	/** The instance URL of a service; the own one without URL falls back to the official instance */
	public static function urlOf(string $service, string $customUrl): string {
		return match ($service) {
			self::GROUP => BriefingLink::GROUP_INSTANCE,
			self::CUSTOM => $customUrl !== '' ? $customUrl : BriefingLink::DEFAULT_INSTANCE,
			default => BriefingLink::DEFAULT_INSTANCE,
		};
	}
}
