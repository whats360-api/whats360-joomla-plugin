<?php
/**
 * @package     Whats360 Order Alerts
 * @subpackage  plg_hikashop_whats360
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

namespace Whats360\Plugin\HikaShop\Whats360\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Log\Log;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\Event;

/**
 * HikaShop bridge.
 *
 * It knows two things: which HikaShop event means which order moment, and how to
 * read one HikaShop order. Everything else - templates, recipients, the send
 * path, the log - belongs to the Whats360 Order Alerts system plugin, which this
 * bridge reaches through one plain event.
 *
 * @since  1.4.0
 */
final class Whats360 extends CMSPlugin
{
	/**
	 * HikaShop status to event key. Only the moments a shop owner cares about.
	 *
	 * @return  array<string, string>
	 *
	 * @since   1.4.0
	 */
	public static function statusEvents(): array
	{
		return [
			'created'   => 'order_created',
			'confirmed' => 'order_confirmed',
			'cancelled' => 'order_cancelled',
			'refunded'  => 'order_refunded',
			'shipped'   => 'order_shipped',
			'delivered' => 'order_delivered',
		];
	}

	/**
	 * Runs after HikaShop has created an order.
	 *
	 * @param   object  $order       The HikaShop order.
	 * @param   bool    $send_email  Whether HikaShop will email the customer.
	 *
	 * @return  void
	 *
	 * @since   1.4.0
	 */
	public function onAfterOrderCreate(&$order, &$send_email): void
	{
		$this->fire('order_created', $order);
	}

	/**
	 * Runs after HikaShop has saved an order.
	 *
	 * HikaShop raises this event on every save, including saves that changed
	 * nothing. A status that did not move is not a status change.
	 *
	 * @param   object  $order       The HikaShop order.
	 * @param   bool    $send_email  Whether HikaShop will email the customer.
	 *
	 * @return  void
	 *
	 * @since   1.4.0
	 */
	public function onAfterOrderUpdate(&$order, &$send_email): void
	{
		if (!\is_object($order) || !isset($order->order_status)) {
			return;
		}

		$current = strtolower(trim((string) $order->order_status));
		$old     = isset($order->old->order_status) ? strtolower(trim((string) $order->old->order_status)) : '';

		if ($current === '' || $current === $old) {
			return;
		}

		$map = self::statusEvents();

		if (!isset($map[$current])) {
			return;
		}

		$this->fire($map[$current], $order);
	}

	/**
	 * Read one HikaShop order and raise the generic event.
	 *
	 * @param   string  $event  Event key.
	 * @param   mixed   $order  The HikaShop order.
	 *
	 * @return  void
	 *
	 * @since   1.4.0
	 */
	private function fire(string $event, $order): void
	{
		if (!\is_object($order)) {
			return;
		}

		$orderId = isset($order->order_id) ? (int) $order->order_id : 0;

		if ($orderId < 1) {
			return;
		}

		// The event object is trusted for one thing only: which order this is. The
		// number the customer was given, the total and the currency are read from
		// the order row itself, because the object a status change carries is not
		// the whole order, and a message built from a partial object tells the
		// customer the wrong thing. The same read serves all six events.
		$row = $this->orderRow($orderId);

		$data = [
			'event'          => $event,
			'store'          => 'hikashop',
			'order_id'       => $orderId,
			'order_number'   => $row !== null && isset($row->order_number) ? trim((string) $row->order_number) : '',
			'order_total'    => $row !== null && isset($row->order_full_price) ? (float) $row->order_full_price : null,
			'order_currency' => $row !== null ? $this->currencyCode((int) ($row->order_currency_id ?? 0)) : '',
			'customer_name'  => $this->customerName($order),
			'language'       => $row !== null && isset($row->order_lang) ? trim((string) $row->order_lang) : '',
		];

		try {
			$app = Factory::getApplication();

			// dispatch() is the documented way to raise an event on Joomla 5 and 6.
			// triggerEvent() still works there but is deprecated, and it is removed
			// in Joomla 7, so the bridge speaks the current form. The listener
			// accepts both, which keeps an older bridge working.
			$app->getDispatcher()->dispatch(
				'onWhats360OrderAlert',
				new Event('onWhats360OrderAlert', ['data' => $data])
			);
		} catch (\Throwable $e) {
			// A broken listener must never break a HikaShop order, and a dispatch that
			// fails must not vanish either: the reason goes to the log the owner reads.
			try {
				Log::add('Whats360 Order Alerts: the order event could not be dispatched: ' . $e->getMessage(), Log::ERROR, 'plg_system_whats360');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}
		}
	}

