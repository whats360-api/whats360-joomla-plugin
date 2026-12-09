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

namespace Whats360\Plugin\System\Whats360\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Log\Log;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Registry\Registry;

/**
 * Sending a failed message again.
 *
 * Three ways in, one rule set: the button on a failed row, the button over the
 * table that repeats every failed row, and the scheduled task that does it on
 * its own. All three send the text stored in the row to the address stored in
 * the row, and all three update that same row: no new row, no new event.
 *
 * What a retry may and may not do:
 * - It skips the same-text check, because an owner pressing the button is a
 *   decision, not an accident.
 * - It never skips the already-sent check: a customer who already has the
 *   message is not sent it again.
 * - The automatic pass retries transport and server failures only (no answer,
 *   a timeout, a 5xx). A 4xx or a settings error is not retried, because it
 *   would fail the same way and hammer the API.
 * - Three attempts, then the row is marked as given up. Rows older than a day
 *   are left alone.
 *
 * @since  1.5.18
 */
final class Retry
{
	/**
	 * Attempts one row gets before the automatic pass gives up on it.
	 *
	 * @var    int
	 * @since  1.5.18
	 */
	public const MAX_ATTEMPTS = 3;

	/**
	 * How old a row may be and still be retried on its own.
	 *
	 * @var    int
	 * @since  1.5.18
	 */
	public const MAX_AGE_HOURS = 24;

	/**
	 * Name of the lock that keeps two automatic passes apart.
	 *
	 * @var    string
	 * @since  1.5.18
	 */
	public const LOCK = 'w360_retry_failed';

	/**
	 * Saved settings.
	 *
	 * @var    Registry
	 * @since  1.5.18
	 */
	private $params;

	/**
	 * Database driver.
	 *
	 * @var    DatabaseInterface
	 * @since  1.5.18
	 */
	private $db;

	/**
	 * The sender, built once by the caller from the saved settings.
	 *
	 * @var    Sender
	 * @since  1.5.18
	 */
	private $sender;

	/**
	 * Constructor.
	 *
	 * @param   Registry           $params  Saved settings.
	 * @param   DatabaseInterface  $db      Database driver.
	 * @param   Sender             $sender  The send path.
	 *
	 * @since   1.5.18
	 */
	public function __construct(Registry $params, DatabaseInterface $db, Sender $sender)
	{
		$this->params = $params;
		$this->db     = $db;
		$this->sender = $sender;
	}

	/**
	 * The log table.
	 *
	 * @return  string
	 *
	 * @since   1.5.18
	 */
	private function table(): string
	{
		return '#__notivane_order_alerts_log';
	}

	/**
	 * Minutes between two automatic attempts on the same row.
	 *
	 * @return  int
	 *
	 * @since   1.5.18
	 */
	public function minutes(): int
	{
		$minutes = (int) $this->params->get('retry_minutes', 10);

		if ($minutes < 1) {
			$minutes = 10;
		}

		return $minutes > 1440 ? 1440 : $minutes;
	}

	/**
	 * Take the pass lock, so two passes never run together.
	 *
	 * On a database without named locks the call fails and the pass runs anyway:
	 * every row it touches is re-read and updated one at a time, and the worst
	 * case is a message sent twice, which is why the lock is worth having.
	 *
	 * @return  bool
	 *
	 * @since   1.5.18
	 */
	public function takeLock(): bool
	{
		try {
			return (int) $this->db->setQuery('SELECT GET_LOCK(' . $this->db->quote(self::LOCK) . ', 0)')->loadResult() === 1;
		} catch (\Throwable $e) {
			return true;
		}
	}

	/**
	 * Release the pass lock.
	 *
	 * @return  void
	 *
	 * @since   1.5.18
	 */
	public function releaseLock(): void
	{
		try {
			$this->db->setQuery('SELECT RELEASE_LOCK(' . $this->db->quote(self::LOCK) . ')')->execute();
		} catch (\Throwable $e) {
			// The lock dies with the connection.
		}
	}

	/**
	 * Ids of the failed rows a button may repeat: text and address both stored.
	 *
	 * @param   int  $limit  How many.
	 *
	 * @return  array<int, int>
	 *
	 * @since   1.5.18
	 */
	public function failed(int $limit = 50): array
	{
		try {
			$query = $this->db->getQuery(true)
				->select($this->db->quoteName('id'))
				->from($this->db->quoteName($this->table()))
				->where($this->db->quoteName('status') . ' = ' . $this->db->quote('failed'))
				->where($this->db->quoteName('message') . ' <> ' . $this->db->quote(''))
				->where($this->db->quoteName('recipient') . ' <> ' . $this->db->quote(''))
				->order($this->db->quoteName('id') . ' ASC');

			return array_map('intval', (array) $this->db->setQuery($query, 0, $limit)->loadColumn());
		} catch (\Throwable $e) {
			return [];
		}
	}

