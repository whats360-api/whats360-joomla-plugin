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

namespace Whats360\Plugin\System\Whats360\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Session\Session;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Event\EventInterface;
use Whats360\Plugin\System\Whats360\Admin\Tab\Whats360Tab;
use Whats360\Plugin\System\Whats360\Admin\TabRegistry;
use Whats360\Plugin\System\Whats360\Service\Ai;
use Whats360\Plugin\System\Whats360\Service\Api;
use Whats360\Plugin\System\Whats360\Service\Retry;
use Whats360\Plugin\System\Whats360\Service\Sender;
use Whats360\Plugin\System\Whats360\Service\Template;

/**
 * Sends a chat message to the shop owner when a shop creates an order, or moves
 * one to another status, through the Whats360 messaging service.
 *
 * It owns the settings, the screens, the send path and the log, and it accepts
 * one plain event from any store bridge: onWhats360OrderAlert. It never changes
 * an order, a price or a status, and it never blocks a page.
 * Every attempt, and every reason for not attempting, is written to its own log
 * table so a shop owner can see what happened without reading PHP.
 *
 * @since  1.0.0
 */
final class Whats360 extends CMSPlugin
{
	/**
	 * What com_scheduler calls a routine that ran.
	 *
	 * @var    int
	 * @since  1.5.18
	 */
	public const TASK_OK = 0;

	/**
	 * What com_scheduler calls a routine that could not run.
	 *
	 * @var    int
	 * @since  1.5.18
	 */
	public const TASK_NO_RUN = 3;

	/**
	 * The scheduled routine this plugin offers to com_scheduler.
	 *
	 * @var    array<string, array<string, string>>
	 * @since  1.5.18
	 */
	public const TASKS_MAP = [
		'plg_system_whats360.retry' => [
			'langConstPrefix' => 'PLG_SYSTEM_WHATS360_TASK_RETRY',
			'method'          => 'runRetryTask',
		],
	];
	/**
	 * Load the plugin's own language file with the plugin.
	 *
	 * @var    string
	 * @since  1.0.0
	 */
	protected $autoloadLanguage = true;

	/**
	 * Database driver.
	 *
	 * @var    DatabaseInterface
	 * @since  1.0.0
	 */
	private $db;

	/**
	 * Seconds one request to the service may take.
	 *
	 * @var    int
	 * @since  1.0.0
	 */
	private const TIMEOUT = 30;

	/**
	 * The built-in text for each event, used when no box has anything for it.
	 *
	 * Keyed by event and read with Text::_, so the text follows the site
	 * language. order_created comes last on purpose: the message on the Plugin
	 * tab is the creation message, and this is only what is sent when that box
	 * was emptied.
	 *
	 * @var    array<string, string>
	 * @since  1.5.18
	 */
	private const DEFAULT_TEMPLATE_KEY = [
		'order_created'   => 'PLG_SYSTEM_WHATS360_DEFAULT_CREATED',
		'order_confirmed' => 'PLG_SYSTEM_WHATS360_DEFAULT_CONFIRMED',
		'order_cancelled' => 'PLG_SYSTEM_WHATS360_DEFAULT_CANCELLED',
		'order_refunded'  => 'PLG_SYSTEM_WHATS360_DEFAULT_REFUNDED',
		'order_shipped'   => 'PLG_SYSTEM_WHATS360_DEFAULT_SHIPPED',
		'order_delivered' => 'PLG_SYSTEM_WHATS360_DEFAULT_DELIVERED',
	];

	/**
	 * Which template the last message came from, for the log.
	 *
	 * @var    string
	 * @since  1.2.9
	 */
	private string $templateSource = '';

	/**
	 * Placeholders the store had no value for, for the log's reason column.
	 *
	 * A row that says "the number was empty" is the difference between a store
	 * that never sent one and a store that sent an internal id, and without it
	 * the log cannot tell the two apart.
	 *
	 * @var    array<int, string>
	 * @since  1.5.20
	 */
	private array $emptyPlaceholders = [];

	/**
	 * Whether the log table carries the customer name, asked once per request.
	 *
	 * @var    bool|null
	 * @since  1.5.21
	 */
	private static $hasNameColumn = null;

