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
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Registry\Registry;
use Whats360\Plugin\System\Whats360\Service\Ai;

/**
 * The AI button: pick a situation, a tone and a language, and get a draft
 * written into the message field above.
 *
 * The button writes text and does nothing else. It never saves the form, never
 * sends a message, and the owner can edit or discard what it wrote before
 * anything is saved. When AI drafts are switched off the button is not shown
 * at all, so a screen with no key never offers something that cannot work.
 *
 * @since  1.2.5
 */
class JFormFieldAiButton extends FormField
{
	/**
	 * Field type.
	 *
	 * @var    string
	 * @since  1.2.5
	 */
	protected $type = 'AiButton';

	/**
	 * The order situations the button can draft for. These must stay in step
	 * with Ai::EVENTS, which is what the server accepts.
	 *
	 * @var    array<int, string>
	 * @since  1.2.5
	 */
	private const EVENTS = ['created', 'confirmed', 'shipped', 'delivered', 'cancelled', 'refunded'];

	/**
	 * Tones the button offers. Must stay in step with Ai::TONES.
	 *
	 * @var    array<int, string>
	 * @since  1.2.5
	 */
	private const TONES = ['friendly', 'formal', 'casual', 'apologetic', 'enthusiastic'];

	/**
	 * Languages the button offers. Must stay in step with Ai::LANGUAGES.
	 *
	 * @var    array<int, string>
	 * @since  1.2.5
	 */
	private const LANGUAGES = [
		'English', 'Arabic', 'French', 'Spanish', 'German', 'Italian', 'Portuguese',
		'Turkish', 'Dutch', 'Russian', 'Hindi', 'Indonesian', 'Urdu', 'Chinese (Simplified)',
	];

	/**
	 * The button, the three choices and the answer area.
	 *
	 * @return  string
	 *
	 * @since   1.2.5
	 */
	protected function getInput(): string
	{
		$params = $this->pluginParams();

		if (!(int) $params->get('ai_enabled', 0)) {
			return '<div class="alert alert-info" style="max-width:60em">'
				. Text::_('PLG_SYSTEM_WHATS360_AI_OFF')
				. '</div>';
		}

		$event    = $this->current('ai_event', 'created');
		$tone     = $this->current('ai_tone', 'friendly');
		$language = $this->current('ai_language', 'English');
		$max      = Ai::clampMax((int) $params->get('ai_max_length', 320));

		$html = '<div class="notivane-ai" style="max-width:60em">'
			. '<div class="alert alert-info mb-2">' . Text::_('PLG_SYSTEM_WHATS360_AI_NOTE') . '</div>'
			. '<div class="d-flex flex-wrap gap-3 align-items-end">'
			. $this->select('event', 'PLG_SYSTEM_WHATS360_AI_EVENT', self::EVENTS, $event, 'PLG_SYSTEM_WHATS360_EVENT_')
			. $this->select('tone', 'PLG_SYSTEM_WHATS360_AI_TONE', self::TONES, $tone, 'PLG_SYSTEM_WHATS360_TONE_')
			. $this->select('language', 'PLG_SYSTEM_WHATS360_AI_LANGUAGE', self::LANGUAGES, $language, '')
			. '</div>'
			. '<div class="mt-3">'
			. '<button type="button" class="btn btn-primary" id="notivane-ai-go">'
			. Text::_('PLG_SYSTEM_WHATS360_AI_BUTTON') . '</button>'
			. ' <button type="button" class="btn btn-outline-primary" id="notivane-ai-all">'
			. Text::_('PLG_SYSTEM_WHATS360_AI_ALL_BUTTON') . '</button>'
			. ' <span class="small text-muted">'
			. Text::sprintf('PLG_SYSTEM_WHATS360_AI_LENGTH_NOTE', $max) . '</span>'
			. '</div>'
			. '<div id="notivane-ai-out" class="mt-2"></div>'
			. '<div class="mt-1"><a href="#" id="notivane-ai-undo" class="small d-none">'
			. Text::_('PLG_SYSTEM_WHATS360_AI_UNDO') . '</a></div>'
			. '</div>';

		return $html . $this->script();
	}

