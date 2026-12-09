<?php
/**
 * @package     Whats360 Order Alerts
 * @subpackage  plg_system_whats360
 *
 * @copyright   (C) 2026 Whats360
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 *
 * This program is free software: you can redistribute it and/or modify it under
 * the terms of the GNU General Public License as published by the Free Software
 * Foundation, either version 2 of the License, or (at your option) any later
 * version. It is distributed in the hope that it will be useful, but WITHOUT ANY
 * WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR
 * A PARTICULAR PURPOSE. See LICENSE.txt in this package, or
 * <https://www.gnu.org/licenses/old-licenses/gpl-2.0.html>, for the full text.
 *
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;
use Joomla\Database\DatabaseInterface;

/**
 * Creates the log table when the plugin is installed and removes it when the
 * plugin is uninstalled, together with the settings Joomla stored for it.
 *
 * @since  1.0.0
 */
final class PlgSystemWhats360InstallerScript implements InstallerScriptInterface
{
	/**
	 * Runs before the files are copied.
	 *
	 * @param   InstallerAdapter  $adapter  The installer adapter.
	 *
	 * @return  boolean
	 *
	 * @since   1.0.0
	 */
	public function preflight(string $type, InstallerAdapter $adapter): bool
	{
		return true;
	}

	/**
	 * Creates the log table. Called on install and on update, so an update
	 * never loses the rows already written.
	 *
	 * @param   InstallerAdapter  $adapter  The installer adapter.
	 *
	 * @return  boolean
	 *
	 * @since   1.0.0
	 */
	public function postflight(string $type, InstallerAdapter $adapter): bool
	{
		// Joomla runs postflight as the last step of an uninstall too, with the
		// route as $type. Creating the table there would undo the drop that just
		// happened, and the site would keep an empty table for ever.
		if ($type !== 'uninstall') {
			$this->createTable();

			// The last step of an install or an update, and the one place that is
			// certain to run after the plugin is registered: the task is added here
			// as well, and scheduleTask() adds nothing when the task is already
			// there, so the three call sites can never produce two tasks.
			$this->scheduleTask();
		}

		return true;
	}

	/**
	 * Runs on install, after the files are in place.
	 *
	 * The log table is created here, and the automatic retry is put on the
	 * scheduler here as well as on update: a site that installs this package for
	 * the first time has to get the task without waiting for a later update.
	 * scheduleTask() looks for an existing task first, so an install followed by
	 * an update adds it once.
	 *
	 * @param   InstallerAdapter  $adapter  The installer adapter.
	 *
	 * @return  boolean
	 *
	 * @since   1.0.0
	 */
	public function install(InstallerAdapter $adapter): bool
	{
		$this->createTable();
		$this->scheduleTask();

		return true;
	}

	/**
	 * Runs on update.
	 *
	 * @param   InstallerAdapter  $adapter  The installer adapter.
	 *
	 * @return  boolean
	 *
	 * @since   1.0.0
	 */
	public function update(InstallerAdapter $adapter): bool
	{
		$this->createTable();
		$this->scheduleTask();

		return true;
	}

	/**
	 * Runs on uninstall, after Joomla has removed the files and the settings.
	 *
	 * @param   InstallerAdapter  $adapter  The installer adapter.
	 *
	 * @return  boolean
	 *
	 * @since   1.0.0
	 */
	public function uninstall(InstallerAdapter $adapter): bool
	{
		// The automatic retry goes with the plugin: a task pointing at a routine
		// nobody offers any more would fail on every run.
		$this->removeTask();

		// One DROP, in one place. The package's own script removes the table, and
		// the manifest's uninstall SQL removes it again for a site that removes
		// only this plugin; a third statement here was a third place to keep in
		// step for no gain.
		return true;
	}

