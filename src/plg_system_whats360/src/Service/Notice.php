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

/**
 * One shape for every success and every failure the owner reads.
 *
 * A screen that invents its own wording for the same outcome leaves the owner
 * comparing two messages to find out whether they mean the same thing. The
 * server side and the browser side both call this: wrap() draws the block on
 * the page, and js() is the one browser function the plugin's screens share.
 *
 * @since  1.5.18
 */
final class Notice
{
	/**
	 * Something worked.
	 *
	 * @param   string  $text  The sentence.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	public static function ok(string $text): string
	{
		return self::wrap('alert-success', $text);
	}

	/**
	 * Something failed.
	 *
	 * @param   string  $text  The sentence.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	public static function error(string $text): string
	{
		return self::wrap('alert-danger', $text);
	}

	/**
	 * Something needs the owner's attention but did not fail.
	 *
	 * @param   string  $text  The sentence.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	public static function warn(string $text): string
	{
		return self::wrap('alert-warning', $text);
	}

	/**
	 * Something worth knowing.
	 *
	 * @param   string  $text  The sentence.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	public static function info(string $text): string
	{
		return self::wrap('alert-info', $text);
	}

	/**
	 * The block itself.
	 *
	 * @param   string  $class  Bootstrap alert class.
	 * @param   string  $text   The sentence.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	private static function wrap(string $class, string $text): string
	{
		return '<div class="alert ' . $class . ' notivane-notice" role="status">'
			. htmlspecialchars($text, ENT_QUOTES, 'UTF-8')
			. '</div>';
	}

	/**
	 * The same block, drawn by the browser.
	 *
	 * Two functions, one shape: w360Esc() makes text safe, and w360Say() replaces
	 * whatever is in an output box with the block that matches the outcome.
	 * Every screen that answers a click includes this and nothing of its own.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	public static function js(): string
	{
		return 'function w360Esc(s){return String(s).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;");}'
			. 'function w360Say(out,cls,head,body){if(!out){return;}out.innerHTML="";'
			. 'var b=document.createElement("div");b.className="alert "+cls+" notivane-notice";b.setAttribute("role","status");'
			. 'b.innerHTML="<strong>"+w360Esc(head)+"</strong>"'
			. '+(body?"<div class=\\"small mt-1\\" style=\\"white-space:pre-line\\">"+w360Esc(body)+"</div>":"");'
			. 'out.appendChild(b);}';
	}
}
