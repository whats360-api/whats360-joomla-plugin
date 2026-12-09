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
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;
use Whats360\Plugin\System\Whats360\Service\Notice;
use Joomla\Database\DatabaseInterface;

/**
 * Read-only panel: the newest row of the plugin's log table.
 *
 * It exists so an owner can see whether the last order attempt was written and
 * what the service answered, without a second screen and without the plugin
 * exposing any URL of its own.
 *
 * @since  1.1.1
 */
class JFormFieldLastAttempt extends FormField
{
	/**
	 * Field type.
	 *
	 * @var    string
	 * @since  1.1.1
	 */
	protected $type = 'LastAttempt';

	/**
	 * Render the panel.
	 *
	 * @return  string
	 *
	 * @since   1.1.1
	 */
	protected function getInput(): string
	{
		try {
			$db    = Factory::getContainer()->get(DatabaseInterface::class);
			$query = $db->getQuery(true)
				->select('*')
				->from($db->quoteName('#__notivane_order_alerts_log'))
				->order($db->quoteName('id') . ' DESC');
			$db->setQuery($query, 0, 1);
			$row = $db->loadAssoc();
		} catch (\Throwable $e) {
			// A database error names the table, the host and sometimes the user. That
			// belongs in the log, not on a screen a shop owner reads, so the panel says
			// what happened and the reason goes where the reason goes.
			try {
				Log::add('Whats360 Order Alerts: the log table could not be read: ' . $e->getMessage(), Log::ERROR, 'plg_system_whats360');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}

			return Notice::warn(Text::_('PLG_SYSTEM_WHATS360_LAST_ERROR'));
		}

		if (!$row) {
			return Notice::info(Text::_('PLG_SYSTEM_WHATS360_LAST_NONE'));
		}

		$html = '<table class="table table-sm table-striped"><tbody>';

		foreach ($row as $key => $value) {
			$html .= '<tr><th scope="row">' . htmlspecialchars((string) $key, ENT_QUOTES, 'UTF-8') . '</th><td><code>'
				. htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') . '</code></td></tr>';
		}

		$html .= '</tbody></table>';

		return $html;
	}
}
