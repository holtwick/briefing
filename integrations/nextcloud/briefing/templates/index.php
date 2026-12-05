<?php
/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 *
 * @var array $_
 * @var \OCP\IL10N $l
 */
?>
<div id="app-content" class="briefing">
	<div class="briefing__page">
		<h2><?php p($l->t('Briefing video rooms')); ?></h2>
		<p class="briefing__intro">
			<?php p($l->t('Audio, video, chat and files are end-to-end encrypted: no server can read them.')); ?>
			<?php if (count($_['services']) === 1): ?>
				<?php p($l->t('Rooms open on %s.', [$_['host']])); ?>
			<?php endif; ?>
		</p>

		<form class="briefing__create" method="post" action="<?php p($_['createUrl']); ?>">
			<input type="hidden" name="requesttoken" value="<?php p($_['requesttoken']); ?>">
			<label for="briefing-title"><?php p($l->t('Name')); ?></label>
			<input id="briefing-title" type="text" name="title" maxlength="255" placeholder="<?php p($l->t('Video room')); ?>">
			<label for="briefing-group"><?php p($l->t('Share with group')); ?></label>
			<select id="briefing-group" name="groupId">
				<option value=""><?php p($l->t('Nobody (only links)')); ?></option>
				<?php foreach ($_['groups'] as $gid => $name): ?>
					<option value="<?php p($gid); ?>"><?php p($name); ?></option>
				<?php endforeach; ?>
			</select>
			<label for="briefing-mode"><?php p($l->t('Start as')); ?></label>
			<select id="briefing-mode" name="mode">
				<option value="video"><?php p($l->t('Video call')); ?></option>
				<option value="chat"><?php p($l->t('Chat')); ?></option>
			</select>
			<?php if (count($_['services']) > 1): ?>
				<span class="briefing__label"><?php p($l->t('Service')); ?></span>
				<fieldset class="briefing-services briefing-services--compact">
					<legend class="hidden-visually"><?php p($l->t('Service')); ?></legend>
					<?php foreach ($_['services'] as $key => $card): ?>
						<div class="briefing-services__item">
							<input class="briefing-services__radio" type="radio" name="service" id="briefing-service-<?php p($key); ?>" value="<?php p($key); ?>" <?php if ($key === $_['service']) { p('checked'); } ?>>
							<label class="briefing-services__card" for="briefing-service-<?php p($key); ?>">
								<strong><?php p($card['title']); ?></strong>
								<span class="briefing-services__host"><?php p($card['host']); ?></span>
								<span class="briefing-services__text"><?php p($card['text']); ?></span>
							</label>
						</div>
					<?php endforeach; ?>
				</fieldset>
			<?php endif; ?>
			<span class="briefing__check">
				<input id="briefing-moderated" class="checkbox" type="checkbox" name="moderated" value="1" checked>
				<label for="briefing-moderated"><?php p($l->t('Moderated: you give roles, mute and remove participants')); ?></label>
			</span>
			<span class="briefing__check">
				<input id="briefing-quantum" class="checkbox" type="checkbox" name="quantum" value="1">
				<label for="briefing-quantum"><?php p($l->t('Quantum-safe: extra encryption of audio and video, current browsers only')); ?></label>
			</span>
			<button type="submit" class="primary"><?php p($l->t('Create room')); ?></button>
		</form>

		<?php if (!$_['rooms']): ?>
			<p class="briefing__empty"><?php p($l->t('No rooms yet.')); ?></p>
		<?php endif; ?>
		<ul class="briefing__rooms">
			<?php foreach ($_['rooms'] as $room): ?>
				<li class="briefing__room">
					<div class="briefing__room-title">
						<strong><?php p($room['title']); ?></strong>
						<?php if ($room['group']): ?>
							<span class="briefing__meta"><?php p($l->t('Group: %s', [$room['group']])); ?></span>
						<?php endif; ?>
						<?php if ($room['host']): ?>
							<span class="briefing__meta"><?php p($room['host']); ?></span>
						<?php endif; ?>
						<?php if ($room['moderated']): ?>
							<span class="briefing__meta"><?php p($l->t('Moderated')); ?></span>
						<?php endif; ?>
						<?php if ($room['quantum']): ?>
							<span class="briefing__meta"><?php p($l->t('Quantum-safe')); ?></span>
						<?php endif; ?>
					</div>
					<div class="briefing__room-actions">
						<a class="button primary" href="<?php p($room['join']); ?>" target="_blank" rel="noopener noreferrer"><?php p($room['own'] && $room['moderated'] ? $l->t('Join as moderator') : $l->t('Join')); ?></a>
						<?php if ($room['guest']): ?>
							<button type="button" data-briefing-copy="<?php p($room['guest']); ?>" data-briefing-copied="<?php p($l->t('Copied')); ?>"><?php p($l->t('Copy link for guests')); ?></button>
						<?php endif; ?>
						<?php if ($room['deleteUrl']): ?>
							<form method="post" action="<?php p($room['deleteUrl']); ?>" data-briefing-confirm="<?php p($l->t('Delete "%s"? Its links stop working.', [$room['title']])); ?>">
								<input type="hidden" name="requesttoken" value="<?php p($_['requesttoken']); ?>">
								<button type="submit"><?php p($l->t('Delete')); ?></button>
							</form>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