	/**
	 * Ids of the rows the automatic pass should try now.
	 *
	 * @param   int  $limit  How many.
	 *
	 * @return  array<int, int>
	 *
	 * @since   1.5.18
	 */
	public function due(int $limit = 20): array
	{
		try {
			$now    = Factory::getDate()->toSql();
			$oldest = Factory::getDate('-' . self::MAX_AGE_HOURS . ' hours')->toSql();
			$query = $this->db->getQuery(true)
				->select($this->db->quoteName('id'))
				->from($this->db->quoteName($this->table()))
				->where($this->db->quoteName('status') . ' = ' . $this->db->quote('failed'))
				->where($this->db->quoteName('attempts') . ' < ' . self::MAX_ATTEMPTS)
				->where('(' . $this->db->quoteName('next_try') . ' IS NULL OR ' . $this->db->quoteName('next_try') . ' <= :now)')
				->bind(':now', $now)
				->where($this->db->quoteName('created') . ' >= :oldest')
				->bind(':oldest', $oldest)
				->where('(' . $this->db->quoteName('http_code') . ' = 0 OR ' . $this->db->quoteName('http_code') . ' >= 500)')
				->where($this->db->quoteName('message') . ' <> ' . $this->db->quote(''))
				->where($this->db->quoteName('recipient') . ' <> ' . $this->db->quote(''))
				->order($this->db->quoteName('id') . ' ASC');

			return array_map('intval', (array) $this->db->setQuery($query, 0, $limit)->loadColumn());
		} catch (\Throwable $e) {
			return [];
		}
	}

	/**
	 * One automatic pass over the rows that are due.
	 *
	 * @return  array{ok: int, failed: int}
	 *
	 * @since   1.5.18
	 */
	public function runDue(): array
	{
		$ok = $failed = 0;

		foreach ($this->due() as $id) {
			$result = $this->run($id, false);
			$result['ok'] ? $ok++ : $failed++;
		}

		return ['ok' => $ok, 'failed' => $failed];
	}

	/**
	 * Send one row again and update that row.
	 *
	 * @param   int   $id      Row id.
	 * @param   bool  $manual  True when an owner pressed a button.
	 *
	 * @return  array{ok: bool, key: string, body: string}
	 *
	 * @since   1.5.18
	 */
	public function run(int $id, bool $manual): array
	{
		if ($id < 1) {
			return ['ok' => false, 'key' => 'PLG_SYSTEM_WHATS360_RETRY_NOT_FOUND', 'body' => ''];
		}

		try {
			$query = $this->db->getQuery(true)
				->select('*')
				->from($this->db->quoteName($this->table()))
				->where($this->db->quoteName('id') . ' = :id')
				->bind(':id', $id, ParameterType::INTEGER);
			$row = $this->db->setQuery($query, 0, 1)->loadObject();
		} catch (\Throwable $e) {
			return ['ok' => false, 'key' => 'PLG_SYSTEM_WHATS360_RETRY_NOT_FOUND', 'body' => ''];
		}

		if (!$row) {
			return ['ok' => false, 'key' => 'PLG_SYSTEM_WHATS360_RETRY_NOT_FOUND', 'body' => ''];
		}

		$status = (string) $row->status;

		// A manual press may lift a row that the automatic pass gave up on; the
		// automatic pass itself only ever looks at rows still marked failed.
		if ($status !== 'failed' && !($manual && $status === 'gave up')) {
			return ['ok' => false, 'key' => 'PLG_SYSTEM_WHATS360_RETRY_NOT_FAILED', 'body' => ''];
		}

		$message   = (string) $row->message;
		$recipient = (string) $row->recipient;
		$customer  = (string) ($row->customer_name ?? '');

		if (trim($message) === '' || trim($recipient) === '') {
			return ['ok' => false, 'key' => 'PLG_SYSTEM_WHATS360_RETRY_NO_TEXT', 'body' => ''];
		}

		// A customer who already received this order's message for this event is
		// not sent it again, however many times a button is pressed.
		$sent = $this->alreadySent($row);

		// A check that could not be read is not an answer: the row is left exactly
		// as it is - no status, no attempts, no next try - so the next pass tries it
		// again instead of closing it for good on a guess.
		if ($sent === null) {
			return ['ok' => false, 'key' => 'PLG_SYSTEM_WHATS360_RETRY_UNKNOWN', 'body' => ''];
		}

		if ($sent) {
			$this->update($id, [
				'status'   => 'gave up',
				'reason'   => Text::_('PLG_SYSTEM_WHATS360_SKIP_ALREADY_SENT'),
				'next_try' => null,
			]);

			return ['ok' => false, 'key' => 'PLG_SYSTEM_WHATS360_SKIP_ALREADY_SENT', 'body' => ''];
		}

		$missing = $this->sender->missing();

		if ($missing !== '') {
			return ['ok' => false, 'key' => $missing, 'body' => ''];
		}

		// The name the row was written with goes back with the message: the
		// receiving link builds its fields from it, and an empty name is a message
		// the webhook fills differently from the first attempt.
		$result   = $this->sender->send($recipient, $message, $customer);
		$ok       = (bool) $result['ok'];
		$code     = (int) $result['code'];
		$attempts = (int) ($row->attempts ?? 0) + 1;
		$next     = null;
		$key      = 'PLG_SYSTEM_WHATS360_RETRY_OK';
		$reason   = '';
		$status   = $ok ? 'sent' : 'failed';

		if (!$ok) {
			$reason    = (string) $result['error'];
			$retryable = $code === 0 || $code >= 500;

			if ($attempts >= self::MAX_ATTEMPTS) {
				$status = 'gave up';
				$key    = 'PLG_SYSTEM_WHATS360_RETRY_GAVE_UP';
				$reason = trim($reason . ' ' . Text::_('PLG_SYSTEM_WHATS360_RETRY_MAX_ATTEMPTS'));
			} elseif (!$retryable) {
				$status = 'gave up';
				$key    = 'PLG_SYSTEM_WHATS360_RETRY_NOT_RETRYABLE';
				$reason = trim($reason . ' ' . Text::_('PLG_SYSTEM_WHATS360_RETRY_NOT_RETRYABLE'));
			} else {
				$key  = 'PLG_SYSTEM_WHATS360_RETRY_FAILED';
				$next = Factory::getDate('+' . $this->minutes() . ' minutes')->toSql();
			}
		}

		$this->update($id, [
			'status'    => $status,
			'http_code' => $code,
			'response'  => (string) $result['raw'],
			'reason'    => $reason,
			'attempts'  => $attempts,
			'next_try'  => $next,
		]);

		return ['ok' => $ok, 'key' => $key, 'body' => $ok ? '' : $reason];
	}

