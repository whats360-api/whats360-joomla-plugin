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

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Uri\Uri;

/** @var \Notivane\Component\Notivane\Administrator\View\Logs\HtmlView $this */

$filters = [
	''        => Text::_('COM_NOTIVANE_ALL'),
	'sent'    => Text::_('COM_NOTIVANE_SENT'),
	'failed'  => Text::_('COM_NOTIVANE_FAILED'),
	'skipped' => Text::_('COM_NOTIVANE_SKIPPED'),
];
?>
<div class="container-fluid">
	<h1><?php echo Text::_('COM_NOTIVANE_LOGS'); ?></h1>
	<p class="text-muted"><?php echo Text::_('COM_NOTIVANE_LOGS_INTRO'); ?></p>

	<?php if ((int) ($this->counts['failed'] ?? 0) > 0) : ?>
		<div class="mb-3">
			<button type="button" class="btn btn-outline-danger" id="notivane-retry-all">
				<?php echo Text::sprintf('COM_NOTIVANE_RETRY_ALL', (int) $this->counts['failed']); ?>
			</button>
			<div id="notivane-retry-all-out" class="mt-2" style="max-width:60em"></div>
		</div>
	<?php endif; ?>

	<?php if ($this->error !== '') : ?>
		<div class="alert alert-warning"><?php echo htmlspecialchars($this->error, ENT_QUOTES, 'UTF-8'); ?></div>
	<?php endif; ?>

	<ul class="nav nav-pills mb-3">
		<?php foreach ($filters as $key => $label) : ?>
			<li class="nav-item">
				<a class="nav-link<?php echo $this->status === $key ? ' active' : ''; ?>"
					href="<?php echo Route::_('index.php?option=com_notivane&view=logs' . ($key !== '' ? '&status=' . $key : '')); ?>">
					<?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
					<span class="badge bg-secondary"><?php echo (int) ($key === '' ? array_sum($this->counts) : ($this->counts[$key] ?? 0)); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php if ($this->rows === []) : ?>
		<div class="alert alert-info"><?php echo Text::_('COM_NOTIVANE_NO_ROWS'); ?></div>
	<?php else : ?>
		<table class="table table-striped table-sm align-middle">
			<thead>
				<tr>
					<th scope="col"><?php echo Text::_('COM_NOTIVANE_COL_ID'); ?></th>
					<th scope="col"><?php echo Text::_('COM_NOTIVANE_COL_CREATED'); ?></th>
					<th scope="col"><?php echo Text::_('COM_NOTIVANE_COL_EVENT'); ?></th>
					<th scope="col"><?php echo Text::_('COM_NOTIVANE_COL_ORDER'); ?></th>
					<th scope="col"><?php echo Text::_('COM_NOTIVANE_COL_RECIPIENT'); ?></th>
					<th scope="col"><?php echo Text::_('COM_NOTIVANE_COL_STATUS'); ?></th>
					<th scope="col"><?php echo Text::_('COM_NOTIVANE_COL_HTTP'); ?></th>
					<th scope="col"><?php echo Text::_('COM_NOTIVANE_COL_MESSAGE'); ?></th>
					<th scope="col"><?php echo Text::_('COM_NOTIVANE_COL_REASON'); ?></th>
					<th scope="col"><?php echo Text::_('COM_NOTIVANE_COL_RESPONSE'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($this->rows as $row) : ?>
					<tr>
						<td><?php echo (int) $row->id; ?></td>
						<td><?php echo htmlspecialchars((string) $row->created, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars((string) $row->event, ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo (int) $row->order_id; ?></td>
						<td><?php echo htmlspecialchars((string) $row->recipient, ENT_QUOTES, 'UTF-8'); ?></td>
						<td>
							<?php echo htmlspecialchars((string) $row->status, ENT_QUOTES, 'UTF-8'); ?>
							<?php if ((string) $row->status === 'failed' && trim((string) $row->message) !== '' && trim((string) $row->recipient) !== '') : ?>
								<div class="mt-1">
									<button type="button" class="btn btn-sm btn-outline-primary notivane-retry" data-id="<?php echo (int) $row->id; ?>">
										<?php echo Text::_('COM_NOTIVANE_RETRY'); ?>
									</button>
									<span class="notivane-retry-out d-block mt-1"></span>
								</div>
							<?php endif; ?>
						</td>
						<td><?php echo (int) $row->http_code; ?></td>
						<td><small><?php echo htmlspecialchars((string) $row->message, ENT_QUOTES, 'UTF-8'); ?></small></td>
						<td><small><?php echo htmlspecialchars((string) ($row->reason ?? ''), ENT_QUOTES, 'UTF-8'); ?></small></td>
						<td><small><?php echo htmlspecialchars((string) $row->response, ENT_QUOTES, 'UTF-8'); ?></small></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>

<script>
document.addEventListener("DOMContentLoaded",function(){
	var url = <?php echo json_encode(Uri::root() . 'administrator/index.php?option=com_ajax&plugin=whats360&group=system&format=json'); ?>;
	var token = <?php echo json_encode(Session::getFormToken()); ?>;
	var busy = false;
	function esc(s){return String(s).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;");}
	function say(out,cls,head,body){if(!out){return;}out.innerHTML="";var b=document.createElement("div");b.className="alert "+cls;b.innerHTML="<strong>"+esc(head)+"</strong>"+(body?"<div class=\"small mt-1\" style=\"white-space:pre-line\">"+esc(body)+"</div>":"");out.appendChild(b);}
	function post(action,id){var d=new FormData();d.append(token,"1");d.append("action",action);if(id){d.append("id",String(id));}
		return fetch(url,{method:"POST",body:d,credentials:"same-origin"}).then(function(r){return r.text();}).then(function(t){
			var j=null;try{j=JSON.parse(t);}catch(e){}
			var a=(j&&j.data)?(Array.isArray(j.data)?j.data[0]:j.data):null;
			if(!a||typeof a!=="object"){return {ok:false,headline:<?php echo json_encode(Text::_('COM_NOTIVANE_RETRY_NOANSWER')); ?>,body:""};}
			return {ok:!!a.ok,headline:String(a.headline||""),body:String(a.body||"")};});}
	var one=document.querySelectorAll(".notivane-retry");
	for(var i=0;i<one.length;i++){(function(btn){
		btn.addEventListener("click",function(){
			if(busy){return;}
			busy=true;btn.disabled=true;
			var out=btn.parentNode.querySelector(".notivane-retry-out");
			say(out,"alert-info",<?php echo json_encode(Text::_('COM_NOTIVANE_RETRY_WORKING')); ?>,"");
			post("retry",btn.getAttribute("data-id")).then(function(a){
				say(out,a.ok?"alert-success":"alert-danger",a.headline,a.body);
				if(a.ok){btn.style.display="none";}else{btn.disabled=false;}
				busy=false;
			}).catch(function(e){say(out,"alert-warning",<?php echo json_encode(Text::_('COM_NOTIVANE_RETRY_FAILED_ANSWER')); ?>,String(e&&e.message||""));btn.disabled=false;busy=false;});
		});
	})(one[i]);}
	var all=document.getElementById("notivane-retry-all");
	if(all){all.addEventListener("click",function(){
		if(busy){return;}
		if(!window.confirm(<?php echo json_encode(Text::_('COM_NOTIVANE_RETRY_ALL_CONFIRM')); ?>)){return;}
		busy=true;all.disabled=true;
		var out=document.getElementById("notivane-retry-all-out");
		say(out,"alert-info",<?php echo json_encode(Text::_('COM_NOTIVANE_RETRY_WORKING')); ?>,"");
		post("retryall",0).then(function(a){
			say(out,a.ok?"alert-success":"alert-warning",a.headline,a.body);
			all.disabled=false;busy=false;
		}).catch(function(e){say(out,"alert-warning",<?php echo json_encode(Text::_('COM_NOTIVANE_RETRY_FAILED_ANSWER')); ?>,String(e&&e.message||""));all.disabled=false;busy=false;});
	});}
});
</script>
