<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Setting;
use App\Models\Tool;
use Illuminate\Database\Seeder;

/** Starting content only. Safe to run again: it never overwrites what the admin panel changed. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->services() as $sort => $service) {
            Service::query()->firstOrCreate(['slug' => $service['slug']], [...$service, 'sort' => $sort, 'is_active' => true]);
        }

        $this->call(ServiceContentSeeder::class);

        foreach ($this->tools() as $sort => [$subdomain, $category, $name, $tagline]) {
            Tool::query()->firstOrCreate(['url' => "https://$subdomain.mehmedit.com"], [
                'category' => $category, 'name' => $name, 'tagline' => $tagline, 'sort' => $sort,
                // Not shown yet; can be switched on in the admin panel
                'is_active' => $subdomain !== 'theme',
            ]);
        }

        $settings = [
            'store_url' => 'https://store.mehmedit.com',
            'collaborations' => array_map(fn (string $name): array => ['name' => $name, 'url' => null], ['Hostinger', 'Namecheap', 'Adsterra', 'Monetag', 'Alibaba']),
            'channels' => [
                ['type' => 'youtube', 'name' => 'TM Tech by Tushar', 'url' => null],
                ['type' => 'facebook', 'name' => 'তুষার আহমেদ বাংলা', 'url' => null],
                ['type' => 'facebook', 'name' => 'তুষার আহমেদ', 'url' => null],
            ],
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    /** @return list<array{string, string, array<string, string>, array<string, string>}> */
    private function tools(): array
    {
        return [
            ['autoreply', 'automation', ['bn' => 'ReplyPilot', 'en' => 'ReplyPilot'], ['bn' => 'ফেসবুকের কমেন্টে উত্তর দেয়, তারপর ইনবক্সে দাম আর অর্ডারের বাটন পাঠায়।', 'en' => 'Answers Facebook comments, then sends the price and an order button to the inbox.']],
            ['autopost', 'automation', ['bn' => 'MehmedIT Social Connector', 'en' => 'MehmedIT Social Connector'], ['bn' => 'একবার আপলোড করলে Facebook, Instagram, X, YouTube আর Blogger-এ চলে যায়।', 'en' => 'Upload once and it goes to Facebook, Instagram, X, YouTube and Blogger.']],
            ['ai-post', 'automation', ['bn' => 'Auto Poster', 'en' => 'Auto Poster'], ['bn' => 'এআই দিয়ে পোস্ট লিখে সরাসরি Blogger-এ প্রকাশ করে।', 'en' => 'Writes posts with AI and publishes them straight to Blogger.']],
            ['sms', 'automation', ['bn' => 'SMS Link', 'en' => 'SMS Link'], ['bn' => 'এক জায়গা থেকে সব কাস্টমারকে এসএমএস পাঠান।', 'en' => 'Send SMS to all your customers from one place.']],
            ['cartoon', 'content', ['bn' => 'ToonGram', 'en' => 'ToonGram'], ['bn' => 'গ্রাম, শহর বা ভূতের গল্প দিয়ে বাংলায় কার্টুন ভিডিও বানান।', 'en' => 'Make Bangla cartoon videos from village, city or ghost stories.']],
            ['photocard', 'content', ['bn' => 'News Card', 'en' => 'News Card'], ['bn' => 'নিউজের লিংক দিলেই আপনার লোগোসহ ফটোকার্ড তৈরি।', 'en' => 'Paste a news link and get a photocard with your own logo.']],
            ['social-download', 'content', ['bn' => 'Social Download', 'en' => 'Social Download'], ['bn' => 'ফেসবুক ভিডিও বা রিলের লিংক দিয়ে HD-তে নামান।', 'en' => 'Download a Facebook video or Reel in HD from its link.']],
            ['news', 'content', ['bn' => 'নিউজ পোর্টাল', 'en' => 'News Portal'], ['bn' => 'দেশ, শিক্ষা আর প্রযুক্তির খবর পড়ুন।', 'en' => 'Read news on Bangladesh, education and technology.']],
            ['cgf', 'content', ['bn' => 'Flags Battle', 'en' => 'Flags Battle'], ['bn' => 'কোন দেশের পতাকা শেষ পর্যন্ত টিকে থাকে, সেই খেলা।', 'en' => 'A knockout game: which country’s flag stays in last?']],
            ['ai', 'ai', ['bn' => 'Mehmed AI', 'en' => 'Mehmed AI'], ['bn' => 'লেখা, কোড, ছবি আর ভয়েসের কাজে এআইয়ের সাথে কথা বলুন।', 'en' => 'Talk to AI for writing, code, images and voice.']],
            ['freeapi', 'ai', ['bn' => 'LLM Gateway', 'en' => 'LLM Gateway'], ['bn' => 'একটা API দিয়েই অনেক কোম্পানির এআই মডেল চালান।', 'en' => 'Run AI models from many companies through one API.']],
            ['sitemap', 'ai', ['bn' => 'Blogger XML Sitemap', 'en' => 'Blogger XML Sitemap'], ['bn' => 'Blogger ব্লগের সাইটম্যাপ আর robots.txt বানিয়ে দেয়।', 'en' => 'Creates the sitemap and robots.txt for a Blogger blog.']],
            ['theme', 'ai', ['bn' => 'StepSkill Themes', 'en' => 'StepSkill Themes'], ['bn' => 'Blogger আর WordPress থিম, লাইসেন্স কোড দিয়ে ডাউনলোড।', 'en' => 'Blogger and WordPress themes, downloaded with a licence code.']],
            ['store', 'market', ['bn' => 'Mehmed IT Store', 'en' => 'Mehmed IT Store'], ['bn' => 'ChatGPT, Claude আর অন্য সাবস্ক্রিপশন টাকায় কিনুন।', 'en' => 'Buy ChatGPT, Claude and other subscriptions in taka.']],
            ['shop', 'market', ['bn' => 'Mehmed Mart', 'en' => 'Mehmed Mart'], ['bn' => 'গেম টপআপ, গিফট কার্ড আর ভার্চুয়াল কার্ড।', 'en' => 'Game top-ups, gift cards and virtual cards.']],
            ['buysell', 'market', ['bn' => 'Mehmed Mart Marketplace', 'en' => 'Mehmed Mart Marketplace'], ['bn' => 'কেনাবেচার মার্কেটপ্লেস, পণ্য বুঝে পাওয়া পর্যন্ত টাকা জমা থাকে।', 'en' => 'A marketplace that holds the payment until you’ve received your order.']],
            ['freelancer', 'market', ['bn' => 'LX Marketplace', 'en' => 'LX Marketplace'], ['bn' => 'ছোট ছোট অনলাইন কাজ আর তার পেমেন্ট।', 'en' => 'Small online tasks and payment for them.']],
            ['sub2sub', 'market', ['bn' => 'Sub2Sub', 'en' => 'Sub2Sub'], ['bn' => 'অন্যের কনটেন্ট দেখে টোকেন জমান, টোকেন দিয়ে নিজেরটা দেখান।', 'en' => 'Watch other people’s content for tokens, then spend them to show yours.']],
        ];
    }

    /** @return list<array<string, mixed>> */
    private function services(): array
    {
        $p = fn (string ...$paragraphs): string => '<p>'.implode('</p><p>', $paragraphs).'</p>';

        return [
            [
                'slug' => 'website',
                'name' => ['bn' => 'ওয়েবসাইট তৈরি', 'en' => 'Website Development'],
                'tagline' => ['bn' => 'বিজনেস, ডিজিটাল শপ, কোর্স বা স্কুল, যে ধরনের ওয়েবসাইট লাগে সেটাই বানিয়ে দিই।', 'en' => 'Business, digital shop, courses or a school: I build whichever kind of website you need.'],
                'body' => [
                    'bn' => $p('সব সাইট এক জিনিস দিয়ে বানানো ঠিক না। নিজে লেখা বা পণ্য বদলাতে চাইলে WordPress সবচেয়ে সহজ। আলাদা নিয়মে চলা সিস্টেম, যেমন বুকিং বা হিসাবের সফটওয়্যার, PHP আর Laravel-এ ভালো হয়। সাথে সাথে আপডেট হওয়া লাইভ চ্যাট বা ড্যাশবোর্ডের জন্য Node.js।', 'আপনি বলবেন সাইটটা দিয়ে কী করতে চান। কোনটা দিয়ে বানালে খরচ কম আর চালানো সহজ হবে, সেটা আমি জানাবো।'),
                    'en' => $p('One tool doesn’t suit every site. If you want to change text or products yourself, WordPress is the easiest. Systems with their own rules, like bookings or accounts, work better in PHP and Laravel. Live chat or dashboards that update instantly need Node.js.', 'Tell me what the site has to do. I’ll tell you which option costs less and is easier to run.'),
                ],
                'deliverables' => [
                    'bn' => ['WordPress, PHP, Laravel বা Node.js-এ তৈরি', 'মোবাইল ও কম্পিউটার দুটোতেই ঠিকঠাক ডিজাইন', 'দোকান, ব্লগ, নিউজ, বুকিং বা নিজের মতো সিস্টেম', 'ডোমেইন আর হোস্টিংয়ে বসিয়ে চালু করা', 'নিজে চালানোর নিয়ম দেখিয়ে দেওয়া'],
                    'en' => ['Built in WordPress, PHP, Laravel or Node.js', 'A design that works on phones and computers', 'Shops, blogs, news sites, bookings or custom systems', 'Set up on your domain and hosting', 'A walkthrough so you can run it yourself'],
                ],
            ],
            [
                'slug' => 'auto-payment',
                'name' => ['bn' => 'অটো পেমেন্ট', 'en' => 'Auto Payment'],
                'tagline' => ['bn' => 'কাস্টমার টাকা দিলেই যাচাই হয়, অর্ডার নিজে থেকে কনফার্ম হয়।', 'en' => 'A payment is checked the moment it’s made, and the order confirms itself.'],
                'body' => [
                    'bn' => $p('হাতে হাতে ট্রানজেকশন আইডি মেলাতে সময় যায়, ভুলও হয়। আপনার ওয়েবসাইটে অটো পেমেন্ট বসিয়ে দিলে কাস্টমার টাকা দেওয়ার সাথে সাথে সেটা যাচাই হয়ে অর্ডার কনফার্ম হয়ে যায়, রাত হলেও।', 'WordPress, Laravel বা PHP, যেটাতেই সাইট বানানো থাকুক, দেখে নিয়ে বসিয়ে দিই। চালুর আগে আসল পেমেন্ট দিয়ে পরীক্ষা করে দেখাই।'),
                    'en' => $p('Matching transaction IDs by hand takes time and leads to mistakes. With auto payment on your website, a payment is checked as soon as the customer makes it and the order confirms itself, even at night.', 'I’ll look at your site and add it whether it runs on WordPress, Laravel or PHP. Before it goes live, I test it with a real payment in front of you.'),
                ],
                'deliverables' => [
                    'bn' => ['আপনার ওয়েবসাইটে পেমেন্ট বসানো', 'টাকা এলে নিজে থেকেই যাচাই', 'অর্ডার নিজে থেকে কনফার্ম হওয়া', 'চালুর আগে আসল পেমেন্ট দিয়ে পরীক্ষা'],
                    'en' => ['Payments added to your website', 'Each payment checked automatically', 'Orders that confirm themselves', 'A test with a real payment before launch'],
                ],
            ],
            [
                'slug' => 'auto-reply',
                'name' => ['bn' => 'এআই অটো রিপ্লাই ও বিজনেস অ্যাসিস্ট্যান্ট', 'en' => 'AI Auto Reply & Business Assistant'],
                'tagline' => ['bn' => 'কাস্টমারের প্রশ্নের উত্তর দেয়, অর্ডারের তথ্য নেয়, দরকার হলে আপনাকে ডাকে।', 'en' => 'Answers customers, takes order details and calls you in when it needs to.'],
                'body' => [
                    'bn' => $p('দাম কত, স্টকে আছে কি না, ডেলিভারি কবে: ইনবক্সের বেশিরভাগ প্রশ্ন ঘুরেফিরে একই। এআই অ্যাসিস্ট্যান্ট আপনার ব্যবসার তথ্য দেখে এগুলোর উত্তর সাথে সাথে দেয়, আপনি অনলাইনে না থাকলেও। যেটা মানুষের দেখা দরকার, সেটা আপনার জন্য রেখে দেয়।', 'আপনার পণ্য, দাম আর নিয়মকানুন নিয়ে আমি অ্যাসিস্ট্যান্টটা সাজিয়ে দিই। পরে তথ্য বদলালে নিজেই বদলে নিতে পারবেন।'),
                    'en' => $p('How much, is it in stock, when will it arrive: most inbox questions are the same few on repeat. The AI assistant answers them straight away from your business details, even when you’re offline, and leaves the ones that need a person for you.', 'I set the assistant up with your products, prices and rules. When something changes, you can update it yourself.'),
                ],
                'deliverables' => [
                    'bn' => ['আপনার ব্যবসার তথ্য দিয়ে অ্যাসিস্ট্যান্ট সাজানো', 'মেসেজ ও কমেন্টে স্বয়ংক্রিয় উত্তর', 'অর্ডারের নাম, ঠিকানা ও ফোন নেওয়ার ধাপ', 'দরকারে মানুষের কাছে পাঠানোর ব্যবস্থা', 'নিজে চালানোর নিয়ম দেখিয়ে দেওয়া'],
                    'en' => ['An assistant set up with your business details', 'Automatic replies to messages and comments', 'Steps that collect name, address and phone for an order', 'Handover to a person when it’s needed', 'A walkthrough so you can run it yourself'],
                ],
            ],
            [
                'slug' => 'auto-post',
                'name' => ['bn' => 'অটো পোস্ট', 'en' => 'Auto Post'],
                'tagline' => ['bn' => 'এআই লেখে, Blogger আর WordPress-এ নিজে থেকে পোস্ট হয়।', 'en' => 'AI writes it, and it posts itself to Blogger and WordPress.'],
                'body' => [
                    'bn' => $p('ব্লগ চালু রাখার সবচেয়ে কঠিন অংশ হলো নিয়মিত লেখা। অটো পোস্ট আপনার দেওয়া বিষয় ধরে লেখা তৈরি করে, শিরোনাম বসায় আর সময়মতো পোস্ট করে দেয়।', 'চাইলে প্রতিটা লেখা খসড়া হিসেবে জমা থাকবে, আপনি পড়ে প্রকাশ করবেন। আমি এভাবেই শুরু করতে বলি।'),
                    'en' => $p('The hardest part of running a blog is writing regularly. Auto Post takes your topics, writes the articles, adds titles and publishes on schedule.', 'If you prefer, every article can wait as a draft until you’ve read it. That’s how I suggest starting.'),
                ],
                'deliverables' => [
                    'bn' => ['Blogger বা WordPress সাইটের সাথে সংযোগ', 'বিষয় ও লেখার ধরন ঠিক করে দেওয়া', 'পোস্টের সময়সূচি', 'খসড়া রেখে পরে প্রকাশের সুবিধা', 'নিজে চালানোর নিয়ম দেখিয়ে দেওয়া'],
                    'en' => ['Connection to your Blogger or WordPress site', 'Topics and writing style set up', 'A posting schedule', 'The option to hold posts as drafts', 'A walkthrough so you can run it yourself'],
                ],
            ],
            [
                'slug' => 'bulk-sms',
                'name' => ['bn' => 'বাল্ক এসএমএস', 'en' => 'Bulk SMS'],
                'tagline' => ['bn' => 'একবার লিখুন, আপনার নিজের ফোন নম্বর থেকেই সব কাস্টমারের কাছে যাক।', 'en' => 'Write it once and send it to every customer from your own phone number.'],
                'body' => [
                    'bn' => $p('ফেসবুকের পোস্ট সবাই দেখে না, কিন্তু এসএমএস সোজা ফোনে যায়। নতুন অফার, ছুটির খবর বা ডেলিভারির আপডেট জানাতে এটা কাজে লাগে, ইন্টারনেট না থাকলেও পৌঁছায়।', 'এসএমএস পাঠান শুধু তাঁদের, যাঁরা আপনার কাস্টমার বা নিজে নম্বর দিয়েছেন। অচেনা নম্বরে পাঠালে মানুষ বিরক্ত হয়, ব্যবসার নামও খারাপ হয়।'),
                    'en' => $p('Not everyone sees a Facebook post, but an SMS goes straight to the phone. It suits new offers, holiday notices and delivery updates, and it arrives without internet.', 'Send only to people who are your customers or gave you their number. Messaging strangers annoys them and hurts your name.'),
                ],
                'deliverables' => [
                    'bn' => ['আপনার নিজের নম্বর থেকে পাঠানোর ব্যবস্থা', 'কাস্টমারের নম্বরের তালিকা গোছানো', 'ছোট আর পরিষ্কার মেসেজ লেখা', 'একসাথে সবার কাছে পাঠানো', 'কতগুলো পাঠানো হলো তার হিসাব'],
                    'en' => ['Sending set up from your own number', 'Your customer number list tidied up', 'A short, clear message written', 'Sent to everyone at once', 'A count of how many were sent'],
                ],
            ],
            [
                'slug' => 'facebook-ads',
                'name' => ['bn' => 'ফেসবুক বিজ্ঞাপন', 'en' => 'Facebook Ads'],
                'tagline' => ['bn' => 'যাঁদের কেনার সম্ভাবনা আছে, টাকা খরচ হয় তাঁদের পেছনেই।', 'en' => 'Your budget goes to people who might actually buy.'],
                'body' => [
                    'bn' => $p('বুস্ট বাটন চাপলে বিজ্ঞাপন চলে, কিন্তু কার কাছে যায় সেটা বোঝা যায় না। আমি আগে ঠিক করি কাকে দেখাবো আর কী বলবো, তারপর অল্প বাজেটে পরীক্ষা করে ভালোটাতে টাকা বাড়াই।', 'বিজ্ঞাপন চলে আপনার নিজের অ্যাকাউন্ট থেকে। বিজ্ঞাপনের বাজেট আমার ফি থেকে আলাদা।'),
                    'en' => $p('The boost button runs an ad, but you can’t tell who it reached. I decide who should see it and what it should say, test on a small budget, then spend more on what works.', 'Ads run from your own account. The ad budget is separate from my fee.'),
                ],
                'deliverables' => [
                    'bn' => ['বিজ্ঞাপন অ্যাকাউন্ট ও পিক্সেল সাজানো', 'কাকে দেখাবেন তা ঠিক করা', 'বিজ্ঞাপনের লেখা', 'কয়েকটা বিজ্ঞাপন পাশাপাশি পরীক্ষা', 'খরচ আর ফলের নিয়মিত হিসাব'],
                    'en' => ['Ad account and pixel set up', 'Audience worked out', 'Ad copy', 'Several ads tested side by side', 'Regular reports on spend and results'],
                ],
            ],
            [
                'slug' => 'youtube-ads',
                'name' => ['bn' => 'গুগল ও ইউটিউব বিজ্ঞাপন', 'en' => 'Google & YouTube Ads'],
                'tagline' => ['bn' => 'গুগলে যিনি খুঁজছেন আর ইউটিউবে যিনি দেখছেন, দুজনের সামনেই আপনার বিজ্ঞাপন।', 'en' => 'Your ad in front of people searching on Google and watching on YouTube.'],
                'body' => [
                    'bn' => $p('গুগলে মানুষ খোঁজে কিছু একটা দরকার বলেই। ঠিক সেই খোঁজে আপনার বিজ্ঞাপন সামনে এলে কথা শুরু করা সহজ হয়।', 'ইউটিউবে মানুষ আসে অন্য ভিডিও দেখতে। বিজ্ঞাপনের হাতে তাই সময় খুব কম। নিজে ভিডিও বানাই বলে জানি দর্শক কোথায় চলে যায়।', 'কোন খোঁজে, কোন ভিডিওর আগে বিজ্ঞাপন আসবে, সেটা ঠিক করে Google Ads থেকে চালাই। বিজ্ঞাপনের বাজেট আমার ফি থেকে আলাদা।'),
                    'en' => $p('People search Google because they need something. An ad that appears for that exact search makes starting a conversation easy.', 'People come to YouTube for another video, so an ad has very little time. I make videos myself and know where viewers leave.', 'I choose which searches and videos your ad appears with and run it from Google Ads. The ad budget is separate from my fee.'),
                ],
                'deliverables' => [
                    'bn' => ['Google Ads অ্যাকাউন্ট সাজানো', 'সার্চ ও ভিডিও বিজ্ঞাপনের কথা লেখা', 'কিওয়ার্ড, দর্শক ও চ্যানেল বাছাই', 'চ্যানেল বা ওয়েবসাইট প্রচার', 'খরচ আর ফলের নিয়মিত হিসাব'],
                    'en' => ['Google Ads account set up', 'Words written for search and video ads', 'Keywords, viewers and channels selected', 'Promotion for a channel or a website', 'Regular reports on spend and results'],
                ],
            ],
            [
                'slug' => 'seo',
                'name' => ['bn' => 'এসইও', 'en' => 'SEO'],
                'tagline' => ['bn' => 'মানুষ যা লিখে খোঁজে, আপনার পেজও সেই ভাষায় কথা বলে।', 'en' => 'Your pages use the words people actually search for.'],
                'body' => [
                    'bn' => $p('এসইও মানে গুগলকে ফাঁকি দেওয়া না। কাস্টমার কী লিখে খোঁজে সেটা বের করা, তারপর পেজটাকে সেই প্রশ্নের সবচেয়ে পরিষ্কার উত্তর বানানো।', 'শুরুতে আপনার সাইটটা দেখে জানাই কোথায় সমস্যা আর কোনটা আগে ঠিক করা দরকার। ফল আসতে সাধারণত কয়েক মাস লাগে, আর র‍্যাংকের নিশ্চয়তা কেউ দিতে পারে না।'),
                    'en' => $p('SEO isn’t about tricking Google. It’s finding what customers type, then making your page the clearest answer to it.', 'I start by checking your site and telling you what’s wrong and what to fix first. Results usually take a few months, and nobody can guarantee a ranking.'),
                ],
                'deliverables' => [
                    'bn' => ['সাইটের সমস্যা খুঁজে লিখিত তালিকা', 'কিওয়ার্ড খোঁজা', 'শিরোনাম, বর্ণনা ও লেখা ঠিক করা', 'গতি আর মোবাইলের সমস্যা দেখা', 'Search Console-এ অগ্রগতি দেখানো'],
                    'en' => ['A written list of what’s wrong with the site', 'Keyword research', 'Titles, descriptions and page copy fixed', 'Speed and mobile problems checked', 'Progress shown in Search Console'],
                ],
            ],
            [
                'slug' => 'domain-hosting',
                'name' => ['bn' => 'ডোমেইন ও হোস্টিং ম্যানেজমেন্ট', 'en' => 'Domain & Hosting Management'],
                'tagline' => ['bn' => 'ডোমেইন, হোস্টিং আর SSL আমি দেখি, আপনি ব্যবসা দেখুন।', 'en' => 'I look after the domain, hosting and SSL while you look after the business.'],
                'body' => [
                    'bn' => $p('ডোমেইনের মেয়াদ শেষ হয়ে গেলে বা SSL বন্ধ হলে সাইট হঠাৎ খোলে না, আর সেটা সাধারণত আগে জানে কাস্টমার। আমি এই জিনিসগুলো সময়মতো দেখে রাখি।', 'নতুন ডোমেইন কেনা, ভালো হোস্টিং বাছাই করা বা পুরোনো হোস্টিং থেকে সাইট সরানো, সবই করে দিই। ডোমেইন আর হোস্টিং আপনার নিজের নামেই থাকে।'),
                    'en' => $p('When a domain expires or SSL lapses, the site suddenly stops opening, and customers are usually the first to notice. I keep an eye on these things in time.', 'Buying a new domain, choosing good hosting or moving a site off an old host: I do all of it. The domain and hosting stay in your own name.'),
                ],
                'deliverables' => [
                    'bn' => ['ডোমেইন কেনা, রিনিউ আর DNS ঠিক করা', 'হোস্টিং বাছাই ও সেটআপ', 'SSL চালু রাখা', 'এক হোস্টিং থেকে আরেকটায় সাইট সরানো', 'নিয়মিত ব্যাকআপ রাখা'],
                    'en' => ['Domain purchase, renewal and DNS', 'Hosting chosen and set up', 'SSL kept working', 'Sites moved from one host to another', 'Regular backups'],
                ],
            ],
            [
                'slug' => 'support',
                'name' => ['bn' => 'টুল ও অটোমেশন সাপোর্ট', 'en' => 'Tool & Automation Support'],
                'tagline' => ['bn' => 'আমার টুল বা আপনার অটোমেশন কোথাও আটকে গেলে দেখে ঠিক করে দিই।', 'en' => 'When one of my tools or your automation gets stuck, I find out why and fix it.'],
                'body' => [
                    'bn' => $p('টুল কেনার পর সবচেয়ে বড় ঝামেলা হয় চালাতে গিয়ে। আমার কাছ থেকে যে টুল নিয়েছেন, সেটা বসানো, চালু করা আর সমস্যা হলে ঠিক করার কাজে পাশে থাকি।', 'আপনার নিজের অটোমেশন থাকলেও দেখাতে পারেন। কোথায় আটকাচ্ছে সেটা খুঁজে বের করে জানাই ঠিক করা যাবে কি না।'),
                    'en' => $p('The hard part of buying a tool is running it. If you got a tool from me, I help you install it, start it and fix it when something goes wrong.', 'You can show me an automation of your own too. I’ll find where it gets stuck and tell you whether it can be fixed.'),
                ],
                'deliverables' => [
                    'bn' => ['টুল বসানো ও চালু করা', 'সমস্যা খুঁজে ঠিক করা', 'হাতে করা কাজ অটোমেশনে আনা', 'ব্যবহারের নিয়ম দেখিয়ে দেওয়া'],
                    'en' => ['Tools installed and started', 'Problems found and fixed', 'Manual work turned into automation', 'A walkthrough of how to use it'],
                ],
            ],
        ];
    }
}
