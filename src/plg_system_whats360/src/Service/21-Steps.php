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

namespace Whats360\Plugin\System\Whats360\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Joomla\Registry\Registry;

/**
 * The five steps from a fresh install to a message that arrives.
 *
 * The same list is drawn twice: on top of the settings screen the first time the
 * plugin is opened, and on the Guide tab for anyone who wants it again. It is
 * built from the saved settings, so a step turns to a tick the moment its value
 * is saved, and no state of its own has to be kept.
 *
 * @since  1.5.18
 */
final class Steps
{
	/**
	 * Where an owner gets the token, the device and the account.
	 *
	 * @var    string
	 * @since  1.5.18
	 */
	public const URL_ACCOUNT = 'https://whats360.live/user/';

	/**
	 * Where an owner gets a Gemini API key.
	 *
	 * Opened and checked before it was put here: the address answers 200 and asks
	 * for a Google sign-in, which is where the key is created.
	 *
	 * @var    string
	 * @since  1.5.18
	 */
	public const URL_GEMINI = 'https://aistudio.google.com/app/apikey';

	/**
	 * One step: what it asks for, whether it is done, and where to look.
	 *
	 * @param   Registry  $params  The saved settings.
	 *
	 * @return  array<int, array{label: string, done: bool, anchor: string}>
	 *
	 * @since   1.5.18
	 */
	public static function list(Registry $params): array
	{
		$token      = trim((string) $params->get('token', ''));
		$device     = trim((string) $params->get('device', ''));
		$key        = trim((string) $params->get('ai_key', ''));
		$recipients = trim((string) $params->get('recipients', ''));
		$aiOn       = (int) $params->get('ai_enabled', 0) === 1;

		return [
			[
				'label'  => 'PLG_SYSTEM_WHATS360_WIZARD_STEP1',
				'done'   => $token !== '' && \strlen($token) >= 20 && !preg_match('/\s/', $token),
				'anchor' => 'jform_params_token',
			],
			[
				'label'  => 'PLG_SYSTEM_WHATS360_WIZARD_STEP2',
				'done'   => $device !== '' && (bool) preg_match('/^[A-Za-z0-9._\-]+$/', $device),
				'anchor' => 'jform_params_device',
			],
			[
				'label'  => 'PLG_SYSTEM_WHATS360_WIZARD_STEP3',
				'done'   => !$aiOn || $key !== '',
				'anchor' => 'jform_params_ai_key',
			],
			[
				'label'  => 'PLG_SYSTEM_WHATS360_WIZARD_STEP4',
				'done'   => $recipients !== '',
				'anchor' => 'jform_params_recipients',
			],
			[
				'label'  => 'PLG_SYSTEM_WHATS360_WIZARD_STEP5',
				'done'   => self::sentSomething(),
				'anchor' => 'notivane-test-button',
			],
		];
	}

	/**
	 * Whether this site ever sent a message, which is what step five asks.
	 *
	 * @return  bool
	 *
	 * @since   1.5.18
	 */
	private static function sentSomething(): bool
	{
		try {
			$db    = Factory::getContainer()->get(DatabaseInterface::class);
			$query = $db->getQuery(true)
				->select('COUNT(*)')
				->from($db->quoteName('#__notivane_order_alerts_log'))
				->where($db->quoteName('status') . ' = ' . $db->quote('sent'));

			return (int) $db->setQuery($query, 0, 1)->loadResult() > 0;
		} catch (\Throwable $e) {
			return false;
		}
	}

	/**
	 * The card itself, drawn the same way wherever it appears.
	 *
	 * @param   Registry  $params  The saved settings.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	public static function card(Registry $params): string
	{
		$steps = self::list($params);
		$open  = 0;

		foreach ($steps as $step) {
			if (!$step['done']) {
				$open++;
			}
		}

		$html = '<div class="card mb-3 notivane-wizard"><div class="card-body">'
			. '<h3 class="card-title h5">' . Text::_('PLG_SYSTEM_WHATS360_WIZARD_TITLE') . '</h3>';

		if ($open === 0) {
			return $html . Notice::ok(Text::_('PLG_SYSTEM_WHATS360_WIZARD_DONE'))
				. '<div class="small text-muted">' . Text::_('PLG_SYSTEM_WHATS360_WIZARD_GUIDE') . '</div>'
				. '</div></div>';
		}

		$html .= '<p class="text-muted small">' . Text::_('PLG_SYSTEM_WHATS360_WIZARD_INTRO') . '</p><ol class="list-unstyled mb-3">';

		foreach ($steps as $step) {
			$mark  = $step['done'] ? '<span class="text-success">✓</span>' : '<span class="text-danger">✕</span>';
			$html .= '<li class="mb-1">' . $mark . ' <a href="#' . $step['anchor'] . '">'
				. Text::_($step['label']) . '</a></li>';
		}

		$html .= '</ol><div class="d-flex flex-wrap gap-3 small">'
			. '<a href="' . self::URL_ACCOUNT . '" target="_blank" rel="noopener">'
			. Text::_('PLG_SYSTEM_WHATS360_WIZARD_LINK_WHATS360') . '</a>'
			. '<a href="' . self::URL_GEMINI . '" target="_blank" rel="noopener">'
			. Text::_('PLG_SYSTEM_WHATS360_WIZARD_LINK_GEMINI') . '</a>'
			. '</div></div></div>';

		return $html;
	}
}
