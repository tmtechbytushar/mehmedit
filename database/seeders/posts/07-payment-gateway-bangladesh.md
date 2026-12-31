=== bn
পেমেন্ট গেটওয়ে বাংলাদেশ: ওয়েবসাইটে বিকাশ ও কার্ডে টাকা নেওয়ার উপায়

পেমেন্ট গেটওয়ে কী, বিকাশ মার্চেন্ট নিতে কী কাগজ লাগে, হাতে ট্রানজেকশন মেলানোর ঝুঁকি আর নিরাপদে বসানোর নিয়ম, এক লেখায়।

কাস্টমার রাত একটায় টাকা পাঠিয়ে স্ক্রিনশট দিলেন। আপনি ঘুমে। সকালে উঠে মেলাতে গিয়ে দেখলেন ট্রানজেকশন আইডিটা অন্য কারও। পেমেন্ট গেটওয়ে এই পুরো ঝামেলাটা সরিয়ে দেয়।

## পেমেন্ট গেটওয়ে কী

এটা আপনার ওয়েবসাইট আর কাস্টমারের বিকাশ, নগদ বা কার্ডের মাঝখানের যাচাইকারী। কাস্টমার টাকা দেন, গেটওয়ে নিশ্চিত হয়, তারপর আপনার সাইটকে জানায় "এই অর্ডারের টাকা এসেছে"। আপনাকে কিছু মেলাতে হয় না।

## টাকা নেওয়ার তিনটা পথ

| পথ | সুবিধা | অসুবিধা |
| --- | --- | --- |
| হাতে মেলানো (Send Money আর আইডি) | কাগজপত্র লাগে না | সময় যায়, ভুয়া আইডি আসে |
| এক কোম্পানির গেটওয়ে (যেমন বিকাশ) | চেনা নাম, সরাসরি চুক্তি | শুধু ওই একটা মাধ্যম |
| সবগুলো একসাথে দেয় এমন গেটওয়ে | কার্ড, বিকাশ, নগদ এক জায়গায় | কোম্পানিভেদে চার্জ আর শর্ত আলাদা |

দ্বিতীয় ধরনের উদাহরণ বিকাশের Payment Gateway, তৃতীয় ধরনের মধ্যে আছে SSLCommerz, shurjoPay বা aamarPay-র মতো কোম্পানি।

## কী কী কাগজ লাগে

বিকাশের মার্চেন্ট অ্যাকাউন্ট বা কোনো গেটওয়েতে আবেদন করতে সাধারণত চাওয়া হয়:

- ট্রেড লাইসেন্স
- জাতীয় পরিচয়পত্র
- TIN সার্টিফিকেট
- ব্যবসার নামে ব্যাংক অ্যাকাউন্ট
- চালু ওয়েবসাইট, সাথে যোগাযোগ, প্রাইভেসি আর টাকা ফেরতের পাতা

ট্রেড লাইসেন্সের নাম আর ব্যাংক অ্যাকাউন্টের নাম এক না হলে আবেদন আটকে যেতে পারে, তাই আগে মিলিয়ে নিন। তালিকাটা সময়ে বদলায়, আবেদনের আগে কোম্পানির কাছ থেকে নিশ্চিত হন।

## চার্জ কত

প্রতিটা লেনদেনে একটা শতাংশ কাটা হয়। কত, সেটা ব্যবসার ধরন, লেনদেনের পরিমাণ আর চুক্তির ওপর নির্ভর করে। ইন্টারনেটে যে সংখ্যাগুলো ঘোরে সেগুলো একটার সাথে আরেকটা মেলে না, তাই সরাসরি কোম্পানির কাছে লিখিত চান। সাথে জেনে নিন:

- সেটআপ ফি বা বছরে কোনো ফি আছে কি না
- টাকা ব্যাংকে আসতে কত দিন লাগে
- কাস্টমারকে ফেরত দিলে চার্জটাও ফেরত আসে কি না

## নিরাপদে বসানোর নিয়ম

