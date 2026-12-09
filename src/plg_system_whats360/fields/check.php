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

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Registry\Registry;
use Whats360\Plugin\System\Whats360\Service\Ai;

/**
 * The line under a setting that says whether the saved value can work.
 *
 * A token that is missing, a device id with a space in it, a HookURL that is not
 * https, a Gemini key that does not start with AIza: each of those makes every
 * send fail, and until now the owner found out from the log or not at all. The
 * line sits under the field it judges, and it reads the saved value, because
 * that is the value the next order will use.
 *
 * @since  1.5.18
 */
class JFormFieldCheck extends FormField
{
	/**
	 * Field type.
	 *
	 * @var    string
	 * @since  1.5.18
	 */
	protected $type = 'Check';

	/**
	 * The line.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	protected function getInput(): string
	{
		$target = (string) $this->element['target'];
		$params = $this->pluginParams();
		$value  = trim((string) $params->get($target, ''));

		[$state, $key] = $this->judge($target, $value, $params);

		$class = $state === 'ok' ? 'text-success' : ($state === 'warn' ? 'text-warning' : ($state === 'info' ? 'text-muted' : 'text-danger'));
		$mark  = $state === 'ok' ? '✓' : ($state === 'warn' ? '!' : ($state === 'info' ? 'i' : '✕'));

		return '<div class="small mt-1 ' . $class . '">' . $mark . ' '
			. htmlspecialchars(Text::_($key), ENT_QUOTES, 'UTF-8')
			. '</div>';
	}

	/**
	 * Nothing is stored for this field, and it has no label of its own.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	public function getLabel(): string
	{
		return '';
	}

	/**
	 * What the saved value can and cannot do.
	 *
	 * @param   string    $target  The setting this line judges.
	 * @param   string    $value   The saved value.
	 * @param   Registry  $params  The saved settings.
	 *
	 * @return  array{0: string, 1: string}  State and language key.
	 *
	 * @since   1.5.18
	 */
	private function judge(string $target, string $value, Registry $params): array
	{
		switch ($target) {
			case 'token':
				if ($value === '') {
					return ['error', 'PLG_SYSTEM_WHATS360_CHECK_MISSING'];
				}

				if (\strlen($value) < 20 || preg_match('/\s/', $value)) {
					return ['error', 'PLG_SYSTEM_WHATS360_CHECK_BAD_TOKEN'];
				}

				return ['ok', 'PLG_SYSTEM_WHATS360_CHECK_OK'];

			case 'device':
				if ($value === '') {
					return ['error', 'PLG_SYSTEM_WHATS360_CHECK_MISSING'];
				}

				if (!preg_match('/^[A-Za-z0-9._\-]+$/', $value)) {
					return ['error', 'PLG_SYSTEM_WHATS360_CHECK_BAD_DEVICE'];
				}

				return ['ok', 'PLG_SYSTEM_WHATS360_CHECK_OK'];

			case 'hook_url':
				if ((string) $params->get('mode', 'api') !== 'hookurl') {
					return ['info', 'PLG_SYSTEM_WHATS360_CHECK_NOT_USED'];
				}

				if ($value === '') {
					return ['error', 'PLG_SYSTEM_WHATS360_CHECK_MISSING'];
				}

				if (stripos($value, 'https://') !== 0 || !str_contains((string) parse_url($value, PHP_URL_HOST), '.')) {
					return ['error', 'PLG_SYSTEM_WHATS360_CHECK_BAD_URL'];
				}

				return ['ok', 'PLG_SYSTEM_WHATS360_CHECK_OK'];

			case 'ai_key':
				if (!(int) $params->get('ai_enabled', 0)) {
					return ['info', 'PLG_SYSTEM_WHATS360_CHECK_NOT_USED'];
				}

				if ($value === '') {
					return ['error', 'PLG_SYSTEM_WHATS360_CHECK_MISSING'];
				}

				if (!str_starts_with($value, 'AIza')) {
					return ['warn', 'PLG_SYSTEM_WHATS360_CHECK_BAD_AIKEY'];
				}

				return ['ok', 'PLG_SYSTEM_WHATS360_CHECK_OK'];

			case 'ai_model':
				if ($value === '' || \in_array($value, Ai::MODELS, true)) {
					return ['ok', 'PLG_SYSTEM_WHATS360_CHECK_OK'];
				}

				return ['warn', 'PLG_SYSTEM_WHATS360_CHECK_BAD_MODEL'];
		}

		return ['info', 'PLG_SYSTEM_WHATS360_CHECK_NOT_USED'];
	}

	/**
	 * The saved parameters, which are the ones the next order will use.
	 *
	 * @return  Registry
	 *
	 * @since   1.5.18
	 */
	private function pluginParams(): Registry
	{
		$plugin = PluginHelper::getPlugin('system', 'whats360');

		return new Registry($plugin && !empty($plugin->params) ? $plugin->params : '{}');
	}
}