	/**
	 * Create the log table if it is not there yet.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	private function createTable(): void
	{
		$db = Factory::getContainer()->get(DatabaseInterface::class);

		// The table is written in the syntax of the database this site runs on.
		// AUTO_INCREMENT, UNSIGNED, the KEY clause and the charset are MySQL
		// words: on any other database the statement is a syntax error, and before
		// this was guarded that error stopped the whole installation.
		if ($db->getServerType() !== 'mysql') {
			$sql = 'CREATE TABLE IF NOT EXISTS ' . $db->quoteName('#__notivane_order_alerts_log') . ' (
				' . $db->quoteName('id') . ' SERIAL NOT NULL,
				' . $db->quoteName('created') . ' TIMESTAMP NULL DEFAULT NULL,
				' . $db->quoteName('event') . ' VARCHAR(40) NOT NULL DEFAULT \'\',
				' . $db->quoteName('order_id') . ' INTEGER NOT NULL DEFAULT 0,
				' . $db->quoteName('recipient') . ' VARCHAR(190) NOT NULL DEFAULT \'\',
				' . $db->quoteName('status') . ' VARCHAR(20) NOT NULL DEFAULT \'\',
				' . $db->quoteName('http_code') . ' INTEGER NOT NULL DEFAULT 0,
				' . $db->quoteName('message') . ' TEXT NULL,
				' . $db->quoteName('reason') . ' TEXT NULL,
				' . $db->quoteName('response') . ' TEXT NULL,
				' . $db->quoteName('customer_name') . ' VARCHAR(190) NOT NULL DEFAULT \'\',
				' . $db->quoteName('attempts') . ' INTEGER NOT NULL DEFAULT 0,
				' . $db->quoteName('next_try') . ' TIMESTAMP NULL DEFAULT NULL,
				PRIMARY KEY (' . $db->quoteName('id') . ')
			)';

			try {
				$db->setQuery($sql)->execute();
				$db->setQuery(
					'CREATE INDEX IF NOT EXISTS ' . $db->quoteName('idx_order') . ' ON '
					. $db->quoteName('#__notivane_order_alerts_log')
					. ' (' . $db->quoteName('order_id') . ', ' . $db->quoteName('event') . ')'
				)->execute();
			} catch (\Throwable $e) {
				$this->report('PLG_SYSTEM_WHATS360_INSTALL_TABLE_FAILED', $e);
			}

			$this->ensureColumns();

			return;
		}

		$charset = 'DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

		$sql = 'CREATE TABLE IF NOT EXISTS ' . $db->quoteName('#__notivane_order_alerts_log') . ' (
			' . $db->quoteName('id') . ' INT UNSIGNED NOT NULL AUTO_INCREMENT,
			' . $db->quoteName('created') . ' DATETIME NULL DEFAULT NULL,
			' . $db->quoteName('event') . ' VARCHAR(40) NOT NULL DEFAULT \'\',
			' . $db->quoteName('order_id') . ' INT UNSIGNED NOT NULL DEFAULT 0,
			' . $db->quoteName('recipient') . ' VARCHAR(190) NOT NULL DEFAULT \'\',
			' . $db->quoteName('status') . ' VARCHAR(20) NOT NULL DEFAULT \'\',
			' . $db->quoteName('http_code') . ' INT NOT NULL DEFAULT 0,
			' . $db->quoteName('message') . ' TEXT NULL,
			' . $db->quoteName('reason') . ' TEXT NULL,
			' . $db->quoteName('response') . ' TEXT NULL,
			' . $db->quoteName('customer_name') . ' VARCHAR(190) NOT NULL DEFAULT \'\',
			' . $db->quoteName('attempts') . ' INT NOT NULL DEFAULT 0,
			' . $db->quoteName('next_try') . ' DATETIME NULL DEFAULT NULL,
			PRIMARY KEY (' . $db->quoteName('id') . '),
			KEY ' . $db->quoteName('idx_order') . ' (' . $db->quoteName('order_id') . ', ' . $db->quoteName('event') . ')
		) ' . $charset;

		try {
			$db->setQuery($sql)->execute();
		} catch (\Throwable $e) {
			// An install that cannot create the table is still an install: the plugin
			// loads, the settings screen works, and every send writes a row that goes
			// nowhere. Failing the whole installation with an exception on the screen
			// would leave the owner with a plugin half installed and no sentence that
			// says why, so the reason is reported and the install goes on.
			$this->report('PLG_SYSTEM_WHATS360_INSTALL_TABLE_FAILED', $e);
		}

		$this->ensureColumns();
	}

	/**
	 * Say something went wrong, on the screen and in the log.
	 *
	 * @param   string  $message  What happened, in plain words.
	 *
	 * @return  void
	 *
	 * @since   1.5.18
	 */
	private function report(string $key, ?\Throwable $e = null): void
	{
		$message = self::say($key);

		try {
			Log::add('Whats360 Order Alerts: ' . $key . ($e ? ' ' . $e->getMessage() : ''), Log::ERROR, 'plg_system_whats360');
		} catch (\Throwable $ignored) {
			// Nothing else to do.
		}

		try {
			// The screen gets the sentence without the database's own words: an
			// installer that prints a driver error leaves the owner with a message
			// they cannot act on.
			Factory::getApplication()->enqueueMessage($message, 'error');
		} catch (\Throwable $ignored) {
			// A message that cannot be shown is not a reason to fail an install.
		}
	}

