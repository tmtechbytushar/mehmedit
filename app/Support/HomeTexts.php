<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Arr;
use Throwable;

/**
 * The words of the home page that can be changed in the admin panel.
 * The language files keep the original words; only what differs from them is stored, in the setting `home_texts`.
 */
final class HomeTexts
{
    public const string SETTING = 'home_texts';

    public const string FAQ = 'home_faq';

    /** Keys of lang/{bn,en}/site.php by tab and section. A key that holds a list stands for every text in it. */
    public const array FIELDS = [
        'মূল লেখা' => [
            'গুগলে যা দেখায়' => ['title', 'description'],
            'সবার উপরের অংশ' => ['hero.lead', 'hero.cta', 'hero.whatsapp'],
            'সার্ভিসের অংশ' => ['demo.heading', 'services.intro', 'services.heading', 'tools.more'],
            'আপনার কথা ও কাজের নিয়ম' => ['statement', 'statement_link', 'about.principles'],
            'কাজ, ব্লগ, কোম্পানি ও চ্যানেল' => ['work.heading', 'work.all', 'blog.heading', 'blog.all', 'collab.heading', 'collab.note', 'channels.heading'],
            'শেষের অংশ' => ['closing.heading', 'closing.text'],
        ],
        'অ্যানিমেশন' => [
            'বিশ্বস্ত আইটি সার্ভিস' => ['hero.lines.trust', 'stage.steps.trust', 'stage.trust'],
            'ওয়েবসাইট ও অ্যাপ' => ['hero.lines.website', 'stage.steps.website', 'stage.sites', 'stage.shop', 'stage.prices'],
            'এসইও' => ['hero.lines.seo', 'stage.steps.seo', 'stage.query', 'stage.result', 'stage.others', 'stage.fixes'],
            'বাল্ক SMS' => ['hero.lines.bulk-sms', 'stage.steps.bulk-sms', 'stage.compose', 'stage.contacts', 'stage.own', 'stage.sms', 'stage.otp', 'stage.send', 'stage.delivered'],
            'অটো পেমেন্ট' => ['hero.lines.auto-payment', 'stage.steps.auto-payment', 'stage.order', 'stage.tee', 'stage.total', 'stage.pay', 'stage.wallets', 'stage.checking', 'stage.checks', 'stage.matched', 'stage.due', 'stage.paid', 'stage.confirmed'],
            'ইনবক্সে অটো রিপ্লাই' => ['hero.lines.auto-reply', 'stage.steps.auto-reply', 'stage.night', 'stage.closed', 'stage.page', 'stage.assistant', 'stage.ask', 'stage.reply', 'stage.want', 'stage.fields'],
            'কমেন্টে অটো রিপ্লাই' => ['hero.lines.comment-reply', 'stage.steps.comment-reply', 'stage.comments', 'stage.answered'],
            'ফেসবুক ও গুগল অ্যাডস' => ['hero.lines.ads', 'stage.steps.ads', 'stage.sponsored', 'stage.buy', 'stage.versions'],
            'ডিজিটাল সাবস্ক্রিপশন' => ['hero.lines.subscriptions', 'stage.steps.subscriptions', 'stage.subs'],
            'কোর্স ও স্টুডেন্ট' => ['hero.lines.courses', 'stage.steps.courses', 'stage.course'],
            'যাদের সাথে কাজ করেছি' => ['stage.partners', 'stage.steps.partners'],
        ],
        'সার্ভিস কার্ড' => [
            'ওয়েবসাইট' => ['demo.website'],
            'অটো পেমেন্ট' => ['demo.payment'],
            'অটো রিপ্লাই' => ['demo.chat'],
            'অটো পোস্ট' => ['demo.post'],
            'বাল্ক SMS' => ['demo.sms'],
            'ফেসবুক বিজ্ঞাপন' => ['demo.facebook'],
            'ইউটিউব বিজ্ঞাপন' => ['demo.youtube'],
            'এসইও' => ['demo.sample', 'demo.seo'],
            'ডোমেইন ও হোস্টিং' => ['demo.domain'],
            'সাপোর্ট' => ['demo.support'],
        ],
        'মেনু ও ফুটার' => [
            'মেনু' => ['nav.services', 'nav.work', 'nav.blog', 'nav.about', 'nav.contact', 'nav.login', 'nav.account', 'nav.shop'],
            'ফুটার' => ['footer', 'nav.privacy', 'nav.terms'],
        ],
    ];

    /** @return list<string> the keys of all single texts that the given keys stand for */
    public static function leaves(array $keys): array
    {
        $texts = self::original('bn');
        $leaves = [];

        foreach ($keys as $key) {
            foreach (Arr::dot([$key => Arr::get($texts, $key)]) as $leaf => $text) {
                // An empty text has no place in the design; "in" and "out" are the sides of a chat
                if (is_string($text) && ! in_array($text, ['', 'in', 'out'], true)) {
                    $leaves[] = (string) $leaf;
                }
            }
        }

        return $leaves;
    }

    /** @return list<string> */
    public static function keys(): array
    {
        return self::leaves(Arr::flatten(self::FIELDS));
    }

    /** @return array<string, mixed> the language file as it is in the project */
    public static function original(string $locale): array
    {
        static $texts = [];

        return $texts[$locale] ??= require lang_path("$locale/site.php");
    }

    /**
     * The words of the language file with the changes from the panel.
     *
     * @param  array<string, mixed>  $lines
     * @return array<string, mixed>
     */
    public static function apply(array $lines, string $locale): array
    {
        try {
            $changes = setting(self::SETTING, [])[$locale] ?? [];
        } catch (Throwable) {
            // Without a database (installing, an error page) the site speaks with its original words
            return $lines;
        }

        foreach ($changes as $key => $text) {
            // A list may have become shorter since the text was saved
            if (Arr::has($lines, $key)) {
                Arr::set($lines, $key, $text);
            }
        }

        return $lines;
    }

    /** @return array<string, mixed> what the panel shows: per language the texts, and the questions with both languages */
    public static function state(): array
    {
        $state = [];
        $faq = [];

        foreach (config('app.locales') as $locale) {
            $lines = self::apply(self::original($locale), $locale);

            foreach (self::keys() as $key) {
                Arr::set($state, "$locale.$key", Arr::get($lines, $key));
            }

            foreach ($lines[self::FAQ] as $i => $item) {
                $faq[$i]['q'][$locale] = $item['q'];
                $faq[$i]['a'][$locale] = $item['a'];
            }
        }

        return [...$state, 'faq' => $faq];
    }

    /** @param  array<string, mixed>  $state */
    public static function save(array $state): void
    {
        $changes = [];
        $clean = fn (mixed $text): string => trim((string) preg_replace('/\s+/u', ' ', is_string($text) ? $text : ''));

        foreach (config('app.locales') as $locale) {
            $original = self::original($locale);
            $changes[$locale] = [];

            foreach (self::keys() as $key) {
                $text = $clean(Arr::get($state, "$locale.$key"));

                if ($text !== '' && $text !== Arr::get($original, $key)) {
                    $changes[$locale][$key] = $text;
                }
            }

            $faq = array_map(
                fn (array $item): array => ['q' => $clean($item['q'][$locale] ?? ''), 'a' => $clean($item['a'][$locale] ?? '')],
                array_values($state['faq'] ?? []),
            );

            if ($faq !== [] && $faq !== $original[self::FAQ]) {
                $changes[$locale][self::FAQ] = $faq;
            }
        }

        Setting::put(self::SETTING, $changes);
        app('translator')->setLoaded([]);
    }
}