এই অংশটা আপনার ডেভেলপারকে দেখান। বেশিরভাগ সমস্যা হয় এখানেই।

1. **শুধু "Success" পাতা দেখে অর্ডার কনফার্ম করা যাবে না।** ওই ঠিকানা যে কেউ ব্রাউজারে লিখে খুলতে পারে।
2. সাইট নিজে গেটওয়েকে জিজ্ঞেস করবে টাকা সত্যিই এসেছে কি না।
3. টাকার অঙ্ক আর অর্ডার নম্বর মিলিয়ে দেখবে।
4. একই ট্রানজেকশন দিয়ে যেন দুবার অর্ডার কনফার্ম না হয়।
5. API-র গোপন কী কখনো ওয়েবসাইটের সামনের কোডে থাকবে না।
6. চালুর আগে আসল টাকা দিয়ে একটা অর্ডার করে দেখতে হবে।

## ছোট ব্যবসা হলে কোথা থেকে শুরু

দিনে কয়েকটা অর্ডার হলে ক্যাশ অন ডেলিভারি আর হাতে মেলানো দিয়েই চলে। যেদিন দেখবেন আইডি মেলাতে রোজ আধা ঘণ্টা যাচ্ছে, বা রাতের কাস্টমার অপেক্ষা করে চলে যাচ্ছেন, সেদিন গেটওয়ে বসান।

আপনার সাইট WordPress, Laravel বা সাধারণ PHP যেটাতেই হোক, পেমেন্ট বসিয়ে আসল লেনদেন দিয়ে পরীক্ষা করে দিই। দেখুন [অটো পেমেন্টের পাতা](/services/auto-payment)। দোকানটাই এখনো না থাকলে আগে পড়ুন [ই-কমার্স ওয়েবসাইট তৈরির লেখাটা](/blog/ecommerce-website-bangladesh)।

=== en
Payment gateways in Bangladesh: taking bKash and cards online

What a payment gateway does, the papers a merchant account needs, why matching transaction IDs by hand is risky, and how to add one safely.

A customer pays at one in the morning and sends a screenshot. You're asleep. In the morning you find the transaction ID belongs to someone else. A payment gateway takes this problem away.

## What it does

It checks payments between your website and the customer's bKash, Nagad or card. The customer pays, the gateway confirms it and tells your site that this order is paid. You match nothing.

## Three ways to take money

| Way | Good | Bad |
| --- | --- | --- |
| By hand (Send Money and an ID) | No paperwork | Slow, and fake IDs turn up |
| One company's gateway, such as bKash | A familiar name, a direct contract | Only that one method |
| A gateway that combines them | Cards, bKash and Nagad together | Fees and terms differ |

SSLCommerz, shurjoPay and aamarPay are examples of the third kind.

## The papers

For a bKash merchant account or a gateway you're usually asked for:

- a trade licence
- your national ID
- a TIN certificate
- a bank account in the business's name
- a working website with contact, privacy and refund pages

An application can stall if the names on the trade licence and the bank account differ. Lists change, so confirm with the company first.

## What it costs

A percentage of each payment. How much depends on your business, volume and contract. The numbers online contradict each other, so ask for yours in writing, along with:

- any setup or yearly fee
- how many days until the money is in your bank
- whether the fee comes back when you refund a customer

## Adding it safely

Show this part to your developer. Most problems start here.

1. **Never confirm an order just because the "Success" page opened.** Anyone can type that address.
2. The site must ask the gateway itself whether the money arrived.
3. It must check the amount and the order number.
4. One transaction must never confirm two orders.
5. Secret API keys never belong in the code a browser can see.
6. Place one order with real money before launch.

## Where a small business should start

With a few orders a day, cash on delivery and matching by hand will do. Add a gateway when matching takes half an hour a day or night-time customers give up waiting.

I add payments to WordPress, Laravel and PHP sites and test them with a real transaction. See [auto payment](/services/auto-payment). No shop yet? Start with the [e-commerce guide](/blog/ecommerce-website-bangladesh).