	/**
	 * Add columns that newer versions need, without touching the rows already there.
	 *
	 * @return  void
	 *
	 * @since   1.2.3
	 */
	private function ensureColumns(): void
	{
		$db      = Factory::getContainer()->get(DatabaseInterface::class);
		$table   = '#__notivane_order_alerts_log';
		$columns = [];

		try {
			$columns = (array) $db->getTableColumns($table);
		} catch (\Throwable $e) {
			// If the table cannot be inspected there is nothing safe to do here.
			return;
		}

		if (!isset($columns['attempts'])) {
			$type = $db->getServerType() === 'mysql' ? 'INT NOT NULL DEFAULT 0' : 'INTEGER NOT NULL DEFAULT 0';

			$this->addColumn($table, 'attempts', $type);
		}

		if (!isset($columns['next_try'])) {
			$type = $db->getServerType() === 'mysql' ? 'DATETIME NULL DEFAULT NULL' : 'TIMESTAMP NULL DEFAULT NULL';

			$this->addColumn($table, 'next_try', $type);
		}

		if (!isset($columns['customer_name'])) {
			$this->addColumn($table, 'customer_name', 'VARCHAR(190) NOT NULL DEFAULT \'\'');
		}

		if (!isset($columns['reason'])) {
			$sql = 'ALTER TABLE ' . $db->quoteName($table)
				. ' ADD COLUMN ' . $db->quoteName('reason') . ' TEXT NULL';

			try {
				$db->setQuery($sql)->execute();
			} catch (\Throwable $e) {
				// An older database that refuses the change keeps working; the
				// column is written by name and simply goes missing.
			}
		}
	}

	/**
	 * Add one column, and never let a refusal stop the installation.
	 *
	 * @param   string  $table  Table name.
	 * @param   string  $name   Column name.
	 * @param   string  $type   Column type in this database's own words.
	 *
	 * @return  void
	 *
	 * @since   1.5.18
	 */
	private function addColumn(string $table, string $name, string $type): void
	{
		try {
			$db = Factory::getContainer()->get(DatabaseInterface::class);
			$db->setQuery(
				'ALTER TABLE ' . $db->quoteName($table) . ' ADD COLUMN ' . $db->quoteName($name) . ' ' . $type
			)->execute();
		} catch (\Throwable $e) {
			// An older database that refuses the change keeps working: the column is
			// written by name and the retry simply finds nothing to do.
			try {
				Log::add('Whats360 Order Alerts: the column ' . $name . ' could not be added: ' . $e->getMessage(), Log::ERROR, 'plg_system_whats360');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}
		}
	}

	/**
	 * Put the automatic retry on the site's own scheduler, once.
	 *
	 * The task is created through com_scheduler's own model, so the cron rule and
	 * the next run time are the ones Joomla computes for every other task. A site
	 * where that fails still installs; the two buttons on the log screen work
	 * either way, and the reason is written to the log.
	 *
	 * @return  void
	 *
	 * @since   1.5.18
	 */
	private function scheduleTask(): void
	{
		try {
			$db    = Factory::getContainer()->get(DatabaseInterface::class);
			$query = $db->getQuery(true)
				->select('COUNT(*)')
				->from($db->quoteName('#__scheduler_tasks'))
				->where($db->quoteName('type') . ' = ' . $db->quote('plg_system_whats360.retry'));

			if ((int) $db->setQuery($query)->loadResult() > 0) {
				return;
			}

			$model = Factory::getApplication()
				->bootComponent('com_scheduler')
				->getMVCFactory()
				->createModel('Task', 'Administrator', ['ignore_request' => true]);

			$model->save(
				[
					'title'           => Text::_('PLG_SYSTEM_WHATS360_TASK_RETRY_TITLE'),
					'type'            => 'plg_system_whats360.retry',
					'execution_rules' => ['rule-type' => 'interval-minutes', 'interval-minutes' => '10'],
					'state'           => 1,
					'params'          => [],
					'note'            => Text::_('PLG_SYSTEM_WHATS360_TASK_RETRY_DESC'),
				]
			);
		} catch (\Throwable $e) {
			try {
				Log::add('Whats360 Order Alerts: the retry task could not be added to the scheduler: ' . $e->getMessage(), Log::ERROR, 'plg_system_whats360');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}
		}
	}

	/**
	 * Take the automatic retry off the scheduler again.
	 *
	 * @return  void
	 *
	 * @since   1.5.18
	 */
	private function removeTask(): void
	{
		try {
			$db    = Factory::getContainer()->get(DatabaseInterface::class);
			$query = $db->getQuery(true)
				->delete($db->quoteName('#__scheduler_tasks'))
				->where($db->quoteName('type') . ' = ' . $db->quote('plg_system_whats360.retry'));
			$db->setQuery($query)->execute();
		} catch (\Throwable $e) {
			// A task left behind on a site without com_scheduler is harmless.
		}
	}

	/**
	 * One sentence for the owner, in the site's own language.
	 *
	 * An installer script can run before the plugin's language file is loaded,
	 * so it is loaded here, once. When that fails the English sentence is better
	 * than a raw language key on the screen.
	 *
	 * @param   string  $key  Language key.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	public static function say(string $key): string
	{
		try {
			Factory::getApplication()->getLanguage()->load('plg_system_whats360', JPATH_PLUGINS . '/system/whats360');
		} catch (\Throwable $ignored) {
			// The fallback below still says something a person can read.
		}

		$text = Text::_($key);

		if ($text === $key) {
			return 'Whats360 Order Alerts: the order log table could not be created or removed. The reason is in the Joomla log.';
		}

		return $text;
	}
}

return new PlgSystemWhats360InstallerScript();