	/**
	 * The generic order event. Any store, component or template can raise it.
	 *
	 * A store adapter builds one plain array and fires this event; nothing in the
	 * array is specific to a shop. Recognised keys:
	 *
	 *   event          order_created, order_confirmed, order_cancelled, order_shipped, order_refunded
	 *   order_id       the store's own order id (integer, required)
	 *   order_number   the number the shop shows the customer
	 *   order_total    the order total as a number
	 *   order_currency currency code, such as EGP
	 *   customer_name  the customer's name
	 *   store          the shop's name, for the log
	 *
	 * The event is open on purpose: any extension on the site can raise it, and
	 * every raise that reaches the send path leaves a row in the log, so a message
	 * nobody expected can always be traced to the moment it was raised.
	 *
	 * @param   array|EventInterface  $data  The order, in the shape above, or an
	 *                                        event object that carries it.
	 *
	 * @return  void
	 *
	 * @since   1.4.0
	 */
	public function onWhats360OrderAlert($data = null): void
	{
		// A bridge dispatches this event through the Joomla dispatcher, which
		// hands the listener an event object; a bridge that still fires the plain
		// array positionally keeps working, so both shapes are accepted here.
		if ($data instanceof EventInterface) {
			$args = $data->getArguments();
			$data = $args['data'] ?? ($args[0] ?? null);
		}

		if (!\is_array($data)) {
			return;
		}

		$event = isset($data['event']) ? trim((string) $data['event']) : '';

		if ($event === '' || !isset($data['order_id']) || (int) $data['order_id'] < 1) {
			return;
		}

		// Only an event the owner has a switch for may send. The switch name is
		// derived from the event name, and a name nobody has configured must not
		// fall back to "on": any third party able to fire this event could
		// otherwise send messages the owner switched off.
		$switch = 'enable_' . substr($event, 6);

		if (!$this->params->exists($switch)) {
			return;
		}

		$this->handle($event, $data, $switch);
	}

	/**
	 * The message for one event, in the language of the order.
	 *
	 * The per-event boxes come first: templates[event][language]. When the order
	 * language has no box of its own, the same language without its region is
	 * tried (ar for ar-EG), then the first box that is not empty, and only then
	 * the single message on the Plugin tab. An owner who never opens the
	 * Templates tab keeps the one message they already wrote.
	 *
	 * @param   string  $event  Event key, order_created or order_confirmed.
	 * @param   array   $order  The order, in the shape the event documents.
	 *
	 * @return  string
	 *
	 * @since   1.2.8
	 */
	private function templateFor(string $event, array $order): string
	{
		$all = $this->params->get('templates', []);

		// Joomla hands the stored value back as an object for a nested parameter,
		// as an array when it came from the form, and as a string if it was saved
		// as JSON. One shape from here on, so the rest of this method is one code
		// path and the screen and the send path always agree.
		if (\is_string($all)) {
			$all = json_decode($all, true);
		}

		if (\is_object($all)) {
			$all = json_decode(json_encode($all), true);
		}

		$this->templateSource = 'template: single';

		if (\is_array($all) && isset($all[$event]) && \is_array($all[$event])) {
			$byLanguage = $all[$event];
			$language   = $this->orderLanguage($order);

			if ($language !== '' && isset($byLanguage[$language]) && trim((string) $byLanguage[$language]) !== '') {
				$this->templateSource = 'template: ' . $event . '/' . $language;

				return (string) $byLanguage[$language];
			}

			$primary = strtolower(substr($language, 0, 2));

			foreach ($byLanguage as $tag => $text) {
				if (trim((string) $text) === '') {
					continue;
				}

				if ($primary !== '' && strtolower(substr((string) $tag, 0, 2)) === $primary) {
					$this->templateSource = 'template: ' . $event . '/' . $tag;

					return (string) $text;
				}
			}

			foreach ($byLanguage as $tag => $text) {
				if (trim((string) $text) !== '') {
					$this->templateSource = 'template: ' . $event . '/' . $tag;

					return (string) $text;
				}
			}
		}

		// An event with no box of its own used to fall back to the one message on
		// the Plugin tab, and that message is written for the order that has just
		// been placed: one order then sent the same "thank you for your order"
		// five more times as it was confirmed, shipped and closed. The single
		// message is now read for the order that has just been placed and for no
		// other event, and every event has a complete text of its own to fall back
		// on, so a fresh install has something proper to send for all six.
		if ($event === 'order_created') {
			$general = trim((string) $this->params->get('template', ''));

			if ($general !== '') {
				$this->templateSource = 'template: single';

				return $general;
			}
		}

		$default = self::DEFAULT_TEMPLATE_KEY[$event] ?? '';

		if ($default !== '') {
			$text = trim((string) Text::_($default));

			if ($text !== '' && $text !== $default) {
				$this->templateSource = 'default: ' . $event;

				return $text;
			}
		}

		return '';
	}

	/**
	 * The language of one order.
	 *
	 * The store adapter records the language the order was placed in. When it does
	 * not carry it, the language the site is being viewed in is the best answer
	 * left, and an empty string is the honest one when neither is there.
	 *
	 * @param   array   $order  The order, in the shape the event documents.
	 *
	 * @return  string
	 *
	 * @since   1.2.8
	 */
	private function orderLanguage(array $order): string
	{
		$tag = trim((string) ($order['language'] ?? ''));

		if ($tag !== '') {
			return $tag;
		}

		try {
			return (string) Factory::getApplication()->getLanguage()->getTag();
		} catch (\Throwable $e) {
			return '';
		}
	}

