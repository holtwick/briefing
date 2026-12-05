<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Briefing\Service;

/**
 * Briefing room links: secret, moderator key and URL.
 *
 * Same code as the Moodle activity (classes/local/link.php), keep both in
 * step. Format: README.md "Link format" in the integrations folder.
 */
final class BriefingLink {
	/** Domain separation of Briefing's moderation crypto; must match MODERATION_CONTEXT */
	public const CONTEXT = 'briefing:moderation:1';

	/** base64url characters of the key hash in the secret */
	public const KEY_HASH_LENGTH = 22;

	/** Ends the random part of a quantum-safe room's secret; must match QUANTUM_SECRET_MARK */
	public const QUANTUM_MARK = '.q';

	/** The official instance */
	public const DEFAULT_INSTANCE = 'https://brie.fi/ng/';

	/** The official instance for larger groups: every room through a media server (LiveKit), still end-to-end encrypted */
	public const GROUP_INSTANCE = 'https://group.brie.fi/ng/';

	/** `ref` of this plugin's links: Briefing counts joins per source and day, nothing else */
	public const REF = 'nextcloud';

	/**
	 * base64url without padding.
	 *
	 * @param string $bin
	 * @return string
	 */
	public static function b64url(string $bin): string {
		return rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
	}

	/**
	 * Decode base64url.
	 *
	 * @param string $value
	 * @return string
	 */
	public static function fromB64url(string $value): string {
		$bin = base64_decode(strtr($value, '-_', '+/'), true);
		if ($bin === false) {
			throw new \InvalidArgumentException('not base64url');
		}
		return $bin;
	}

	/**
	 * Hash of an uncompressed P-256 public key as it appears in the secret.
	 *
	 * @param string $publicRaw 0x04 || x || y
	 * @return string
	 */
	public static function keyHash(string $publicRaw): string {
		$digest = hash('sha256', self::CONTEXT . "\nkey\n" . $publicRaw, true);
		return substr(self::b64url($digest), 0, self::KEY_HASH_LENGTH);
	}

	/**
	 * Hash of an exported moderator key (d || x || y).
	 *
	 * @param string $exported
	 * @return string
	 */
	public static function keyHashOf(string $exported): string {
		$raw = self::fromB64url($exported);
		if (strlen($raw) !== 96) {
			throw new \InvalidArgumentException('moderator key has the wrong length');
		}
		return self::keyHash("\x04" . substr($raw, 32, 64));
	}

	/**
	 * A new moderator key pair.
	 *
	 * @return array{key: string, hash: string} the exported key for the moderator link and its hash for the secret
	 */
	public static function newModeratorKey(): array {
		$pair = openssl_pkey_new([
			'private_key_type' => OPENSSL_KEYTYPE_EC,
			'curve_name' => 'prime256v1',
		]);
		if ($pair === false) {
			throw new \RuntimeException('openssl cannot make a P-256 key');
		}
		$ec = openssl_pkey_get_details($pair)['ec'] ?? null;
		if (!$ec) {
			throw new \RuntimeException('openssl returned no EC key');
		}
		$d = self::coordinate($ec['d']);
		$x = self::coordinate($ec['x']);
		$y = self::coordinate($ec['y']);
		return [
			'key' => self::b64url($d . $x . $y),
			'hash' => self::keyHash("\x04" . $x . $y),
		];
	}

	/**
	 * A key part as exactly 32 bytes; openssl drops leading zero bytes.
	 *
	 * @param string $value
	 * @return string
	 */
	private static function coordinate(string $value): string {
		$value = str_pad($value, 32, "\0", STR_PAD_LEFT);
		if (strlen($value) !== 32) {
			throw new \RuntimeException('P-256 key part longer than 32 bytes');
		}
		return $value;
	}

	/**
	 * A new room secret, bound to a moderator key if its hash is given.
	 *
	 * @param string|null $keyHash
	 * @param bool $quantum a quantum-safe room: the mark `.q` after the random part
	 * @return string
	 */
	public static function newSecret(?string $keyHash = null, bool $quantum = false): string {
		$base = self::b64url(random_bytes(32));
		if ($quantum) {
			$base .= self::QUANTUM_MARK;
		}
		return $keyHash ? "{$base}.m{$keyHash}" : $base;
	}

	/**
	 * Whether a secret is the one of a quantum-safe room, moderated or not.
	 *
	 * @param string $secret
	 * @return bool
	 */
	public static function isQuantum(string $secret): bool {
		$base = preg_replace('/\.m[\w-]{' . self::KEY_HASH_LENGTH . '}$/', '', $secret);
		return strlen($base) > strlen(self::QUANTUM_MARK) && substr($base, -strlen(self::QUANTUM_MARK)) === self::QUANTUM_MARK;
	}

	/**
	 * A readable room name from a title, with a short random tail.
	 *
	 * @param string $title
	 * @return string
	 */
	public static function roomName(string $title): string {
		$slug = strtr(mb_strtolower($title, 'UTF-8'), ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'ß' => 'ss']);
		$slug = trim(preg_replace('/[^a-z0-9]+/', '-', $slug), '-');
		$slug = substr($slug, 0, 40);
		$tail = strtolower(substr(self::b64url(random_bytes(6)), 0, 6));
		$tail = preg_replace('/[^a-z0-9]/', 'x', $tail);
		return ($slug !== '' ? $slug : 'room') . '-' . $tail;
	}

	/**
	 * The instance URL with a trailing slash, the official one if empty.
	 *
	 * @param string|null $url
	 * @return string
	 */
	public static function instance(?string $url): string {
		$url = trim((string) $url);
		if ($url === '') {
			return self::DEFAULT_INSTANCE;
		}
		$parts = parse_url($url);
		$scheme = strtolower($parts['scheme'] ?? '');
		$host = strtolower($parts['host'] ?? '');
		$local = $host === 'localhost' || $host === '127.0.0.1';
		if (!$host || !($scheme === 'https' || ($scheme === 'http' && $local)) || isset($parts['query']) || isset($parts['fragment'])) {
			throw new \InvalidArgumentException('Briefing instance must be an https URL without query or fragment');
		}
		return rtrim($url, '/') . '/';
	}

	/**
	 * The link into a room.
	 *
	 * @param string $instance from instance()
	 * @param string $room
	 * @param string $secret
	 * @param string|null $moderatorKey only for the moderator link
	 * @param string $mode 'video' or 'chat'
	 * @param string|null $ref where the link comes from, `?ref=` before the fragment (Briefing counts it per day)
	 * @param string|null $color accent color as hex (`#0082c9`), `?color=` for Briefing's themes plugin
	 * @return string
	 */
	public static function url(string $instance, string $room, string $secret, ?string $moderatorKey = null,
			string $mode = 'video', ?string $ref = null, ?string $color = null): string {
		$fragment = rawurlencode($secret);
		if ($moderatorKey) {
			$fragment .= '&mk=' . $moderatorKey;
		}
		if ($mode === 'chat') {
			$fragment .= '&m=chat';
		}
		$params = [];
		if ($ref) {
			$params[] = 'ref=' . rawurlencode($ref);
		}
		// Accent color of the room (themes plugin), hex without `#`; anything else is left out
		$hex = strtolower(ltrim(trim((string) $color), '#'));
		if (preg_match('/^[0-9a-f]{6}$/', $hex)) {
			$params[] = 'color=' . $hex;
		}
		$query = $params ? '?' . implode('&', $params) : '';
		return $instance . rawurlencode($room) . $query . '#' . $fragment;
	}
}