	/**
	 * The parts of one order row the message is built from.
	 *
	 * Read from the order table by the order id, for every event: HikaShop hands
	 * a status change an object that holds only the columns that save touched, so
	 * the event object cannot be the source of the number, the total or the
	 * currency. The language column is read in the same query and dropped on its
	 * own if the site's order table does not have it, so a missing column can
	 * never cost the three that matter.
	 *
	 * @param   int  $orderId  The order id.
	 *
	 * @return  object|null  The row, or null when it cannot be read.
	 *
	 * @since   1.5.20
	 */
	private function orderRow(int $orderId): ?object
	{
		if ($orderId < 1) {
			return null;
		}

		$columnSets = [
			['order_number', 'order_full_price', 'order_currency_id', 'order_lang'],
			['order_number', 'order_full_price', 'order_currency_id'],
		];

		$error = '';

		foreach ($columnSets as $columns) {
			try {
				$db = Factory::getContainer()->get(DatabaseInterface::class);

				$select = [];

				foreach ($columns as $column) {
					$select[] = $db->quoteName($column);
				}

				$query = $db->getQuery(true)
					->select($select)
					->from($db->quoteName('#__hikashop_order'))
					->where($db->quoteName('order_id') . ' = :oid')
					->bind(':oid', $orderId, \Joomla\Database\ParameterType::INTEGER);

				$row = $db->setQuery($query, 0, 1)->loadObject();

				if (\is_object($row)) {
					return $row;
				}

				return null;
			} catch (\Throwable $e) {
				$error = $e->getMessage();
			}
		}

		try {
			Log::add('Whats360 Order Alerts: the order row could not be read: ' . $error, Log::ERROR, 'plg_system_whats360');
		} catch (\Throwable $ignored) {
			// Nothing else to do.
		}

		return null;
	}

	/**
	 * Customer name for the message.
	 *
	 * The name is not on the order object itself. On a fresh order the billing
	 * address HikaShop has just taken is the copy in $order->cart; on a status
	 * change the event may hand over nothing but the order id, so the address row
	 * the order points at is read as the last resort. The older candidates stay,
	 * so anything that fills them today keeps working.
	 *
	 * @param   object  $order  The HikaShop order.
	 *
	 * @return  string
	 *
	 * @since   1.4.0
	 */
	private function customerName($order): string
	{
		$addresses = [
			$order->cart->billing_address ?? null,
			$order->billing_address ?? null,
			$order->cart->shipping_address ?? null,
			$order->shipping_address ?? null,
		];

		foreach ($addresses as $address) {
			$name = $this->addressName($address);

			if ($name !== '') {
				return $name;
			}
		}

		foreach (['customer', 'order_user'] as $property) {
			if (!isset($order->$property) || !\is_object($order->$property)) {
				continue;
			}

			foreach (['name', 'customer_name', 'username'] as $field) {
				if (isset($order->$property->$field) && '' !== trim((string) $order->$property->$field)) {
					return trim((string) $order->$property->$field);
				}
			}
		}

		foreach (['order_user_name', 'customer_name'] as $field) {
			if (isset($order->$field) && '' !== trim((string) $order->$field)) {
				return trim((string) $order->$field);
			}
		}

		return $this->addressNameFromDatabase(isset($order->order_id) ? (int) $order->order_id : 0);
	}

	/**
	 * First, middle and last name of one address object, in HikaShop's own order.
	 *
	 * @param   mixed  $address  A HikaShop address object, or anything else.
	 *
	 * @return  string
	 *
	 * @since   1.5.13
	 */
	private function addressName($address): string
	{
		if (!\is_object($address)) {
			return '';
		}

		$parts = [];

		foreach (['address_firstname', 'address_middle_name', 'address_lastname'] as $field) {
			if (isset($address->$field)) {
				$part = trim((string) $address->$field);

				if ($part !== '') {
					$parts[] = $part;
				}
			}
		}

		return implode(' ', $parts);
	}

	/**
	 * The name on the address row the order points at.
	 *
	 * A status change can hand the event an object holding the order id and
	 * little else, so the address id is read from the order row rather than
	 * trusted from the object.
	 *
	 * @param   int  $orderId  Order id.
	 *
	 * @return  string
	 *
	 * @since   1.5.13
	 */
	private function addressNameFromDatabase(int $orderId): string
	{
		if ($orderId < 1) {
			return '';
		}

		try {
			$db = Factory::getContainer()->get(DatabaseInterface::class);

			$query = $db->getQuery(true)
				->select([$db->quoteName('order_billing_address_id'), $db->quoteName('order_shipping_address_id')])
				->from($db->quoteName('#__hikashop_order'))
				->where($db->quoteName('order_id') . ' = ' . $orderId);

			$row = $db->setQuery($query, 0, 1)->loadObject();

			if (!\is_object($row)) {
				return '';
			}

			foreach (['order_billing_address_id', 'order_shipping_address_id'] as $column) {
				$addressId = (int) ($row->$column ?? 0);

				if ($addressId < 1) {
					continue;
				}

				$query = $db->getQuery(true)
					->select(
						[
							$db->quoteName('address_firstname'),
							$db->quoteName('address_middle_name'),
							$db->quoteName('address_lastname'),
						]
					)
					->from($db->quoteName('#__hikashop_address'))
					->where($db->quoteName('address_id') . ' = ' . $addressId);

				$name = $this->addressName($db->setQuery($query, 0, 1)->loadObject());

				if ($name !== '') {
					return $name;
				}
			}
		} catch (\Throwable $e) {
			// A name is a nicety: a store table that cannot be read must not stop the message.
		}

		return '';
	}

	/**
	 * Currency code for a HikaShop currency id.
	 *
	 * @param   int  $currencyId  Currency id.
	 *
	 * @return  string
	 *
	 * @since   1.4.0
	 */
	private function currencyCode(int $currencyId): string
	{
		if ($currencyId < 1) {
			return '';
		}

		try {
			$db    = Factory::getContainer()->get(DatabaseInterface::class);
			$query = $db->getQuery(true)
				->select($db->quoteName('currency_code'))
				->from($db->quoteName('#__hikashop_currency'))
				->where($db->quoteName('currency_id') . ' = ' . $currencyId);

			return (string) $db->setQuery($query, 0, 1)->loadResult();
		} catch (\Throwable $e) {
			return '';
		}
	}
}
