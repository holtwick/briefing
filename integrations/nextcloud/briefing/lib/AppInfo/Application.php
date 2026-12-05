<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Briefing\AppInfo;

use OCA\Briefing\Listener\UserDeletedListener;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\User\Events\UserDeletedEvent;

class Application extends App implements IBootstrap {
	public const APP_ID = 'briefing';

	/** App config key of the own Briefing installation's URL (before 1.1.0: of the one instance, empty = official), see Services */
	public const CONFIG_INSTANCE = 'instance';

	/** App config key of the default service for new rooms, see Services */
	public const CONFIG_SERVICE = 'service';

	/** App config key, `no` when users may not pick the service per room */
	public const CONFIG_CHOICE = 'choice';

	/** App config key of the rooms' accent color: '' = Nextcloud's theme color, `none`, or `#rrggbb`; see Services */
	public const CONFIG_COLOR = 'color';

	public function __construct() {
		parent::__construct(self::APP_ID);
	}

	public function register(IRegistrationContext $context): void {
		$context->registerEventListener(UserDeletedEvent::class, UserDeletedListener::class);
	}

	public function boot(IBootContext $context): void {
	}
}