	/**
	 * Build the message for one event and send it to every recipient.
	 *
	 * @param   string  $event       Event key, order_created or order_confirmed.
	 * @param   array   $order       The order, in the shape the event documents.
	 * @param   string  $switch      Name of the parameter that switches this event on.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	private function handle(string $event, array $order, string $switch): void
	{
		$this->emptyPlaceholders = [];


		// The owner's switch comes first: a switched off event costs nothing and writes nothing.
		if (!(int) $this->params->get($switch, 1)) {
			return;
		}

		$orderId = (int) ($order['order_id'] ?? 0);

		if ($orderId < 1) {
			return;
		}

		$numbers  = $this->numbers();
		$template = $this->templateFor($event, $order);

		$missing = $this->sender()->missing();

		if ($missing !== '') {
			$this->writeLog($event, $orderId, '', 'skipped', 0, '', '', Text::_($missing));

			return;
		}

		if ($numbers === []) {
			$this->writeLog($event, $orderId, '', 'skipped', 0, '', '', Text::_('PLG_SYSTEM_WHATS360_SKIP_NO_RECIPIENTS'));

			return;
		}

		if (trim($template) === '') {
			$this->writeLog($event, $orderId, '', 'skipped', 0, '', '', Text::_('PLG_SYSTEM_WHATS360_SKIP_EMPTY_TEMPLATE'));

			return;
		}

		$message = $this->render($template, $this->values($order));
		$name    = $this->customerName($order);

		foreach ($numbers as $number) {
			$jid = $this->toJid($number);

			if ($jid === '') {
				$this->writeLog($event, $orderId, (string) $number, 'skipped', 0, $message, '', Text::_('PLG_SYSTEM_WHATS360_SKIP_BAD_NUMBER'));

				continue;
			}

			// Two events in a row that would say the same words send once. With the
			// event boxes still empty the same text can reach the customer twice
			// under two event names, and the second copy reads as a mistake to
			// whoever receives it.
			if ($this->sameTextSent($orderId, $jid, $message)) {
				$this->writeLog($event, $orderId, $jid, 'skipped', 0, $message, '', Text::_('PLG_SYSTEM_WHATS360_SKIP_SAME_TEXT'));

				continue;
			}

			// One message per order, event and recipient, however often the event
			// fires. The check and the send are held under one lock, so two
			// requests arriving together cannot both pass the check and both send.
			$lock = $this->lock($event, $orderId, $jid);

			if ($lock['state'] === 'busy') {
				$this->writeLog($event, $orderId, $jid, 'skipped', 0, $message, '', Text::_('PLG_SYSTEM_WHATS360_SKIP_IN_PROGRESS'));

				continue;
			}

			try {
				if ($this->alreadyLogged($event, $orderId, $jid)) {
					$this->writeLog($event, $orderId, $jid, 'skipped', 0, $message, '', Text::_('PLG_SYSTEM_WHATS360_SKIP_ALREADY_SENT'));

					continue;
				}

				$this->send($event, $orderId, $jid, $message, $name);
			} finally {
				$this->unlock($lock['name']);
			}
		}
	}

	/**
	 * Post one message to the service and log the result.
	 *
	 * @param   string  $event    Event key.
	 * @param   int     $orderId  The store's order id.
	 * @param   string  $jid      Recipient in JID form.
	 * @param   string  $message  Message text.
	 * @param   string  $name     Customer name, empty when the store has none.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	private function send(string $event, int $orderId, string $jid, string $message, string $name = ''): void
	{
		$result = $this->sender()->send($jid, $message, $name);

		// Two columns, two owners: our wording goes in the message column, and the
		// response column holds the service's own body and nothing else. A row that
		// mixes our sentence into their JSON is a row nobody can read at a glance.
		$this->writeLog(
			$event,
			$orderId,
			$jid,
			$result['ok'] ? 'sent' : 'failed',
			(int) $result['code'],
			$message,
			(string) $result['raw'],
			trim(($result['ok'] ? '' : (string) $result['error']) . ' ' . $this->templateSource),
			$name
		);
	}

	/**
	 * The send service, built from the settings. One place decides whether the
	 * message leaves through the HookURL or through the direct API.
	 *
	 * @return  Sender
	 *
	 * @since   1.1.0
	 */
	private function sender(): Sender
	{
		return Sender::fromParams($this->params, self::TIMEOUT);
	}

