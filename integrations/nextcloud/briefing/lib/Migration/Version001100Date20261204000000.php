<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Dirk Holtwick
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Briefing\Migration;

use Closure;
use OCP\DB\ISchemaWrapper;
use OCP\DB\Types;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

/**
 * 1.1.0: each room remembers its service (Services key). Existing rooms keep
 * null and follow the admin default, as before.
 */
class Version001100Date20261204000000 extends SimpleMigrationStep {
	public function changeSchema(IOutput $output, Closure $schemaClosure, array $options): ?ISchemaWrapper {
		/** @var ISchemaWrapper $schema */
		$schema = $schemaClosure();
		$table = $schema->getTable('briefing_rooms');
		if ($table->hasColumn('service')) {
			return null;
		}
		$table->addColumn('service', Types::STRING, ['notnull' => false, 'length' => 10]);
		return $schema;
	}
}
