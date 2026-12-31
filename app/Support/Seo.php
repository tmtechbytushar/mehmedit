<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Str;

/** What search engines read: descriptions and schema.org data. Only facts that are also on the page. */
final class Seo
{
    private const int DESCRIPTION = 158;

    private const int TITLE = 60;

    /** The name of the site is left out when the title would be cut off in the results because of it. */
    public static function title(string $text): string
    {
        $full = $text.' | mehmedit';

        return grapheme_strlen($full) > self::TITLE ? $text : $full;
    }

    /** Whole words only: cutting inside a Bangla letter breaks it. */
    public static function description(string $text): string
    {
        return Str::limit(Str::squish(strip_tags($text)), self::DESCRIPTION, '…', preserveWords: true);
    }

    /** The tagline, followed by as many of the deliverables as fit. */
    public static function service(Service $service): string
    {
        $text = (string) $service->t('tagline');
        $end = app()->getLocale() === 'bn' ? '।' : '.';
        $list = '';

        foreach (array_filter((array) $service->t('deliverables')) as $item) {
            $longer = $list === '' ? ' '.__('site.services.you_get').': '.$item : $list.', '.$item;
            if (mb_strlen($text.$longer.$end) > self::DESCRIPTION) {
                break;
            }
            $list = $longer;
        }

        return $text.($list === '' ? '' : $list.$end);
    }

    /**
     * @param  array<string, string>  $trail  URL => name, from the first page below home to this one
     * @param  array<string, mixed>|null  $main  the thing this page is about
     * @param  list<array{q: string, a: string}>  $faq  the questions shown on the page
     * @return array<string, mixed>
     */
    public static function graph(array $trail, ?array $main, array $faq = []): array
    {
        $home = lroute('home');
        $graph = [
            self::organization(),
            [
                '@type' => 'WebSite', '@id' => url('/').'#website', 'url' => url('/'), 'name' => 'mehmedit',
                'alternateName' => ['Mehmed IT', 'মেহমেদ আইটি'], 'inLanguage' => ['bn', 'en'], 'publisher' => self::ref('organization'),
            ],
        ];

        if ($trail !== []) {
            $steps = [$home => 'mehmedit', ...$trail];
            $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(
                fn (string $url, string $name, int $i): array => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => $url],
                array_keys($steps), $steps, range(0, count($steps) - 1),
            )];
        }

        if ($main !== null) {
            $graph[] = $main;
        }

        if ($faq !== []) {
            $graph[] = ['@type' => 'FAQPage', '@id' => url()->current().'#faq', 'inLanguage' => app()->getLocale(), 'mainEntity' => array_map(
                fn (array $item): array => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]], $faq,
            )];
        }

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    /** @return array<string, mixed> */
    public static function serviceSchema(Service $service): array
    {
        $url = lroute('services.show', $service->slug);

        return array_filter([
            '@type' => 'Service', '@id' => $url.'#service', 'url' => $url,
            'name' => $service->t('name'), 'serviceType' => $service->t('name'), 'description' => $service->t('tagline'),
            'areaServed' => self::country(), 'provider' => self::ref('organization'),
            'offers' => $service->packages->map(fn ($package): array => [
                '@type' => 'Offer', 'name' => $package->t('name'), 'url' => $url.'#packages',
                'price' => Money::toDecimal($package->price_minor), 'priceCurrency' => $package->currency,
            ])->all(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $page
     * @return array<string, mixed>
     */
    public static function landingSchema(string $slug, array $page): array
    {
        $url = lroute('landing', $slug);

        return [
            '@type' => 'Service', '@id' => $url.'#service', 'url' => $url,
            'name' => __('site.landing.'.$slug), 'serviceType' => __('site.landing.'.$slug), 'description' => $page['description'],
            'areaServed' => $slug === 'web-design-rajshahi' ? ['@type' => 'City', 'name' => 'Rajshahi', 'containedInPlace' => self::country()] : self::country(),
            'provider' => self::ref('organization'),
        ];
    }

    /** @return array<string, mixed> */
    public static function articleSchema(Post|Project $item): array
    {
        $isPost = $item instanceof Post;
        $url = lroute($isPost ? 'posts.show' : 'projects.show', $item->slug);

        return array_filter([
            '@type' => $isPost ? 'BlogPosting' : 'CreativeWork', '@id' => $url.'#main', 'url' => $url, 'mainEntityOfPage' => $url,
            'headline' => $item->t('title'), 'description' => $item->t($isPost ? 'excerpt' : 'summary'),
            'image' => $item->imageUrl() ? url($item->imageUrl()) : null, 'inLanguage' => app()->getLocale(),
            'datePublished' => $item->published_at->toIso8601String(), 'dateModified' => $item->updated_at?->max($item->published_at)->toIso8601String(),
            'author' => self::person(), 'publisher' => self::ref('organization'),
        ]);
    }

    /** @return array<string, mixed> */
    private static function organization(): array
    {
        $address = setting('address');
        $phone = preg_replace('/\D/', '', (string) setting('whatsapp'));

        return array_filter([
            // A business with an address people can visit is a local business; without one it is not.
            '@type' => $address ? ['Organization', 'ProfessionalService'] : 'Organization', '@id' => url('/').'#organization', 'name' => 'mehmedit', 'alternateName' => ['Mehmed IT', 'মেহমেদ আইটি'],
            'url' => url('/'), 'logo' => asset('icon-512.png'), 'image' => asset('og.png'), 'description' => __('site.description'),
            'founder' => self::person(), 'areaServed' => self::country(), 'email' => setting('email'),
            'address' => $address ? ['@type' => 'PostalAddress', 'streetAddress' => $address, 'addressCountry' => 'BD'] : null, 'telephone' => $phone ? '+'.$phone : null,
            'sameAs' => array_values(array_filter(array_column(setting('channels', []), 'url'))),
        ]);
    }

    /** @return array<string, string> */
    private static function person(): array
    {
        return ['@type' => 'Person', '@id' => url('/').'#person', 'name' => __('site.person'), 'url' => lroute('about')];
    }

    /** @return array<string, string> */
    private static function country(): array
    {
        return ['@type' => 'Country', 'name' => 'Bangladesh'];
    }

    /** @return array<string, string> */
    private static function ref(string $id): array
    {
        return ['@id' => url('/').'#'.$id];
    }
}