	/**
	 * Values available to the message template.
	 *
	 * @param   array   $order  The order, in the shape the event documents.
	 *
	 * @return  array<string, string>
	 *
	 * @since   1.0.0
	 */
	private function values(array $order): array
	{
		// The number the shop shows the customer, and nothing else. An internal
		// order id is not a substitute for it: the template engine drops an empty
		// placeholder, which reads as "your order is confirmed", while an id reads
		// to the customer as a mistake by the shop.
		$number = trim((string) ($order['order_number'] ?? ''));

		// A shop that has no customer name must not leave a hole in the sentence.
		// The fallback is a language string, so the message stays one sentence in
		// the site's own language instead of reading "Hi ,".
		$customer = trim((string) ($order['customer_name'] ?? ''));

		if ($customer === '')
		{
			$customer = Text::_('PLG_SYSTEM_WHATS360_CUSTOMER_FALLBACK');
		}

		// A total the store did not send stays empty rather than becoming 0.00. A
		// wrong amount in a message about money is worse than no amount at all.
		$total = $order['order_total'] ?? null;

		$values = [
			'{order_number}'   => $number,
			'{order_total}'    => \is_numeric($total) ? number_format((float) $total, 2, '.', '') : '',
			'{order_currency}' => trim((string) ($order['order_currency'] ?? '')),
			'{customer_name}'  => $customer,
			'{site_name}'      => (string) Factory::getApplication()->getConfig()->get('sitename'),
		];

		$this->emptyPlaceholders = [];

		foreach ($values as $placeholder => $value) {
			if (trim((string) $value) === '') {
				$this->emptyPlaceholders[] = $placeholder;
			}
		}

		return $values;
	}

	/**
	 * Customer name from the order, empty when the store did not pass one.
	 *
	 * @param   array   $order  The order, in the shape the event documents.
	 *
	 * @return  string
	 *
	 * @since   1.0.0
	 */
	private function customerName(array $order): string
	{
		// The store adapter passes the name it already has. No shop table is read here.
		return trim((string) ($order['customer_name'] ?? ''));
	}

	/**
	 * Recipient numbers from the settings.
	 *
	 * @return  array<int, string>
	 *
	 * @since   1.0.0
	 */
	private function numbers(): array
	{
		$raw     = (string) $this->params->get('recipients', '');
		$numbers = [];

		foreach (preg_split('/[,;\n]+/', $raw) ?: [] as $number) {
			$number = trim($number);

			if ($number !== '') {
				$numbers[] = $number;
			}
		}

		return $numbers;
	}

	/**
	 * Turn a typed phone number into the JID the service expects.
	 *
	 * @param   string  $number  Phone number as typed, in international form.
	 *
	 * @return  string
	 *
	 * @since   1.0.0
	 */
	private function toJid(string $number): string
	{
		$digits = preg_replace('/[^0-9]/', '', $number);

		if (!\is_string($digits) || $digits === '') {
			return '';
		}

		if (str_starts_with($digits, '00')) {
			$digits = substr($digits, 2);
		}

		// A number that still starts with a zero is a local number: the country
		// code is missing, so no address can be built from it. Refusing it writes a
		// row that says the number is wrong, instead of a message that goes to an
		// address nobody owns.
		if (str_starts_with($digits, '0')) {
			return '';
		}

		if (\strlen($digits) < 8) {
			return '';
		}

		return $digits . '@s.whatsapp.net';
	}

	/**
	 * Fill a template and clean up the punctuation an empty value leaves behind.
	 *
	 * The same rules the WordPress version of this plugin uses: a value the shop
	 * does not have must not leave "Hi ," or a label with nothing after it.
	 *
	 * @param   string  $template  Template text with placeholders.
	 * @param   array   $data      Placeholder => value.
	 *
	 * @return  string
	 *
	 * @since   1.0.0
	 */
	private function render(string $template, array $data): string
	{
		return Template::render($template, $data);
	}

	/**
	 * Take the per message lock, so one message goes out however many requests arrive together.
	 *
	 * The lock is a MySQL named lock, which is atomic across connections. On a
	 * database that has no named locks the call throws, and the state comes back
	 * as unavailable: the send then goes ahead under the older read-then-send
	 * check rather than stopping the message altogether.
	 *
	 * @param   string  $event    Event key.
	 * @param   int     $orderId  Order id.
	 * @param   string  $jid      Recipient.
	 *
	 * @return  array{name: string, state: string}
	 *
	 * @since   1.5.8
	 */
	private function lock(string $event, int $orderId, string $jid): array
	{
		$name = 'w360_' . md5($event . '|' . $orderId . '|' . $jid);

		try {
			$db     = $this->database();
			$result = $db->setQuery('SELECT GET_LOCK(' . $db->quote($name) . ', 10)')->loadResult();

			if ((int) $result === 1) {
				return ['name' => $name, 'state' => 'held'];
			}

			// 0 is a timeout, NULL is an error: either way this request must not send.
			return ['name' => '', 'state' => 'busy'];
		} catch (\Throwable $e) {
			return ['name' => '', 'state' => 'unavailable'];
		}
	}

	/**
	 * Release the per message lock.
	 *
	 * @param   string  $name  Lock name, empty when nothing was taken.
	 *
	 * @return  void
	 *
	 * @since   1.5.8
	 */
	private function unlock(string $name): void
	{
		if ($name === '') {
			return;
		}

		try {
			$db = $this->database();
			$db->setQuery('SELECT RELEASE_LOCK(' . $db->quote($name) . ')')->execute();
		} catch (\Throwable $e) {
			// The lock dies with the connection anyway.
		}
	}

