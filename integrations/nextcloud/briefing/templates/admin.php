<?php
/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 *
 * @var array $_
 * @var \OCP\IL10N $l
 */
?>
<div id="briefing" class="section briefing-admin">
	<h2><?php p($l->t('Briefing')); ?></h2>
	<p class="settings-hint"><?php p($l->t('Where new rooms open. Audio, video and chat are end-to-end encrypted on every service. Rooms keep the service they were made with.')); ?></p>
	<?php if ($_['error']): ?>
		<p class="briefing-admin__error"><?php p($_['error']); ?></p>
	<?php endif; ?>
	<form method="post" action="<?php p($_['saveUrl']); ?>">
		<input type="hidden" name="requesttoken" value="<?php p($_['requesttoken']); ?>">
		<fieldset class="briefing-services">
			<legend class="hidden-visually"><?php p($l->t('Service for new rooms')); ?></legend>
			<?php foreach ($_['services'] as $key => $card): ?>
				<div class="briefing-services__item">
					<input class="briefing-services__radio" type="radio" name="service" id="briefing-service-<?php p($key); ?>" value="<?php p($key); ?>" <?php if ($key === $_['service']) { p('checked'); } ?>>
					<label class="briefing-services__card" for="briefing-service-<?php p($key); ?>">
						<strong><?php p($card['title']); ?></strong>
						<span class="briefing-services__host"><?php p($card['host'] !== '' ? $card['host'] : $l->t('Your own address')); ?></span>
						<span class="briefing-services__text"><?php p($card['text']); ?></span>
					</label>
					<?php if ($key === 'custom'): ?>
						<div class="briefing-services__url">
							<label for="briefing-instance"><?php p($l->t('Address of your Briefing installation, including its room path')); ?></label>
							<input id="briefing-instance" type="text" name="instance" value="<?php p($_['instance']); ?>" placeholder="meet.example.org/room/" autocomplete="url" spellcheck="false">
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</fieldset>
		<p class="briefing-admin__check">
			<input id="briefing-choice" class="checkbox" type="checkbox" name="choice" value="1" <?php if ($_['choice']) { p('checked'); } ?>>
			<label for="briefing-choice"><?php p($l->t('Users can pick another service for each room')); ?></label>
		</p>
		<h3><?php p($l->t('Room color')); ?></h3>
		<p class="settings-hint"><?php p($l->t('Briefing shows buttons, links and selection in this color when a room is opened from here. Participants can still pick their own.')); ?></p>
		<fieldset class="briefing-colors">
			<legend class="hidden-visually"><?php p($l->t('Room color')); ?></legend>
			<p>
				<input id="briefing-color-theme" class="radio" type="radio" name="colorMode" value="theme" <?php if ($_['colorMode'] === 'theme') { p('checked'); } ?>>
				<label for="briefing-color-theme"><?php p($l->t('Nextcloud theme color')); ?></label>
				<?php if ($_['themeColor']): ?>
					<span class="briefing-colors__swatch" style="background-color: <?php p($_['themeColor']); ?>" title="<?php p($_['themeColor']); ?>"></span>
				<?php endif; ?>
			</p>
			<p class="briefing-colors__own">
				<input id="briefing-color-custom" class="radio" type="radio" name="colorMode" value="custom" <?php if ($_['colorMode'] === 'custom') { p('checked'); } ?>>
				<label for="briefing-color-custom"><?php p($l->t('Own color')); ?></label>
				<input id="briefing-color" type="color" name="color" value="<?php p($_['customColor']); ?>" aria-label="<?php p($l->t('Own color')); ?>">
			</p>
			<p>
				<input id="briefing-color-none" class="radio" type="radio" name="colorMode" value="none" <?php if ($_['colorMode'] === 'none') { p('checked'); } ?>>
				<label for="briefing-color-none"><?php p($l->t("Briefing's own blue")); ?></label>
			</p>
		</fieldset>
		<button type="submit" class="primary"><?php p($l->t('Save')); ?></button>
	</form>

	<h3><?php p($l->t('Try it')); ?></h3>
	<p class="settings-hint"><?php p($l->t('Opens a new, empty room on %s with the saved settings, so you see where rooms open and in which color. Save changes first.', [$_['testHost']])); ?></p>
	<a class="button" href="<?php p($_['testUrl']); ?>" target="_blank" rel="noopener noreferrer"><?php p($l->t('Open a test room')); ?></a>
</div>
