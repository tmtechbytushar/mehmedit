# Hostinger-এ সাইট তোলা

দরকার: PHP 8.4, MySQL 8, SSL চালু, SSH।

1. **পিসিতে বিল্ড:** `npm ci` তারপর `npm run build`। `public/build` ফোল্ডার আপলোড করতে হবে। `public/hot` আর `node_modules` আপলোড করবেন না।
2. **ফাইল রাখুন `public_html`-এর বাইরে**, যেমন `~/domains/mehmedit.com/app`। তারপর `public_html`-কে `app/public`-এর symlink করুন। পুরো প্রজেক্ট কখনো `public_html`-এর ভেতরে রাখবেন না, তাহলে `.env` ফাঁস হতে পারে।
3. **প্যাকেজ:** `composer install --no-dev --optimize-autoloader`
4. **`.env`:** `.env.example` কপি করে সার্ভারেই পূরণ করুন, তারপর `php artisan key:generate`। যা যা বদলাতে হবে:

   | নাম | মান |
   |---|---|
   | `APP_ENV` / `APP_DEBUG` | `production` / `false` |
   | `APP_URL` | `https://mehmedit.com` (এই ডোমেইন ছাড়া অন্য নামে সাইট খুলবে না) |
   | `LOG_LEVEL` | `warning` |
   | `DB_*` | `DB_CONNECTION=mysql` আর Hostinger-এর ডেটাবেসের তথ্য |
   | `SESSION_SECURE_COOKIE` | `true` |
   | `MAIL_*` | Hostinger-এর SMTP। এটা ছাড়া পাসওয়ার্ড রিসেট কাজ করবে না |
   | `ADMIN_PATH` | নিজের পছন্দের একটা ঠিকানা |
   | `MEHMEDPAY_API_KEY` | MehmedPay-এর Brands পেজের কী |

5. **ডেটাবেস:** `php artisan migrate --force` তারপর প্রথমবার `php artisan db:seed --force`
6. **ছবি আর ক্যাশ:** `php artisan storage:link` তারপর `php artisan optimize`
7. **অ্যাডমিন:** `php artisan mehmedit:admin`
8. **Cron, প্রতি মিনিটে** (ইমেইল পাঠাতে লাগে): `php ~/domains/mehmedit.com/app/artisan schedule:run`
9. **পেমেন্ট পরীক্ষা:** একটা ৳১০ প্যাকেজ বানিয়ে নিজে কিনে দেখুন অর্ডার "পেমেন্ট হয়েছে" হয় কি না। তারপর প্যাকেজটা বন্ধ করুন।

পরে আপডেট দিলে: ফাইল আপলোড, `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan optimize`।

## লাইভ হওয়ার পর, গুগলে আনার জন্য

1. Hostinger প্যানেলে **Force HTTPS** চালু করুন। `www.mehmedit.com` নিজে থেকেই `mehmedit.com`-এ চলে যাবে (`public/.htaccess`)। দুটো ঠিকানাই খুলে দেখে নিন।
2. [Google Search Console](https://search.google.com/search-console)-এ **Domain** হিসেবে `mehmedit.com` যোগ করুন। যে TXT রেকর্ড দেবে সেটা Hostinger-এর DNS-এ বসান।
3. Search Console-এর **Sitemaps**-এ `https://mehmedit.com/sitemap.xml` জমা দিন।
4. হোম আর সার্ভিস পেজগুলো **URL Inspection**-এ দিয়ে "Request indexing" চাপুন।