	/**
	 * Whether this order, event and recipient already has a message.
	 *
	 * Two kinds of earlier row count, not one. A confirmed send counts, and so
	 * does an attempt the service answered with a 2xx that carried no status the
	 * plugin could read: that message may have gone out, and a second copy to
	 * the customer is worse than a message that never arrived. A definite
	 * refusal - no answer at all, a timeout, a 4xx or a 5xx - is not counted, so
	 * the next attempt is free to try again.
	 *
	 * @param   string  $event    Event key.
	 * @param   int     $orderId  Order id.
	 * @param   string  $jid      Recipient.
	 *
	 * @return  bool
	 *
	 * @since   1.0.0
	 */
	private function alreadyLogged(string $event, int $orderId, string $jid): bool
	{
		try {
			$db        = $this->database();
			$status    = $db->quoteName('status');
			$code      = $db->quoteName('http_code');
			$delivered = '(' . $status . ' = ' . $db->quote('sent')
				. ' OR (' . $status . ' = ' . $db->quote('failed')
				. ' AND ' . $code . ' >= 200'
				. ' AND ' . $code . ' < 300))';

			$query = $db->getQuery(true)
				->select('COUNT(*)')
				->from($db->quoteName('#__notivane_order_alerts_log'))
				->where($db->quoteName('event') . ' = ' . $db->quote($event))
				->where($db->quoteName('order_id') . ' = ' . $orderId)
				->where($db->quoteName('recipient') . ' = ' . $db->quote($jid))
				->where($delivered);

			return (int) $db->setQuery($query, 0, 1)->loadResult() > 0;
		} catch (\Throwable $e) {
			$this->warn('the duplicate check could not be read: ' . $e->getMessage());

			return false;
		}
	}

	/**
	 * Whether this order already had exactly this text sent to this recipient.
	 *
	 * The duplicate guard works per event, so two different events on one order
	 * are both free to send. When the two end up with the same words - the usual
	 * cause being one message used for every event - the customer reads the
	 * second copy as a mistake. Only a message that went out counts: a definite
	 * failure leaves the text free to try again.
	 *
	 * @param   int     $orderId  Order id.
	 * @param   string  $jid      Recipient.
	 * @param   string  $message  Text about to be sent.
	 *
	 * @return  bool
	 *
	 * @since   1.5.18
	 */
	private function sameTextSent(int $orderId, string $jid, string $message): bool
	{
		try {
			$db    = $this->database();
			$query = $db->getQuery(true)
				->select($db->quoteName('message'))
				->from($db->quoteName('#__notivane_order_alerts_log'))
				->where($db->quoteName('order_id') . ' = :oid')->bind(':oid', $orderId, ParameterType::INTEGER)
				->where($db->quoteName('recipient') . ' = :rcpt')->bind(':rcpt', $jid)
				->where($db->quoteName('status') . ' = ' . $db->quote('sent'))
				->order($db->quoteName('id') . ' DESC');

			$last = (string) $db->setQuery($query, 0, 1)->loadResult();

			return $last !== '' && trim($last) === trim($message);
		} catch (\Throwable $e) {
			$this->warn('the same-text check could not be read: ' . $e->getMessage());

			return false;
		}
	}

	/**
	 * Write one row to the plugin's log table.
	 *
	 * @param   string  $event     Event key.
	 * @param   int     $orderId   Order id.
	 * @param   string  $recipient Recipient or the number as typed.
	 * @param   string  $status    sent, failed or skipped.
	 * @param   int     $code      HTTP status code, 0 when nothing was sent.
	 * @param   string  $message   Message text.
	 * @param   string  $response  Service answer or reason, every secret already removed.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	private function writeLog(string $event, int $orderId, string $recipient, string $status, int $code, string $message, string $response, string $reason = '', string $name = ''): void
	{
		if ($this->emptyPlaceholders !== []) {
			$reason = trim($reason . ' | ' . Text::_('PLG_SYSTEM_WHATS360_REASON_EMPTY') . ': ' . implode(', ', $this->emptyPlaceholders));
		}

		try {
			$db = $this->database();

			$row = (object) [
				'created'    => Factory::getDate()->toSql(),
				'event'      => $event,
				'order_id'   => $orderId,
				'recipient'  => $recipient,
				'status'     => $status,
				'http_code'  => $code,
				'message'    => $message,
				'reason'     => $reason,
				'response'   => $response,
			];

			// The customer name travels with the row so a retry can send it again:
			// the name is part of what the receiving link builds. A site whose table
			// predates the column keeps writing rows without it instead of failing.
			if ($name !== '' && $this->hasNameColumn($db)) {
				$row->customer_name = $name;
			}

			$db->insertObject('#__notivane_order_alerts_log', $row, 'id');
		} catch (\Throwable $e) {
			// A log that cannot be written must never break the shop's checkout.
			try {
				Log::add('Whats360 Order Alerts: ' . $e->getMessage(), Log::ERROR, 'plg_system_whats360');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}
		}
	}

	/**
	 * Whether the log table has the customer_name column.
	 *
	 * Asked once per request: a table that predates the column must not turn every
	 * log write into a failed insert, and a table that has it must keep the name
	 * for a retry.
	 *
	 * @param   DatabaseInterface  $db  The database driver.
	 *
	 * @return  bool
	 *
	 * @since   1.5.21
	 */
	private function hasNameColumn(DatabaseInterface $db): bool
	{
		if (self::$hasNameColumn !== null) {
			return self::$hasNameColumn;
		}

		try {
			$columns = (array) $db->getTableColumns('#__notivane_order_alerts_log');
			self::$hasNameColumn = isset($columns['customer_name']);
		} catch (\Throwable $e) {
			self::$hasNameColumn = false;
		}

		return self::$hasNameColumn;
	}

