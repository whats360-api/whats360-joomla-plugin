<?php
/**
 * @package     Whats360 Order Alerts
 * @subpackage  pkg_whats360_order_alerts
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
use Joomla\CMS\Log\Log;
use Joomla\Database\DatabaseInterface;

/**
 * Package install script.
 *
 * The only job here is to say one thing out loud when it is true: this product
 * needs HikaShop, and on a site without it the plugin installs and then sits
 * there doing nothing. It never blocks the install, never disables anything and
 * never throws. When HikaShop is there it says nothing at all.
 *
 * @since  1.2.3
 */
class Pkg_Whats360_order_alertsInstallerScript
{
	/**
	 * Runs after the package's extensions have been installed.
	 *
	 * @param   string  $type     Install type.
	 * @param   object  $adapter  The installer adapter.
	 *
	 * @return  bool
	 *
	 * @since   1.2.3
	 */
	public function postflight($type, $adapter)
	{
		// Joomla runs postflight as the last step of an uninstall too, with the
		// route as $type. Enabling a plugin that has just been removed and telling
		// the owner it is ready to use would both be untrue.
		if ($type === 'uninstall') {
			return true;
		}

		// A fresh install should be ready to work, not waiting for someone to find
		// the plugin and switch it on. With empty settings the worst it can do is
		// write a skipped row that says why, which is the behaviour we want.
		$this->migrateParams();
		$this->disableOldPlugin();
		$this->enablePlugin();
		$this->dropPluginUpdateSite();

		if ($this->hasHikaShop()) {
			// One line, because a fresh install otherwise lands on an empty settings
			// screen with no idea what to fill in.
			try {
				Factory::getApplication()->enqueueMessage(
					'Whats360 Order Alerts is installed and enabled. Open System -> Manage -> Plugins, filter for "Whats360", '
					. 'open "Whats360 Order Alerts", fill in the API token and the device, then press "Send a test and show the answer" to send one real message.',
					'info'
				);
			} catch (\Throwable $e) {
				// A message that cannot be shown is not a reason to fail an install.
			}

			return true;
		}

		try {
			Factory::getApplication()->enqueueMessage(
				'Whats360 Order Alerts is installed, but no supported store was found on this site. Nothing will be sent until a store is installed: '
				. 'HikaShop is the supported store, and its bridge is included in this package; any other store or extension can send through the onWhats360OrderAlert event. '
				. 'Then fill in the API token and the device under System -> Manage -> Plugins -> "Whats360 Order Alerts".',
				'warning'
			);
		} catch (\Throwable $e) {
			// A message that cannot be shown is not a reason to fail an install.
		}

		return true;
	}

	/**
	 * Runs on uninstall, before the package's own extensions are removed.
	 *
	 * The plugin's script removes the same table when it is uninstalled, but the
	 * package is what a customer uninstalls, and this script is the one we know
	 * runs. Both paths use DROP TABLE IF EXISTS, so whichever runs first the
	 * other is harmless.
	 *
	 * @param   object  $adapter  The installer adapter.
	 *
	 * @return  bool
	 *
	 * @since   1.2.3
	 */
	public function uninstall($adapter)
	{
		$this->dropLogTable();

		return true;
	}

	/**
	 * Remove the log table if it is still there.
	 *
	 * @return  void
	 *
	 * @since   1.2.3
	 */
	private function dropLogTable(): void
	{
		try {
			$db = Factory::getContainer()->get(DatabaseInterface::class);
			$db->setQuery('DROP TABLE IF EXISTS ' . $db->quoteName('#__notivane_order_alerts_log'))->execute();
		} catch (\Throwable $e) {
			// A table that cannot be dropped must not stop the uninstall, and the
			// database's own words are not something to put in front of a shop owner:
			// the screen gets one plain sentence and the log keeps the reason.
			try {
				Log::add('Whats360 Order Alerts: the log table could not be removed: ' . $e->getMessage(), Log::ERROR, 'plg_system_whats360');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}

			try {
				Factory::getApplication()->enqueueMessage(
					'Whats360 Order Alerts: the log table could not be removed. The reason is in the Joomla log.',
					'error'
				);
			} catch (\Throwable $ignored) {
				// A message that cannot be shown is not a reason to fail an uninstall.
			}
		}
	}

