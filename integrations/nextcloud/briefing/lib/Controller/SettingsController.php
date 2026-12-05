<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Briefing\Controller;

use OCA\Briefing\AppInfo\Application;
use OCA\Briefing\Service\Services;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\RedirectResponse;
use OCP\IRequest;
use OCP\IURLGenerator;

/**
 * Saves the admin setting; admins only (no NoAdminRequired), CSRF checked.
 */
class SettingsController extends Controller {
	public function __construct(
		IRequest $request,
		private Services $services,
		private IURLGenerator $urls,
	) {
		parent::__construct(Application::APP_ID, $request);
	}

	public function save(string $service = '', string $instance = '', string $choice = '',
			string $colorMode = '', string $color = ''): RedirectResponse {
		$params = ['section' => Application::APP_ID];
		try {
			$this->services->save($service, $instance, $choice !== '', $colorMode, $color);
		} catch (\InvalidArgumentException) {
			$params['briefing_error'] = $service === Services::CUSTOM && trim($instance) === '' ? 'empty' : 'url';
			// Show the form again with the choice that was refused
			$params['briefing_service'] = $service;
		}
		return new RedirectResponse($this->urls->linkToRoute('settings.AdminSettings.index', $params) . '#briefing');
	}
}
