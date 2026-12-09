<?php
/**
 * @package     Whats360 Order Alerts
 * @subpackage  com_notivane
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

namespace Notivane\Component\Notivane\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\Database\DatabaseInterface;

/**
 * Reads the plugin's log table. Read only: this model never writes, updates or deletes.
 *
 * @since  1.0.0
 */
class LogsModel extends BaseDatabaseModel
{
	/**
	 * Newest rows first.
	 *
	 * @param   int     $limit   How many rows.
	 * @param   string  $status  Optional status filter: sent, failed, skipped, or empty for all.
	 *
	 * @return  array<int, object>
	 *
	 * @since   1.0.0
	 */
	public function getRows(int $limit = 100, string $status = ''): array
	{
		try {
			$db    = Factory::getContainer()->get(DatabaseInterface::class);
			$query = $db->getQuery(true)
				->select('*')
				->from($db->quoteName('#__notivane_order_alerts_log'));

			if ($status !== '') {
				$query->where($db->quoteName('status') . ' = :status')
					->bind(':status', $status);
			}

			$query->order($db->quoteName('id') . ' DESC');
			$db->setQuery($query, 0, $limit);

			return (array) $db->loadObjectList();
		} catch (\Throwable $e) {
			// The owner reads one translated sentence; the database's own words
			// go to the Joomla log, where they are useful and not on the screen.
			Log::add('Whats360 Order Alerts: the log table could not be read: ' . $e->getMessage(), Log::ERROR, 'com_notivane');
			$this->setError(Text::_('COM_NOTIVANE_ERROR_DB'));

			return [];
		}
	}

	/**
	 * Counts per status.
	 *
	 * @return  array<string, int>
	 *
	 * @since   1.0.0
	 */
	public function getCounts(): array
	{
		$counts = ['sent' => 0, 'failed' => 0, 'skipped' => 0];

		try {
			$db    = Factory::getContainer()->get(DatabaseInterface::class);
			$query = $db->getQuery(true)
				->select($db->quoteName('status') . ', COUNT(*) AS ' . $db->quoteName('total'))
				->from($db->quoteName('#__notivane_order_alerts_log'))
				->group($db->quoteName('status'));
			$db->setQuery($query);

			foreach ((array) $db->loadObjectList() as $row) {
				$counts[(string) $row->status] = (int) $row->total;
			}
		} catch (\Throwable $e) {
			Log::add('Whats360 Order Alerts: the log counts could not be read: ' . $e->getMessage(), Log::ERROR, 'com_notivane');
			$this->setError(Text::_('COM_NOTIVANE_ERROR_DB'));
		}

		return $counts;
	}
}
