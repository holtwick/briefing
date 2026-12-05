<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Briefing\Controller;

use OCA\Briefing\AppInfo\Application;
use OCA\Briefing\Db\Room;
use OCA\Briefing\Db\RoomMapper;
use OCA\Briefing\Service\BriefingLink;
use OCA\Briefing\Service\ServiceCards;
use OCA\Briefing\Service\Services;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Db\DoesNotExistException;
use OCP\AppFramework\Http\Attribute\NoAdminRequired;
use OCP\AppFramework\Http\Attribute\NoCSRFRequired;
use OCP\AppFramework\Http\RedirectResponse;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\IGroupManager;
use OCP\IL10N;
use OCP\IRequest;
use OCP\IURLGenerator;
use OCP\IUser;
use OCP\IUserSession;
use OCP\Util;

/**
 * The room list: create rooms, share them with a group, open them.
 * The owner opens a moderated room as moderator; group members and guests
 * join as participants.
 */
class PageController extends Controller {
	public function __construct(
		IRequest $request,
		private RoomMapper $rooms,
		private IUserSession $session,
		private IGroupManager $groups,
		private Services $services,
		private IURLGenerator $urls,
		private IL10N $l,
	) {
		parent::__construct(Application::APP_ID, $request);
	}

	#[NoAdminRequired]
	#[NoCSRFRequired]
	public function index(): TemplateResponse {
		$user = $this->user();
		$uid = $user->getUID();
		$groups = $this->groupsOf($user);
		$available = $this->services->available();
		$cards = ServiceCards::all($this->l, $this->services->customUrl());
		$color = $this->services->roomColor();
		$list = [];
		foreach ($this->rooms->findVisible($uid, array_keys($groups)) as $room) {
			$own = $room->getOwnerUid() === $uid;
			$instance = $this->services->url($room->getService());
			$key = $room->getModeratorKey();
			$participant = BriefingLink::url($instance, $room->getRoom(), $room->getSecret(), null, $room->getMode(), BriefingLink::REF, $color);
			$list[] = [
				'id' => $room->getId(),
				'title' => $room->getTitle(),
				'own' => $own,
				'moderated' => (bool)$key,
				// No column: the choice is the mark in the room's secret
				'quantum' => BriefingLink::isQuantum((string)$room->getSecret()),
				'group' => $room->getGroupId() ? ($groups[$room->getGroupId()] ?? $room->getGroupId()) : null,
				// Where the room opens, shown when there is more than one place
				'host' => count($available) > 1 ? ServiceCards::host($instance) : null,
				'join' => $own && $key
					? BriefingLink::url($instance, $room->getRoom(), $room->getSecret(), $key, $room->getMode(), BriefingLink::REF, $color)
					: $participant,
				// Only the owner hands out links; group members find the room here
				'guest' => $own ? $participant : null,
				'deleteUrl' => $own ? $this->urls->linkToRoute('briefing.page.delete', ['id' => $room->getId()]) : null,
			];
		}
		Util::addScript(Application::APP_ID, 'briefing-main');
		Util::addStyle(Application::APP_ID, 'style');
		return new TemplateResponse(Application::APP_ID, 'index', [
			'rooms' => $list,
			'groups' => $groups,
			'services' => array_intersect_key($cards, array_flip($available)),
			'service' => $available[0],
			'host' => ServiceCards::host($this->services->url(null)),
			'createUrl' => $this->urls->linkToRoute('briefing.page.create'),
		]);
	}

	#[NoAdminRequired]
	public function create(string $title = '', string $moderated = '', string $mode = 'video', string $groupId = '',
			string $service = '', string $quantum = ''): RedirectResponse {
		$user = $this->user();
		$title = trim($title) !== '' ? mb_substr(trim($title), 0, 255) : $this->l->t('Video room');
		$groupId = array_key_exists($groupId, $this->groupsOf($user)) ? $groupId : null;

		$room = new Room();
		$room->setOwnerUid($user->getUID());
		$room->setTitle($title);
		$room->setRoom(BriefingLink::roomName($title));
		$room->setMode($mode === 'chat' ? 'chat' : 'video');
		$room->setGroupId($groupId);
		$available = $this->services->available();
		$room->setService(in_array($service, $available, true) ? $service : $available[0]);
		$room->setCreatedAt(time());
		if ($moderated !== '') {
			$key = BriefingLink::newModeratorKey();
			$room->setModeratorKey($key['key']);
			$room->setSecret(BriefingLink::newSecret($key['hash'], $quantum !== ''));
		} else {
			$room->setModeratorKey(null);
			$room->setSecret(BriefingLink::newSecret(null, $quantum !== ''));
		}
		$this->rooms->insert($room);
		return $this->toIndex();
	}

	#[NoAdminRequired]
	public function delete(int $id): RedirectResponse {
		try {
			$this->rooms->delete($this->rooms->findOwned($id, $this->user()->getUID()));
		} catch (DoesNotExistException) {
			// Not the user's room, or gone already
		}
		return $this->toIndex();
	}

	private function user(): IUser {
		$user = $this->session->getUser();
		if (!$user) {
			throw new \RuntimeException('not logged in');
		}
		return $user;
	}

	/** @return array<string, string> group id => display name */
	private function groupsOf(IUser $user): array {
		$out = [];
		foreach ($this->groups->getUserGroups($user) as $group) {
			$out[$group->getGID()] = $group->getDisplayName();
		}
		asort($out);
		return $out;
	}

	private function toIndex(): RedirectResponse {
		return new RedirectResponse($this->urls->linkToRoute('briefing.page.index'));
	}
}
