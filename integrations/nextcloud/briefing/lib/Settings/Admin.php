<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Briefing\Settings;

use OCA\Briefing\AppInfo\Application;
use OCA\Briefing\Service\ServiceCards;
use OCA\Briefing\Service\Services;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\IL10N;
use OCP\IRequest;
use OCP\IURLGenerator;
use OCP\Settings\ISettings;
use OCP\Util;

/**
 * Admin setting: the service new rooms open on, the own installation's URL,
 * and whether users pick the service per room.
 */
class Admin implements ISettings {
	public function __construct(
		private Services $services,
		private IRequest $request,
		private IURLGenerator $urls,
		private IL10N $l,
	) {
	}

	public function getForm(): TemplateResponse {
		Util::addStyle(Application::APP_ID, 'style');
		Util::addScript(Application::APP_ID, 'briefing-admin');
		$error = $this->request->getParam('briefing_error');
		$refused = $error ? (string)$this->request->getParam('briefing_service') : '';
		return new TemplateResponse(Application::APP_ID, 'admin', [
			'service' => in_array($refused, Services::ALL, true) ? $refused : $this->services->default(),
			'services' => ServiceCards::all($this->l, $this->services->customUrl()),
			'instance' => $this->services->customUrl(),
			'choice' => $this->services->userChoice(),
			'colorMode' => $this->services->colorMode(),
			'themeColor' => $this->services->themeColor(),
			// The picker needs a value; start from the theme color
			'customColor' => $this->services->customColor() ?: ($this->services->themeColor() ?: '#4385be'),
			'error' => match ($error) {
				'empty' => $this->l->t('Not saved: enter the address of your own Briefing installation.'),
				'url' => $this->l->t('Not saved: the address must be an https URL without query or fragment, e.g. meet.example.org/room/.'),
				default => null,
			},
			'testUrl' => $this->services->testLink(),
			'testHost' => ServiceCards::host($this->services->url(null)),
			'saveUrl' => $this->urls->linkToRoute('briefing.settings.save'),
		], 'blank');
	}

	public function getSection(): string {
		return Application::APP_ID;
	}

	public function getPriority(): int {
		return 50;
	}
}