	/**
	 * One labelled select.
	 *
	 * @param   string  $id       Field key, used in the element id.
	 * @param   string  $label    Language key of the label.
	 * @param   array   $values   The values to offer.
	 * @param   string  $current  The value to preselect.
	 * @param   string  $prefix   Language key prefix for each value, or empty to show the value itself.
	 *
	 * @return  string
	 *
	 * @since   1.2.5
	 */
	private function select(string $id, string $label, array $values, string $current, string $prefix): string
	{
		$html = '<div><label class="form-label small mb-1" for="notivane-ai-' . $id . '">'
			. Text::_($label) . '</label>'
			. '<select class="form-select" id="notivane-ai-' . $id . '">';

		foreach ($values as $value) {
			$text = $prefix !== '' ? Text::_($prefix . strtoupper($value)) : $value;

			$html .= '<option value="' . htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') . '"'
				. ((string) $value === $current ? ' selected' : '') . '>'
				. htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8') . '</option>';
		}

		return $html . '</select></div>';
	}

	/**
	 * The request the button makes, and what it does with the answer.
	 *
	 * @return  string
	 *
	 * @since   1.2.5
	 */
	private function script(): string
	{
		$token = Session::getFormToken();
		$url   = Uri::root() . 'administrator/index.php?option=com_ajax&plugin=whats360&group=system&format=json';

		$js = 'document.addEventListener("DOMContentLoaded",function(){'
			. 'var one=document.getElementById("notivane-ai-go");'
			. 'var all=document.getElementById("notivane-ai-all");'
			. 'if(!one&&!all){return;}'
			. 'var out=document.getElementById("notivane-ai-out");'
			. 'var undo=document.getElementById("notivane-ai-undo");'
			. 'var changed=[];'
			. 'var busy=false;'
			. 'function esc(s){return String(s).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;");}'
			. 'function val(id){var el=document.getElementById(id);return el?el.value:"";}'
			. 'function say(cls,head,body){out.innerHTML="";var box=document.createElement("div");box.className="alert "+cls;'
			. 'box.innerHTML="<strong>"+esc(head)+"</strong>"+(body?"<div class=\\"small mt-1\\" style=\\"white-space:pre-line\\">"+esc(body)+"</div>":"");out.appendChild(box);}'
			. 'function fire(el){if(!el){return;}el.dispatchEvent(new Event("input",{bubbles:true}));el.dispatchEvent(new Event("change",{bubbles:true}));}'
			. 'var LOCALE={English:"en-GB",Arabic:"ar-EG",French:"fr-FR",Spanish:"es-ES",German:"de-DE",Italian:"it-IT",Portuguese:"pt-PT",Turkish:"tr-TR",Dutch:"nl-NL",Russian:"ru-RU",Hindi:"hi-IN",Indonesian:"id-ID",Urdu:"ur-PK","Chinese (Simplified)":"zh-CN"};'
			. 'var BYTWO={en:"English",ar:"Arabic",fr:"French",es:"Spanish",de:"German",it:"Italian",pt:"Portuguese",tr:"Turkish",nl:"Dutch",ru:"Russian",hi:"Hindi",id:"Indonesian",ur:"Urdu",zh:"Chinese (Simplified)"};'
			. 'function boxes(){return document.querySelectorAll("[name^=\'jform[params][templates][\']");}'
			. 'function tagOf(el){var m=String(el.name).match(/\\[([^\\[\\]]+)\\]$/);return m?m[1]:"";}'
			. 'function evOf(el){var m=String(el.name).match(/\\[templates\\]\\[([^\\[\\]]+)\\]/);return m?m[1].replace(/^order_/,""):"";}'
			. 'function labelOf(ev){var s=document.getElementById("notivane-ai-event");if(!s){return ev;}var o=s.querySelector("option[value=\'"+ev+"\']");return o?o.textContent:ev;}'
			. 'function boxFor(ev,lang){var list=boxes(),tag=LOCALE[lang]||"",two=tag?tag.substring(0,2):"",i,el;'
			. 'for(i=0;i<list.length;i++){el=list[i];if(evOf(el)===ev&&tag!==""&&tagOf(el)===tag){return el;}}'
			. 'for(i=0;i<list.length;i++){el=list[i];if(evOf(el)===ev&&two!==""&&tagOf(el).substring(0,2)===two){return el;}}'
			. 'return null;}'
			. 'function boxesFor(ev){var list=boxes(),found=[],i;for(i=0;i<list.length;i++){if(evOf(list[i])===ev){found.push(list[i]);}}return found;}'
			. 'function remember(el){for(var i=0;i<changed.length;i++){if(changed[i].el===el){return;}}changed.push({el:el,prev:el.value});}'
			. 'function restore(){for(var i=0;i<changed.length;i++){changed[i].el.value=changed[i].prev;fire(changed[i].el);}changed=[];}'
			. 'if(undo){undo.addEventListener("click",function(e){e.preventDefault();restore();undo.classList.add("d-none");});}'
			. 'function ask(event,tone,language,base){var d=new FormData();'
			. 'd.append("' . $token . '","1");'
			. 'd.append("action","ai");'
			. 'd.append("event",event);'
			. 'd.append("tone",tone);'
			. 'd.append("language",language);'
			. 'd.append("base",base||"");'
			. 'return fetch("' . $url . '",{method:"POST",body:d,credentials:"same-origin"})'
			. '.then(function(r){return r.text();})'
			. '.then(function(x){var j=null;try{j=JSON.parse(x);}catch(e){}'
			. 'var a=null;if(j&&j.data){a=Array.isArray(j.data)?j.data[0]:j.data;}'
			. 'if(!a||typeof a!=="object"){return {ok:false,error:String(x||"")};}'
			. 'if(!a.ok){return {ok:false,error:String(a.headline||"")+(a.body?" - "+String(a.body):"")};}'
			. 'return {ok:true,text:String(a.text||"")};});}'
			. 'if(one){one.addEventListener("click",function(){'
			. 'if(busy){return;}'
			. 'var ev=val("notivane-ai-event"),lang=val("notivane-ai-language"),tone=val("notivane-ai-tone"),el=boxFor(ev,lang),where="";'
			. 'if(el){where=labelOf(ev)+" - "+tagOf(el);}'
			. 'else if(ev==="created"&&boxesFor(ev).length===0){el=document.querySelector("[name=\'jform[params][template]\']");where=' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_WHERE_PLUGIN')) . ';}'
			. 'if(!el){if(boxesFor(ev).length){say("alert-warning",(' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_ERR_NO_LANG_BOX')) . ').replace("%s",LOCALE[lang]||lang),"");}'
			. 'else{say("alert-warning",' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_ERR_NO_FIELD')) . ',"");}return;}'
			. 'busy=true;one.disabled=true;if(all){all.disabled=true;}'
			. 'say("alert-info",' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_WORKING')) . ',"");'
			. 'ask(ev,tone,lang,el.value).then(function(r){'
			. 'if(!r.ok){say("alert-danger",r.error||' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_ERR_EMPTY')) . ',"");return;}'
			. 'remember(el);el.value=r.text;fire(el);'
			. 'say("alert-success",' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_OK')) . '+" "+(' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_WROTE_IN')) . ').replace("%s",where),"");'
			. 'if(undo){undo.classList.remove("d-none");}'
			. '}).catch(function(e){say("alert-warning",' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_ERR_ANSWER')) . ',String(e&&e.message||""));})'
			. '.then(function(){busy=false;one.disabled=false;if(all){all.disabled=false;}});'
			. '});}'
			. 'if(all){all.addEventListener("click",function(){'
			. 'if(busy){return;}'
			. 'var list=boxes(),todo=[],i,el,tag,ev;'
			. 'if(!list.length){say("alert-warning",' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_ERR_NO_FIELD')) . ',"");return;}'
			. 'if(!window.confirm(' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_ALL_CONFIRM')) . ')){return;}'
			. 'for(i=0;i<list.length;i++){el=list[i];ev=evOf(el);tag=tagOf(el);'
			. 'todo.push({el:el,ev:ev,tag:tag,lang:BYTWO[tag.substring(0,2).toLowerCase()]||""});}'
			. 'var total=todo.length,pos=0,okCount=0,failed=[],skipped=[];'
			. 'function finish(){busy=false;if(one){one.disabled=false;}all.disabled=false;'
			. 'if(undo&&changed.length){undo.classList.remove("d-none");}'
			. 'var body="";'
			. 'if(skipped.length){body+=(' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_ALL_SKIP_LANG')) . ').replace("%d",String(skipped.length))+"\\n"+skipped.join("\\n")+"\\n";}'
			. 'if(failed.length){body+=(' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_ALL_FAILED')) . ').replace("%d",String(failed.length))+"\\n"+failed.join("\\n");}'
			. 'say(failed.length?"alert-warning":"alert-success",(' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_ALL_DONE')) . ').replace("%d",String(okCount)),body);}'
			. 'function step(){if(pos>=total){finish();return;}'
			. 'var job=todo[pos];'
			. 'say("alert-info",(' . $this->js(Text::_('PLG_SYSTEM_WHATS360_AI_ALL_WORKING')) . ').replace("%d",String(pos+1)).replace("%d",String(total)),"");'
			. 'if(!job.lang){skipped.push(labelOf(job.ev)+" - "+job.tag);pos++;step();return;}'
			. 'ask(job.ev,val("notivane-ai-tone"),job.lang,job.el.value).then(function(r){'
			. 'if(r.ok&&r.text){remember(job.el);job.el.value=r.text;fire(job.el);okCount++;}'
			. 'else{failed.push(labelOf(job.ev)+" - "+job.tag+": "+(r.error||""));}'
			. 'pos++;step();'
			. '}).catch(function(e){failed.push(labelOf(job.ev)+" - "+job.tag+": "+String(e&&e.message||""));pos++;step();});}'
			. 'busy=true;if(one){one.disabled=true;}all.disabled=true;'
			. 'step();'
			. '});}'
			. '});';

		return '<script>' . $js . '</script>';
	}

	/**
	 * A string as a JavaScript literal.
	 *
	 * The text is our own language string, but it is pasted into a <script>
	 * element, where a quote or a closing tag in a translation would end the
	 * string or the element. json_encode with these flags writes a literal that
	 * cannot: it escapes every quote, every angle bracket and the ampersand.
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
	 * The plugin's saved parameters.
	 *
	 * @return  Registry
	 *
	 * @since   1.2.5
	 */
	private function pluginParams(): Registry
	{
		$plugin = PluginHelper::getPlugin('system', 'whats360');

		return new Registry($plugin && !empty($plugin->params) ? $plugin->params : '{}');
	}

	/**
	 * A setting as it stands on screen, falling back to the saved value.
	 *
	 * @param   string  $name     Parameter name.
	 * @param   string  $default  Value when nothing is saved.
	 *
	 * @return  string
	 *
	 * @since   1.2.5
	 */
	private function current(string $name, string $default): string
	{
		$value = '';

		if ($this->form instanceof \Joomla\CMS\Form\Form) {
			$value = (string) $this->form->getValue($name, 'params');
		}

		if ($value === '') {
			$value = (string) $this->pluginParams()->get($name, $default);
		}

		return $value !== '' ? $value : $default;
	}
}
