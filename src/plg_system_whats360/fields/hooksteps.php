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

use Joomla\CMS\Session\Session;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
use Whats360\Plugin\System\Whats360\Service\Notice;

/**
 * The HookURL setup steps, and a button that sends one test event and shows
 * exactly what the link answered.
 *
 * The steps live on the screen because a receiving link with no Incoming webhook
 * behind it answers 200 and sends nothing, and because the webhook only produces
 * a message when its WhatsApp auto reply box is filled in. Both are silent
 * failures an owner would otherwise never see.
 *
 * @since  1.2.1
 */
class JFormFieldHookSteps extends FormField
{
	/**
	 * Field type.
	 *
	 * @var    string
	 * @since  1.2.1
	 */
	protected $type = 'HookSteps';

	/**
	 * Render the steps and the test button.
	 *
	 * @return  string
	 *
	 * @since   1.2.1
	 */
	protected function getInput(): string
	{
		// Both halves always render. The steps say in their own heading that they
		// are only needed in HookURL mode, which is better than a screen that hides
		// them until someone works out that the mode has to be saved first.
		$html = $this->renderSteps() . $this->renderTestButton();

		// This field must never render nothing. A settings screen that quietly
		// loses its test button is exactly the failure nobody notices.
		if (trim($html) === '') {
			$html = $this->renderTestButton();
		}

		return $html;
	}

	/**
	 * The four HookURL setup steps.
	 *
	 * @return  string
	 *
	 * @since   1.2.3
	 */
	private function renderSteps(): string
	{
		return '<div class="alert alert-info" style="max-width:60em">'
			. '<strong>' . Text::_('PLG_SYSTEM_WHATS360_HOOK_STEPS_TITLE') . '</strong>'
			. '<div class="mt-2">' . Text::_('PLG_SYSTEM_WHATS360_HOOK_STEPS_ONLY') . '</div>'
			. '<ol class="mb-2 mt-2">'
			. '<li>' . Text::_('PLG_SYSTEM_WHATS360_HOOK_STEP1') . '</li>'
			. '<li>' . Text::_('PLG_SYSTEM_WHATS360_HOOK_STEP2') . '</li>'
			. '<li>' . Text::_('PLG_SYSTEM_WHATS360_HOOK_STEP3') . '</li>'
			. '<li>' . Text::_('PLG_SYSTEM_WHATS360_HOOK_STEP4') . '</li>'
			. '</ol>'
			. '<div class="mb-2">' . Text::_('PLG_SYSTEM_WHATS360_HOOK_NOTE_URL') . '</div>'
			. '<div>' . Text::_('PLG_SYSTEM_WHATS360_HOOK_NOTE') . '</div>'
			. '</div>';
	}

	/**
	 * A string as a JavaScript literal.
	 *
	 * @param   string  $text  The text.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	private function js(string $text): string
	{
		return (string) json_encode($text, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
	}

	/**
	 * The test button and the script behind it.
	 *
	 * @return  string
	 *
	 * @since   1.2.3
	 */
	private function renderTestButton(): string
	{
		$id    = 'notivane-test';
		$token = Session::getFormToken();
		$url   = Uri::root() . 'administrator/index.php?option=com_ajax&plugin=whats360&group=system&format=json';

		return '<button type="button" class="btn btn-secondary" id="' . $id . '-button">'
			. Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_BUTTON') . '</button>'
			. '<div class="small text-muted mt-1">' . Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_SAVE_FIRST') . '</div>'
			. '<div id="' . $id . '-out" class="mt-2" style="max-width:60em"></div>'
			. '<script>'
			. 'document.addEventListener("DOMContentLoaded",function(){'
			. Notice::js()
			. 'var b=document.getElementById("' . $id . '-button");'
			. 'if(!b){return;}'
			. 'b.addEventListener("click",function(){'
			. 'var out=document.getElementById("' . $id . '-out");'
			. 'w360Say(out,"alert-info",' . $this->js(Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_WORKING')) . ',"");'
			. 'var d=new FormData();'
			. 'd.append("' . $token . '","1");'
			. 'fetch("' . $url . '",{method:"POST",body:d,credentials:"same-origin"})'
			. '.then(function(r){return r.text();})'
			. '.then(function(t){var raw=t||"",j=null;try{j=JSON.parse(raw);}catch(e){}'
			. 'var d2=null;if(j&&j.data){d2=Array.isArray(j.data)?j.data[0]:j.data;}'
			. 'if(!d2||typeof d2!=="object"){w360Say(out,"alert-warning",' . $this->js(Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_NO_ANSWER')) . ',raw);return;}'
			. 'var ok=!!d2.ok;'
			. 'var head=d2.headline||d2.message||(ok?' . $this->js(Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_OK_SHORT')) . ':' . $this->js(Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_NO_ANSWER_SHORT')) . ');'
			. 'var body=(d2.body===undefined||d2.body===null)?"":String(d2.body);'
			. 'w360Say(out,ok?"alert-success":"alert-danger",head,body);})'
			. '.catch(function(e){w360Say(out,"alert-warning",(' . $this->js(Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_FAILED')) . ').replace("%s",String(e&&e.message||"")),"");});'
			. '});'
			. '});'
			. '</script>';
	}
}