	/**
	 * Carry the settings from the old HikaShop plugin over to the system plugin.
	 *
	 * Before 1.4.0 every setting lived in plg_hikashop_notivane. From 1.4.0 the
	 * settings live in the system plugin, and an upgrade that quietly emptied the
	 * token would look like the plugin broke. An owner who has already filled in
	 * the new screen is left alone.
	 *
	 * @return  void
	 *
	 * @since   1.4.0
	 */
	private function migrateParams(): void
	{

		try {
			$db = Factory::getContainer()->get(DatabaseInterface::class);

			$db->setQuery(
				'SELECT ' . $db->quoteName('extension_id') . ', ' . $db->quoteName('params')
				. ' FROM ' . $db->quoteName('#__extensions')
				. ' WHERE ' . $db->quoteName('type') . ' = ' . $db->quote('plugin')
				. ' AND ' . $db->quoteName('folder') . ' = ' . $db->quote('system')
				. ' AND ' . $db->quoteName('element') . ' = ' . $db->quote('whats360'),
				0,
				1
			);
			$target = $db->loadAssoc();

			if (!\is_array($target)) {

				return;
			}

			$current = trim((string) $target['params']);

			$db->setQuery(
				'SELECT ' . $db->quoteName('params')
				. ' FROM ' . $db->quoteName('#__extensions')
				. ' WHERE ' . $db->quoteName('type') . ' = ' . $db->quote('plugin')
				. ' AND ' . $db->quoteName('folder') . ' = ' . $db->quote('hikashop')
				. ' AND ' . $db->quoteName('element') . ' = ' . $db->quote('notivane'),
				0,
				1
			);
			$old = trim((string) $db->loadResult());

			if ($old === '' || $old === '{}' || $old === '[]') {

				return;
			}

			// A new plugin row already carries the defaults from its manifest, so
			// "the row is empty" is never true here. The settings that matter are
			// the ones the owner typed: the token, the device, the numbers and the
			// message texts. Each one is copied only when the new row has nothing
			// of its own, so a value the owner has already entered here wins.
			$oldValues = json_decode($old, true);
			$newValues = json_decode($current, true);

			if (!\is_array($oldValues)) {

				return;
			}

			if (!\is_array($newValues)) {
				$newValues = [];
			}

			$moved = 0;

			foreach ($oldValues as $key => $value) {
				$hasOwn = \array_key_exists($key, $newValues)
					&& $newValues[$key] !== ''
					&& $newValues[$key] !== []
					&& $newValues[$key] !== null;

				if ($hasOwn) {
					continue;
				}

				$newValues[$key] = $value;
				$moved++;
			}

			if ($moved < 1) {

				return;
			}

			$db->setQuery(
				'UPDATE ' . $db->quoteName('#__extensions')
				. ' SET ' . $db->quoteName('params') . ' = ' . $db->quote(json_encode($newValues))
				. ' WHERE ' . $db->quoteName('extension_id') . ' = ' . (int) $target['extension_id']
			)->execute();

		} catch (\Throwable $e) {
			// An upgrade that cannot move the settings is still an upgrade, but the
			// owner is told, because an empty settings screen looks like a fault.
			try {
				Factory::getApplication()->enqueueMessage(
					'Whats360 Order Alerts: the settings from the previous version could not be moved automatically ('
					. $e->getMessage() . '). Open the plugin and enter the token and the numbers again.',
					'warning'
				);
			} catch (\Throwable $ignored) {
			}
		}
	}

	/**
	 * Switch off the pre-1.4.0 plugin.
	 *
	 * It is still installed on sites that upgraded, and with the new bridge also
	 * listening to the same HikaShop events, two plugins would send two messages
	 * for one order. Disabled, not deleted: the files stay until the owner removes
	 * the old plugin themselves.
	 *
	 * @return  void
	 *
	 * @since   1.4.0
	 */
	private function disableOldPlugin(): void
	{
		try {
			$db = Factory::getContainer()->get(DatabaseInterface::class);
			$db->setQuery(
				'UPDATE ' . $db->quoteName('#__extensions')
				. ' SET ' . $db->quoteName('enabled') . ' = 0'
				. ' WHERE ' . $db->quoteName('type') . ' = ' . $db->quote('plugin')
				. ' AND ' . $db->quoteName('folder') . ' = ' . $db->quote('hikashop')
				. ' AND ' . $db->quoteName('element') . ' = ' . $db->quote('notivane')
			)->execute();
		} catch (\Throwable $e) {
			// Nothing here is worth failing an install over.
		}
	}

