# FAQ

**Is this the same plugin as the WordPress one?**
No. This package is the Joomla build. It has four tabs (Plugin, Templates, AI drafts, Guide) and one Message log screen. The WordPress plugin has twenty tabs and a different feature set.

**Which stores does it work with?**
HikaShop is the store it was built and verified against. VirtueMart, J2Store, Phoca Cart and a generic event that any other extension can call are planned and are not in a released build. The plugin listens to the store's order events; without a supported store there is nothing to listen to.

**Do I need an API token?**
In Direct API mode, yes: the token and the device. In HookURL mode you need an Incoming webhook instead, and no token.

**What is the difference between Direct API and HookURL?**
Direct API sends straight to the Whats360 service API with your token and device. HookURL posts to an Incoming webhook you created in the dashboard; it needs no token but needs the webhook, its field mapping and its auto reply set correctly.

**Which events can send a message?**
Order created, confirmed, shipped, delivered, cancelled and refunded, each with its own switch.

**Can the same order send twice?**
No. The same order, event and number that already received a message is skipped, and the log row says so.

**Can I send to more than one number?**
Yes. Put every number in Recipients, one per line or separated by commas. Every message goes to all of them, and the test goes to the first.

**Why did nothing arrive when the test said it worked?**
A link with no Incoming webhook behind it answers 200 and produces no message. Check the webhook exists, its field mapping is `phone`, `message` and `name`, and its auto reply box contains `{{message_field}}`.

**Does the AI writer send anything?**
No. It writes a draft into the Message field and stops there.

**What leaves my site?**
The order message goes to the Whats360 service API, or to your HookURL, with the recipient number and the message text. When you press Write a draft, the brief goes from the site's server to Google Gemini with your own key. The plugin keeps its own log table so you can see every attempt.

**Is the plugin free?**
It is free software under the GNU General Public License version 2 or later, with no warranty, as that licence says. Using it means using the Whats360 service, which has its own plan, terms and refund policy.

**Where do I get support?**
Start with the account area at https://whats360.live/user/ . There is a walkthrough video at https://youtu.be/-T4ANjGTJ34 and a playlist at https://www.youtube.com/playlist?list=PLYCgFoF0S_CxXOUIHBJqlv88rwu_PrhuC . To reach a person, open a ticket at https://whats360.live/user/tickets or message the support number on WhatsApp: 201030741766 ([chat on WhatsApp with a message pre-filled](https://wa.me/201030741766?text=%D9%85%D8%B1%D8%AD%D8%A8%D9%8B%D8%A7%D8%8C%20%D8%AC%D8%A7%D9%8A%20%D9%85%D9%86%20%D8%A8%D9%84%D8%AC%D9%86%20Whats360%20Order%20Alerts%20%D8%B9%D9%84%D9%89%20%D8%AC%D9%88%D9%85%D9%84%D8%A7%20%D9%88%D8%B9%D8%A7%D9%8A%D8%B2%20%D9%85%D8%B3%D8%A7%D8%B9%D8%AF%D8%A9)).
