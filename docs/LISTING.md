# Listing text — Whats360 Order Alerts for HikaShop

Copy-paste blocks for the directory pages. Nothing here is published automatically: paste a block into the page yourself, in the field the heading names.

| Block | Where it goes |
|---|---|
| Short description | The one-line summary a directory shows in search results and at the top of the page |
| Long description | The body of the listing page |
| Feature bullets | The feature list, under the long description |
| Directory fields | Version, licence, platform and links, for the submission form |

## English

### Short description

```text
WhatsApp order alerts for HikaShop on Joomla 5 and 6: every new order, confirmation, shipment, delivery, cancellation and refund sent to the store owner's phone through your own Whats360 account, with your own template.
```

### Long description

```text
Whats360 Order Alerts sends a WhatsApp message to the store owner when something happens to a HikaShop order.

Six moments, one switch each: created, confirmed, shipped, delivered, cancelled and refunded. On a fresh install only created is on, so a new store never messages about a moment its owner did not choose.

The message text is your own, with five placeholders for the order's values: order number, total, currency, customer name and site name. An example template:

```
Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.
```

One message per moment and per language on the Templates tab, so an Arabic order takes the Arabic template and an English one takes the English template. A placeholder the order does not provide is removed instead of being printed as braces.

Two connection modes: **Direct API** with your account token and device, or **HookURL** with a receiving link you create in the dashboard.

A read-only message log shows every attempt, its HTTP code and what the gateway answered, and every skipped event with its reason: an empty token, an empty device, no recipient, an unusable number, or the same order, event and number already sent.

Nothing is sent twice: the duplicate guard refuses a repeated event per order, per event and per number.

An AI button writes the message for one moment and one language with your own Google Gemini key; it never sends and never saves.

The plugin listens to the store's order events and never changes an order, a price or a status. It ships its own update server, so Joomla offers new versions like any other extension.

Requirements: Joomla 5 or 6, HikaShop, PHP 8.1 or later, and a Whats360 account with a token and a device (or an Incoming webhook).
```

### Feature bullets

```text
* Six order moments with one switch each: created, confirmed, shipped, delivered, cancelled, refunded
* Your own template with five placeholders, one text per moment and per language
* Two connection modes: Direct API (token and device) or HookURL
* Read-only message log with the HTTP code and the gateway's answer for every attempt, and the reason for every skipped event
* Duplicate protection: the same order, event and number is never sent twice
* AI button that writes the message with your own Google Gemini key and never sends
* Admin screens in English and Arabic (en-GB, ar-EG, ar-AA)
* Self-hosted update server, so Joomla shows new versions
* Works with status changes made in the administrator as well as from the storefront
* GPL-2.0-or-later, free
```

### Directory fields

| Field | Value |
|---|---|
| Extension name | Whats360 Order Alerts for HikaShop |
| Element | `pkg_whats360_order_alerts` |
| Version | 1.5.23 |
| Joomla | 5 and 6 |
| PHP | 8.1 or later |
| Store | HikaShop (tested on 6.8.3 and 6.8.4) |
| Licence | GNU GPL v2 or later |
| JED listing | 18312, published on JED as "Notivane Order Alerts for HIKASHOP", version 1.5.23, last updated 11 December 2026 |
| Support | https://whats360.live/user/tickets |

---

## العربية

### وصف قصير

```text
تنبيهات طلبات واتساب لهيكاشوب على جوملا 5 و6: كل طلب جديد وتأكيد وشحن وتسليم وإلغاء واسترجاع يصل إلى هاتف صاحب المتجر عبر حساب Whats360 الخاص بك، بقالبك أنت.
```

### وصف طويل

```text
ترسل الإضافة رسالة واتساب إلى صاحب المتجر عندما يحدث شيء لطلب في هيكاشوب.

وست لحظات، لكل واحدة مفتاح: إنشاء، تأكيد، شحن، تسليم، إلغاء، استرجاع. وفي التثبيت الجديد تكون لحظة الإنشاء وحدها مفتوحة، فالمتجر الجديد لا يراسل عن لحظة لم يخترها صاحبها.

ونص الرسالة نصك أنت، وفيه خمسة متغيرات لقيم الطلب: رقم الطلب والإجمالي والعملة واسم العميل واسم الموقع. مثال قالب:

```
Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.
```

ورسالة لكل لحظة ولكل لغة في تبويب Templates، فيأخذ الطلب العربي القالب العربي ويأخذ الإنجليزي القالب الإنجليزي. والمتغير الذي لا تأتي له قيمة يُحذف من الرسالة بدل أن يُطبع بين قوسين.

وطريقتان للاتصال: **Direct API** بتوكن حسابك والجهاز، أو **HookURL** برابط استقبال تنشئه في لوحة التحكم.

وسجل رسائل للقراءة فقط يعرض كل محاولة وكود HTTP وماذا أجابت البوابة، وكل حدث متجاوز بسببه: توكن فارغ، أو جهاز فارغ، أو لا مستلم، أو رقم غير صالح، أو أن الطلب والحدث والرقم نفسها أُرسلت قبل ذلك.

ولا يُرسل شيء مرتين: حماية التكرار ترفض الحدث المتكرر لكل طلب ولكل حدث ولكل رقم.

وزر الذكاء الاصطناعي يكتب رسالة لحظة واحدة ولغة واحدة بمفتاحك من Google Gemini، ولا يرسل ولا يحفظ.

والإضافة تستمع إلى أحداث طلبات المتجر ولا تغيّر طلبًا ولا سعرًا ولا حالة. وتعلن خادم تحديثات خاصًا بها، فتعرض جوملا الإصدارات الجديدة كأي امتداد آخر.

المتطلبات: جوملا 5 أو 6، وهيكاشوب، و PHP 8.1 أو أحدث، وحساب Whats360 بتوكن وجهاز (أو ويبهوك داخلي).
```

### نقاط المزايا

```text
* ست لحظات للطلب بمفتاح لكل واحدة: إنشاء وتأكيد وشحن وتسليم وإلغاء واسترجاع
* قالبك أنت بخمسة متغيرات، ونص لكل لحظة ولكل لغة
* طريقتان للاتصال: Direct API (توكن وجهاز) أو HookURL
* سجل رسائل للقراءة فقط بكود HTTP وردّ البوابة لكل محاولة، وسبب كل حدث متجاوز
* حماية من التكرار: الطلب والحدث والرقم نفسها لا تُرسل مرتين
* زر ذكاء اصطناعي يكتب الرسالة بمفتاحك من Google Gemini ولا يرسل
* شاشات إدارة بالإنجليزية والعربية (en-GB وar-EG وar-AA)
* خادم تحديثات خاص، فتعرض جوملا الإصدارات الجديدة
* يعمل مع تغييرات الحالة من لوحة التحكم ومن واجهة المتجر
* رخصة GPL-2.0-or-later، مجانية
```

### بيانات صفحة الدليل

| الحقل | القيمة |
|---|---|
| اسم الامتداد | Whats360 Order Alerts for HikaShop |
| العنصر | `pkg_whats360_order_alerts` |
| الإصدار | 1.5.23 |
| جوملا | 5 و6 |
| PHP | 8.1 أو أحدث |
| المتجر | هيكاشوب (تم الاختبار على 6.8.3 و6.8.4) |
| الرخصة | GNU GPL الإصدار 2 أو أحدث |
| صفحة JED | 18312، وهي منشورة على JED باسم "Notivane Order Alerts for HIKASHOP"، الإصدار 1.5.23، آخر تحديث 11 ديسمبر 2026 |
| الدعم | https://whats360.live/user/tickets |