	/**
	 * Say in the Joomla log that a check could not be made.
	 *
	 * A guard that cannot read its table is the one failure that must not pass in
	 * silence: the message may still go out, and the owner has to be able to see
	 * afterwards that the check never ran.
	 *
	 * @param   string  $message  What could not be done.
	 *
	 * @return  void
	 *
	 * @since   1.5.21
	 */
	private function warn(string $message): void
	{
		try {
			Log::add('Whats360 Order Alerts: ' . $message, Log::WARNING, 'plg_system_whats360');
		} catch (\Throwable $ignored) {
			// Nothing else to do.
		}
	}

	/**
	 * The database driver.
	 *
	 * @return  DatabaseInterface
	 *
	 * @since   1.0.0
	 */
	private function database(): DatabaseInterface
	{
		if (!$this->db instanceof DatabaseInterface) {
			$this->db = Factory::getContainer()->get(DatabaseInterface::class);
		}

		return $this->db;
	}

	/**
	 * One test event from the settings screen.
	 *
	 * Reached through Joomla's own com_ajax, so the plugin exposes no URL of its
	 * own. Only a user who may manage plugins gets an answer, and the test runs
	 * on the saved settings only: save the settings, then press the button.
	 *
	 * @return  array<string, mixed>
	 *
	 * @since   1.2.0
	 */
	public function onAjaxWhats360(): array
	{
		$app = Factory::getApplication();

		$identity = $app->getIdentity();

		if ($identity === null || !$identity->authorise('core.manage', 'com_plugins')) {
			return ['ok' => false, 'headline' => Text::_('JLIB_APPLICATION_ERROR_ACCESS_FORBIDDEN'), 'body' => ''];
		}

		// Every button on the settings screen posts the form token, so a request
		// that arrives without it is not answered whatever it asks for.
		if (!Session::checkToken('post')) {
			return ['ok' => false, 'headline' => Text::_('JINVALID_TOKEN_NOTICE'), 'body' => ''];
		}

		// Every answer this entry point gives is a translated sentence, so the
		// plugin's own language file has to be there before the first one is built.
		$app->getLanguage()->load('plg_system_whats360', JPATH_PLUGINS . '/system/whats360');

		$input    = $app->getInput();

		// The AI button, the test button and the two retry buttons share this one
		// entry point.
		$action = $input->getCmd('action', 'hooktest');

		if ($action === 'ai') {
			return $this->draftMessage();
		}

		if ($action === 'models') {
			return $this->modelList();
		}

		// The two retry buttons on the log screen. Same entry point, same checks.
		if ($action === 'retry') {
			return $this->retryOne((int) $input->getInt('id', 0));
		}

		if ($action === 'retryall') {
			return $this->retryAll();
		}

		// The test runs on what is saved, and only on what is saved. Nothing that
		// arrives with the request may choose the address, the token, the secret,
		// the device or the number: a request that could would let whoever may
		// edit this plugin send a saved secret to a host of their choosing
		// without ever reading it on the screen.
		$mode    = (string) $this->params->get('mode', 'api') === 'hookurl' ? 'hookurl' : 'api';
		$url     = trim((string) $this->params->get('hook_url', ''));
		$secret  = trim((string) $this->params->get('hook_secret', ''));
		$token   = trim((string) $this->params->get('token', ''));
		$device  = trim((string) $this->params->get('device', ''));
		$base    = trim((string) $this->params->get('base_url', ''));
		$numbers = $this->numbers();

		if ($numbers === []) {
			return ['ok' => false, 'headline' => Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_NEEDS_RECIPIENT'), 'body' => ''];
		}

		if ($mode === 'hookurl' && stripos($url, 'https://') !== 0) {
			return ['ok' => false, 'headline' => Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_NEEDS_HTTPS'), 'body' => ''];
		}

		if ($mode === 'hookurl' && !$this->isPublicAddress($url)) {
			return ['ok' => false, 'headline' => Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_NEEDS_PUBLIC'), 'body' => ''];
		}

		if ($base !== '' && !$this->isPublicAddress($base)) {
			return ['ok' => false, 'headline' => Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_NEEDS_PUBLIC'), 'body' => ''];
		}

		if ($mode === 'api' && ($token === '' || $device === '')) {
			return ['ok' => false, 'headline' => Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_API_MODE'), 'body' => ''];
		}

		$sender = new Sender(
			[
				'mode'        => $mode,
				'hook_url'    => $url,
				'hook_secret' => $secret,
				'token'       => $token,
				'ai_key'      => (string) $this->params->get('ai_key', ''),
				'device'      => $device,
				'base_url'    => $base,
				'timeout'     => self::TIMEOUT,
			]
		);

		$result = $sender->send(
			$this->toJid((string) $numbers[0]),
			Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_MESSAGE'),
			Text::_('PLG_SYSTEM_WHATS360_HOOKTEST_NAME')
		);

		return [
			'ok'       => (bool) $result['ok'],
			'headline' => $result['ok']
				? Text::_($mode === 'hookurl' ? 'PLG_SYSTEM_WHATS360_HOOKTEST_OK' : 'PLG_SYSTEM_WHATS360_HOOKTEST_OK_API')
				: (string) $result['error'],
			'body'     => (string) ($result['raw'] !== '' ? $result['raw'] : $result['error']),
			'code'     => (int) $result['code'],
			'mode'     => $mode,
		];
	}

	/**
	 * The retry engine, built from the saved settings.
	 *
	 * @return  Retry
	 *
	 * @since   1.5.18
	 */
	private function retryEngine(): Retry
	{
		return new Retry($this->params, $this->database(), $this->sender());
	}

	/**
	 * One failed row, sent again from its own stored text.
	 *
	 * @param   int  $id  Row id.
	 *
	 * @return  array<string, mixed>
	 *
	 * @since   1.5.18
	 */
	private function retryOne(int $id): array
	{
		$result = $this->retryEngine()->run($id, true);

		return [
			'ok'       => (bool) $result['ok'],
			'headline' => Text::_($result['key']),
			'body'     => (string) $result['body'],
		];
	}

	/**
	 * Every failed row, one after another.
	 *
	 * @return  array<string, mixed>
	 *
	 * @since   1.5.18
	 */
	private function retryAll(): array
	{
		$engine = $this->retryEngine();
		$ids    = $engine->failed(50);
		$ok     = 0;
		$failed = 0;
		$rows   = [];
		$lines  = [];

		foreach ($ids as $id) {
			$result = $engine->run((int) $id, true);

			$result['ok'] ? $ok++ : $failed++;

			$rows[] = [
				'id'       => (int) $id,
				'ok'       => (bool) $result['ok'],
				'headline' => Text::_($result['key']),
				'body'     => (string) $result['body'],
			];

			$lines[] = '#' . (int) $id . ': ' . Text::_($result['key']);
		}

		// The result is counted by the rows that went, not by the rows that failed:
		// a batch where forty went and one did not is a batch that worked, and the
		// screen says which one did not instead of turning the whole press red.
		return [
			'ok'           => $ok > 0 || $failed === 0,
			'headline'     => Text::sprintf('PLG_SYSTEM_WHATS360_RETRY_ALL_DONE', $ok, $failed),
			'body'         => implode("\n", $lines),
			'count'        => \count($ids),
			'ok_count'     => $ok,
			'failed_count' => $failed,
			'rows'         => $rows,
		];
	}

	/**
	 * The scheduled routine: one automatic pass over the failed rows.
	 *
	 * The signature and the return value are what com_scheduler's own trait
	 * expects, and the lock is the one the send path already uses, so a pass can
	 * never run twice at the same time.
	 *
	 * @return  int
	 *
	 * @since   1.5.18
	 */
	public function runRetryTask(): int
	{
		if (!(int) $this->params->get('retry_enabled', 1)) {
			return self::TASK_OK;
		}

		$engine = $this->retryEngine();

		if (!$engine->takeLock()) {
			return self::TASK_OK;
		}

		try {
			$engine->runDue();
		} catch (\Throwable $e) {
			try {
				Log::add('Whats360 Order Alerts: the retry pass stopped: ' . $e->getMessage(), Log::ERROR, 'plg_system_whats360');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}
		} finally {
			$engine->releaseLock();
		}

		return self::TASK_OK;
	}

	/**
	 * Advertise the routine to com_scheduler.
	 *
	 * @param   EventInterface  $event  The onTaskOptionsList event.
	 *
	 * @return  void
	 *
	 * @since   1.5.18
	 */
	public function onTaskOptionsList(EventInterface $event): void
	{
		try {
			$subject = $event->getArgument('subject');
		} catch (\Throwable $e) {
			return;
		}

		if (!\is_object($subject) || !method_exists($subject, 'addOptions')) {
			return;
		}

		Factory::getApplication()->getLanguage()->load('plg_system_whats360', JPATH_PLUGINS . '/system/whats360');
		$subject->addOptions(['plg_system_whats360.retry' => 'PLG_SYSTEM_WHATS360_TASK_RETRY']);
	}

	/**
	 * Run the routine com_scheduler asked for.
	 *
	 * @param   ExecuteTaskEvent  $event  The onExecuteTask event.
	 *
	 * @return  void
	 *
	 * @since   1.5.18
	 */
	public function onExecuteTask(EventInterface $event): void
	{
		// Written without a type hint on purpose: com_scheduler ships with Joomla,
		// but a site that removed it must load this plugin without a fatal error,
		// so nothing here names a class from that component.
		if (!\is_object($event) || !method_exists($event, 'getRoutineId')) {
			return;
		}

		try {
			$routine = (string) $event->getRoutineId();
		} catch (\Throwable $e) {
			return;
		}

		if ($routine !== 'plg_system_whats360.retry') {
			return;
		}

		$code = self::TASK_OK;

		try {
			$code = $this->runRetryTask();
		} catch (\Throwable $e) {
			$code = self::TASK_NO_RUN;

			try {
				Log::add('Whats360 Order Alerts: the retry task stopped: ' . $e->getMessage(), Log::ERROR, 'plg_system_whats360');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}
		}

		if (method_exists($event, 'setResult')) {
			$now = microtime(true);
			$event->setResult(
				[
					'status'      => $code,
					'duration'    => 0.0,
					'plugin'      => 'whats360',
					'logCategory' => 'plg_system_whats360',
					'startTime'   => $now,
					'endTime'     => $now,
				]
			);
		}
	}

	/**
	 * One draft from the AI button.
	 *
	 * The key and the model come from the plugin's own settings, the situation,
	 * tone and language come from the button, and the answer is text for the
	 * message field. Nothing is saved here and nothing is sent.
	 *
	 * @return  array<string, mixed>
	 *
	 * @since   1.2.5
	 */
	private function draftMessage(): array
	{
		Factory::getApplication()->getLanguage()->load('plg_system_whats360', JPATH_PLUGINS . '/system/whats360');

		$input = Factory::getApplication()->getInput();

		$ai = new Ai($this->params);

		// The text already in the box for that event comes with the request, so a
		// draft is a rewrite of the owner's own message. It is only ever sent to
		// the model: nothing here is saved and nothing is sent to a customer.
		$base = mb_substr(trim((string) $input->get('base', '', 'raw')), 0, 2000);

		return $ai->draft(
			$input->getCmd('event', 'created'),
			$input->getCmd('tone', 'friendly'),
			$input->getString('language', 'English'),
			$base
		);
	}

	/**
	 * The model ids the saved key can use, straight from Google.
	 *
	 * @return  array<string, mixed>
	 *
	 * @since   1.2.5
	 */
	private function modelList(): array
	{
		Factory::getApplication()->getLanguage()->load('plg_system_whats360', JPATH_PLUGINS . '/system/whats360');

		return (new Ai($this->params))->models();
	}

	/**
	 * Whether a URL points at a public host.
	 *
	 * The test button is there to reach the owner's own gateway, not whatever
	 * the site can see on its own network, so loopback, private, link-local and
	 * reserved addresses are refused before any request leaves the server.
	 *
	 * @param   string  $url  The URL to check.
	 *
	 * @return  boolean
	 *
	 * @since   1.5.6
	 */
	private function isPublicAddress(string $url): bool
	{
		$host = strtolower(trim((string) parse_url($url, PHP_URL_HOST), '[]'));

		if ($host === '') {
			return false;
		}

		if ($host === 'localhost' || str_ends_with($host, '.localhost')
			|| str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
			return false;
		}

		if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
			return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
		}

		$resolved = @gethostbynamel($host);

		// A name that does not resolve cannot be dialled at all; the send then
		// fails with its own error, so nothing is refused here for that.
		if (!\is_array($resolved) || $resolved === []) {
			return true;
		}

		foreach ($resolved as $ip) {
			if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
				return false;
			}
		}

		$records = @dns_get_record($host, DNS_AAAA);

		if (\is_array($records)) {
			foreach ($records as $record) {
				$ipv6 = (string) ($record['ipv6'] ?? '');

				if ($ipv6 !== '' && filter_var($ipv6, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
					return false;
				}
			}
		}

		return true;
	}

	/**
	 * The admin screens this plugin offers.
	 *
	 * Every screen is a class behind TabInterface and is added here, in order.
	 * The WordPress build's tabs() does the same job; this is the Joomla seam,
	 * so the remaining screens (connection, devices, send, campaigns, templates,
	 * reports, log, subscription, guide, terms) are each one class and one line
	 * here, and nothing else changes.
	 *
	 * @return  TabRegistry
	 *
	 * @since   1.1.0
	 */
	public function adminTabs(): TabRegistry
	{
		$registry = new TabRegistry();
		$registry->add(new Whats360Tab($this->params));

		return $registry;
	}
}
