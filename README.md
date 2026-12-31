# mehmedit

![mehmedit.com-এর হোম পেজ](docs/home.jpg)

[mehmedit.com](https://mehmedit.com)-এর পুরো ওয়েবসাইট: বাংলা ও ইংরেজি, 3D অ্যানিমেশনের হোম পেজ, সার্ভিস, প্যাকেজ ও অর্ডার, ব্লগ, আর অ্যাডমিন প্যানেল। Laravel 13 ও Filament 5 দিয়ে তৈরি। [English below](#english)

## সহজ ইনস্টল (হোস্টিংয়ে)

লাগবে: PHP 8.4, MySQL 8, আর SSL চালু একটা ডোমেইন।

1. [Releases](../../releases/latest) থেকে **mehmedit-install.zip** নামান। "Source code" ফাইলটা না, ওটায় সব প্যাকেজ নেই।
2. ZIP-টা হোস্টিংয়ের `public_html` ফোল্ডারে আপলোড করে Extract করুন। ফোল্ডারটা আগে খালি থাকতে হবে।
3. হোস্টিং প্যানেলে একটা খালি MySQL ডেটাবেস বানান।
4. ব্রাউজারে `https://আপনার-ডোমেইন/install.php` খুলে ফর্মটা পূরণ করুন।

আপলোডের পর দেরি না করে ইনস্টল শেষ করুন, কারণ তার আগে যে কেউ ফর্মটা খুলতে পারে। শেষ হলে `install.php` নিজেই মুছে যায়। অ্যাডমিন প্যানেলে প্রথমবার ঢুকলে ফোনের Authenticator অ্যাপ দিয়ে দুই ধাপের লগইন চালু করতে হয়।

**আরও নিরাপদ উপায়:** ডোমেইনের Document Root প্রজেক্টের `public` ফোল্ডারে দিন। পরে ইমেইল, Cron ও পেমেন্ট বসাতে [DEPLOY.md](DEPLOY.md) দেখুন।

## নিজের কম্পিউটারে

PHP 8.4, Composer আর Node 22 বা নতুন লাগবে:

```bash
git clone https://github.com/tmtechbytushar/mehmedit.git
cd mehmedit
composer setup
php artisan db:seed
php artisan mehmedit:admin
php artisan serve
```

টেস্ট: `php artisan test`

## English

The complete website of [mehmedit.com](https://mehmedit.com): Bangla and English, a 3D animated home page, services, packages and orders, a blog and an admin panel. Built with Laravel 13 and Filament 5.

**Easy install on hosting** (PHP 8.4, MySQL 8 and a domain with SSL):

1. Download **mehmedit-install.zip** from [Releases](../../releases/latest), not the "Source code" file, which lacks the packages.
2. Upload it to an empty `public_html` and extract it there.
3. Create an empty MySQL database in your hosting panel.
4. Open `https://your-domain/install.php?lang=en` and fill in the form. Do this right after uploading: until then anyone can open the form. The installer deletes itself afterwards.

It is safer to set the document root of the domain to the `public` folder. For local development, use the commands above.

## ব্যবহারের অনুমতি / Licence

© Tushar Ahmed. কোডটা সবার দেখার জন্য খোলা, কিন্তু এখনো কোনো ওপেন সোর্স লাইসেন্স দেওয়া হয়নি। লোগো, লেখা, ছবি ও অ্যানিমেশন অনুমতি ছাড়া অন্য সাইটে ব্যবহার করবেন না।

The source is public, but no open-source licence has been granted. Please ask before using the name, logo, texts, pictures or animations on another site. The Anek font is under the [SIL Open Font License](resources/fonts/OFL.txt).