	/**
	 * Whether this order, event and recipient already has a message.
	 *
	 * @param   object  $row  The row being retried.
	 *
	 * @return  bool|null  True when a message already went out, false when none did, null when the
	 *                      answer cannot be read.
	 *
	 * @since   1.5.18
	 */
	private function alreadySent(object $row): ?bool
	{
		// The values go into their own variables first: bind() takes its value by
		// reference, and PHP 8 refuses an expression such as (int) $row->order_id
		// there. One of those threw before the query ran, and the catch below then
		// read as "already sent" for every row.
		$event     = (string) ($row->event ?? '');
		$orderId   = (int) ($row->order_id ?? 0);
		$recipient = (string) ($row->recipient ?? '');
		$rowId     = (int) ($row->id ?? 0);

		try {
			$query = $this->db->getQuery(true)
				->select('COUNT(*)')
				->from($this->db->quoteName($this->table()))
				->where($this->db->quoteName('event') . ' = :event')->bind(':event', $event)
				->where($this->db->quoteName('order_id') . ' = :oid')->bind(':oid', $orderId, ParameterType::INTEGER)
				->where($this->db->quoteName('recipient') . ' = :rcpt')->bind(':rcpt', $recipient)
				->where($this->db->quoteName('status') . ' = ' . $this->db->quote('sent'))
				->where($this->db->quoteName('id') . ' <> :id')->bind(':id', $rowId, ParameterType::INTEGER);

			return (int) $this->db->setQuery($query, 0, 1)->loadResult() > 0;
		} catch (\Throwable $e) {
			// Cannot tell is not the same as already sent. The caller leaves the row
			// alone rather than closing it on a guess, and the reason is logged here
			// so a check that never runs cannot pass in silence again.
			try {
				Log::add('Whats360 Order Alerts: the already-sent check could not be read: ' . $e->getMessage(), Log::WARNING, 'plg_system_whats360');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}

			return null;
		}
	}

	/**
	 * Write the result back into the same row.
	 *
	 * @param   int    $id     Row id.
	 * @param   array  $values Column => value.
	 *
	 * @return  void
	 *
	 * @since   1.5.18
	 */
	private function update(int $id, array $values): void
	{
		try {
			$row       = (object) $values;
			$row->id   = $id;
			$this->db->updateObject($this->table(), $row, 'id');
		} catch (\Throwable $e) {
			try {
				Log::add('Whats360 Order Alerts: a retried row could not be updated: ' . $e->getMessage(), Log::ERROR, 'plg_system_whats360');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}
		}
	}
}
