<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Briefing\Service;

use OCP\IL10N;

/**
 * Name, address and one line on what each service is for, the same in the
 * admin setting and in the room form.
 */
final class ServiceCards {
	/**
	 * @param IL10N $l
	 * @param string $customUrl '' if there is no own installation
	 * @return array<string, array{title: string, host: string, text: string}>
	 */
	public static function all(IL10N $l, string $customUrl): array {
		return [
			Services::STANDARD => [
				'title' => $l->t('Standard'),
				'host' => 'brie.fi',
				'text' => $l->t('For up to 3 people. Video goes directly between the browsers.'),
			],
			Services::GROUP => [
				'title' => $l->t('Group calls'),
				'host' => 'group.brie.fi',
				'text' => $l->t('For more than 3 people. Video goes through a media server, still end-to-end encrypted.'),
			],
			Services::CUSTOM => [
				'title' => $l->t('Own installation'),
				'host' => self::host($customUrl),
				'text' => $l->t('Your organization runs Briefing itself.'),
			],
		];
	}

	/** Host and path of an instance URL, for showing it */
	public static function host(string $url): string {
		return rtrim((string)preg_replace('~^https?://~', '', $url), '/');
	}
}