	private function enablePlugin(): void
	{
		try {
			$db = Factory::getContainer()->get(DatabaseInterface::class);
			$db->setQuery(
				'UPDATE ' . $db->quoteName('#__extensions')
				. ' SET ' . $db->quoteName('enabled') . ' = 1'
				. ' WHERE ' . $db->quoteName('type') . ' = ' . $db->quote('plugin')
				. ' AND ' . $db->quoteName('element') . ' = ' . $db->quote('whats360')
				. ' AND ' . $db->quoteName('folder') . ' IN (' . $db->quote('system') . ', ' . $db->quote('hikashop') . ')'
			)->execute();
		} catch (\Throwable $e) {
			// An install that cannot enable the plugin is still a valid install.
		}
	}

	/**
	 * Remove the update site the plugin used to declare for itself.
	 *
	 * Only the package registers an update site now, so a site that installed an
	 * earlier build must not keep a second entry pointing at the same URL. The
	 * plugin's own extension id is used, so the package's entry is never touched.
	 *
	 * @return  void
	 *
	 * @since   1.2.3
	 */
	private function dropPluginUpdateSite(): void
	{
		try {
			$db = Factory::getContainer()->get(DatabaseInterface::class);

			$query = $db->getQuery(true)
				->select($db->quoteName('extension_id'))
				->from($db->quoteName('#__extensions'))
				->where($db->quoteName('type') . ' = ' . $db->quote('plugin'))
				->where($db->quoteName('element') . ' = ' . $db->quote('notivane'))
				->where($db->quoteName('folder') . ' = ' . $db->quote('hikashop'));
			$db->setQuery($query);
			$extensionId = (int) $db->loadResult();

			if ($extensionId < 1) {
				return;
			}

			$query = $db->getQuery(true)
				->select($db->quoteName('update_site_id'))
				->from($db->quoteName('#__update_sites_extensions'))
				->where($db->quoteName('extension_id') . ' = :eid')
				->bind(':eid', $extensionId, \Joomla\Database\ParameterType::INTEGER);
			$db->setQuery($query);
			$siteIds = (array) $db->loadColumn();

			if ($siteIds === []) {
				return;
			}

			$query = $db->getQuery(true)
				->delete($db->quoteName('#__update_sites_extensions'))
				->whereIn($db->quoteName('update_site_id'), $siteIds);
			$db->setQuery($query)->execute();

			foreach ($siteIds as $siteId) {
				$query = $db->getQuery(true)
					->select('COUNT(*)')
					->from($db->quoteName('#__update_sites_extensions'))
					->where($db->quoteName('update_site_id') . ' = :sid')
					->bind(':sid', $siteId, \Joomla\Database\ParameterType::INTEGER);
				$db->setQuery($query);

				if ((int) $db->loadResult() === 0) {
					$query = $db->getQuery(true)
						->delete($db->quoteName('#__update_sites'))
						->where($db->quoteName('id') . ' = :sid')
						->bind(':sid', $siteId, \Joomla\Database\ParameterType::INTEGER);
					$db->setQuery($query)->execute();
				}
			}
		} catch (\Throwable $e) {
			// A leftover update entry is untidy, not a reason to fail an install.
		}
	}

	/**
	 * Whether HikaShop is on this site.
	 *
	 * @return  bool
	 *
	 * @since   1.2.3
	 */
	private function hasHikaShop(): bool
	{
		if (class_exists('hikashop')) {
			return true;
		}

		if (is_dir(JPATH_ROOT . '/components/com_hikashop')) {
			return true;
		}

		return is_dir(JPATH_ADMINISTRATOR . '/components/com_hikashop');
	}
}
