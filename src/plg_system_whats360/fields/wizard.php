<?php
/**
 * @package     Whats360 Order Alerts
 * @subpackage  plg_system_whats360
 *
 * @copyright   (C) 2026 Whats360
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 *
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Registry\Registry;
use Whats360\Plugin\System\Whats360\Service\Steps;

/**
 * The first-run card, at the top of the settings screen.
 *
 * A fresh install lands on a screen of empty boxes with no order to fill them
 * in. This draws the five steps in that order, with a tick on every step whose
 * saved value is there, and the two links an owner needs to get the values. It
 * needs no state of its own: the settings are the state, so a step turns to a
 * tick the moment it is saved, and the card closes itself when all five are
 * done. The Guide tab draws the same card for anyone who wants it again.
 *
 * @since  1.5.18
 */
class JFormFieldWizard extends FormField
{
	/**
	 * Field type.
	 *
	 * @var    string
	 * @since  1.5.18
	 */
	protected $type = 'Wizard';

	/**
	 * The card.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	protected function getInput(): string
	{
		$plugin = PluginHelper::getPlugin('system', 'whats360');

		return Steps::card(new Registry($plugin && !empty($plugin->params) ? $plugin->params : '{}'));
	}

	/**
	 * The card carries its own heading.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	public function getLabel(): string
	{
		return '';
	}
}
