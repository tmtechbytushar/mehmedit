{{-- trail: the page's place in the site for search engines, URL => name --}}
@props(['title' => null, 'description' => null, 'image' => null, 'index' => true, 'schema' => null, 'faq' => [], 'trail' => [], 'article' => false])
@php
    $locale = app()->getLocale();
    $other = $locale === 'bn' ? 'en' : 'bn';
    $routeName = (string) request()->route()?->getName();
    $isPublic = str_starts_with($routeName, 'bn.') || str_starts_with($routeName, 'en.');
    $page = $isPublic ? substr($routeName, 3) : null;
    $page = $page === 'contact.store' ? 'contact' : $page;
    $params = $isPublic ? request()->route()->parameters() : [];
    // Page 2 of a list is a page of its own, not a copy of page 1
    $number = in_array($page, ['posts.index', 'projects.index'], true) ? max(1, request()->integer('page')) : 1;
    $address = fn (string $to): string => lroute($page, $params, $to).($number > 1 ? '?page='.$number : '');
    $listed = $index && $page && $page !== 'search';
    $switchUrl = $page ? lroute($page, $params, $other) : route('locale', $other);
    $pageTitle = $title ? App\Support\Seo::title($title.($number > 1 ? ' ('.App\Support\Digits::localize((string) $number).')' : '')) : __('site.title');
    $pageDescription = App\Support\Seo::description($description ?: __('site.description'));
    $menu = array_filter([
        'services.index' => __('site.nav.services'),
        'projects.index' => $hasProjects ? __('site.nav.work') : null,
        'posts.index' => $hasPosts ? __('site.nav.blog') : null,
        'about' => __('site.nav.about'),
        'contact' => __('site.nav.contact'),
    ]);
    $isCurrent = fn (string $name): bool => $page !== null && Str::before($page, '.') === Str::before($name, '.');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @if ($listed)
        <meta name="robots" content="index, follow, max-image-preview:large">
        <link rel="canonical" href="{{ $address($locale) }}">
        <link rel="alternate" hreflang="bn" href="{{ $address('bn') }}">
        <link rel="alternate" hreflang="en" href="{{ $address('en') }}">
        <link rel="alternate" hreflang="x-default" href="{{ $address('bn') }}">
        <meta property="og:url" content="{{ $address($locale) }}">
    @else
        <meta name="robots" content="noindex">
    @endif
    <meta property="og:site_name" content="mehmedit">
    <meta property="og:type" content="{{ $article ? 'article' : 'website' }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $image ? url($image) : asset('og.png') }}">
    @unless ($image)
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endunless
    <meta property="og:image:alt" content="{{ $pageTitle }}">
    <meta property="og:locale" content="{{ $locale === 'bn' ? 'bn_BD' : 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ $locale === 'bn' ? 'en_US' : 'bn_BD' }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#fbfcfb" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0a1f18" media="(prefers-color-scheme: dark)">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preload" href="{{ Vite::asset('resources/fonts/anek-bengali.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ Vite::asset('resources/fonts/anek-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <script nonce="{{ Vite::cspNonce() }}">
        (function (d, s) {
            d.classList.add('js');
            try {
                var t = s.getItem('theme');
                d.dataset.theme = t || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                if (s.getItem('motion') === 'off') d.dataset.motion = 'off';
            } catch (e) { d.dataset.theme = 'light'; }
        })(document.documentElement, localStorage);
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if ($listed)
        <script type="application/ld+json" nonce="{{ Vite::cspNonce() }}">{!! json_encode(App\Support\Seo::graph($trail, $schema, $faq), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @endif
</head>
<body>
    <a class="skip" href="#main">{{ __('site.skip') }}</a>

    <header class="site-header">
        <a class="logo-link" href="{{ lroute('home') }}" aria-label="mehmedit"><x-logo /></a>

        <nav class="site-nav" aria-label="{{ __('site.nav.main') }}">
            @foreach ($menu as $name => $label)
                <a href="{{ lroute($name) }}" @if ($isCurrent($name)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>

        <div class="site-tools">
            <a class="tool lang" href="{{ $switchUrl }}" lang="{{ $other }}">{{ __('site.nav.language') }}</a>
            <button class="tool" type="button" data-theme-toggle aria-label="{{ __('site.nav.theme') }}"><x-glyph name="theme" /></button>
            <a class="tool" href="{{ lroute('search') }}" data-open="search-dialog" aria-label="{{ __('site.nav.search') }}"><x-glyph name="search" /></a>
            <a class="tool login" href="{{ auth()->check() ? route('account') : route('login') }}">{{ auth()->check() ? __('site.nav.account') : __('site.nav.login') }}</a>
            <a class="button small" href="{{ setting('store_url', 'https://store.mehmedit.com') }}" lang="en">{{ __('site.nav.shop') }}</a>
            <button class="tool menu-button" type="button" data-open="menu-dialog" aria-label="{{ __('site.nav.menu') }}"><x-glyph name="menu" /></button>
        </div>
    </header>

    <dialog class="sheet menu-sheet" id="menu-dialog" aria-label="{{ __('site.nav.menu') }}">
        <form method="dialog"><button class="tool" aria-label="{{ __('site.nav.close') }}"><x-glyph name="close" /></button></form>
        <nav>
            @foreach ($menu as $name => $label)
                <a href="{{ lroute($name) }}">{{ $label }}</a>
            @endforeach
            <a href="{{ auth()->check() ? route('account') : route('login') }}">{{ auth()->check() ? __('site.nav.account') : __('site.nav.login') }}</a>
            <a class="menu-lang" href="{{ $switchUrl }}" lang="{{ $other }}">{{ __('site.nav.language') }}</a>
            <button class="tool" type="button" data-theme-toggle aria-label="{{ __('site.nav.theme') }}"><x-glyph name="theme" /></button>
        </nav>
    </dialog>

    <dialog class="sheet search-sheet" id="search-dialog" aria-label="{{ __('site.nav.search') }}">
        <form method="dialog"><button class="tool" aria-label="{{ __('site.nav.close') }}"><x-glyph name="close" /></button></form>
        <form action="{{ lroute('search') }}" method="get" role="search" data-live-search>
            <label class="sr-only" for="search-input">{{ __('site.nav.search') }}</label>
            <input id="search-input" type="search" name="q" maxlength="80" autocomplete="off" placeholder="{{ __('site.search.placeholder') }}">
            <div class="search-results" aria-live="polite" data-results></div>
        </form>
    </dialog>

    <main id="main">{{ $slot }}</main>

    <footer class="site-footer">
        <div class="wrap footer-grid">
            <p class="footer-line">{{ __('site.footer') }}</p>
            <nav class="footer-services" aria-labelledby="footer-services">
                <h2 id="footer-services"><a href="{{ lroute('services.index') }}">{{ __('site.nav.services') }}</a></h2>
                <ul>
                    @foreach ($footerServices as $service)
                        <li><a href="{{ lroute('services.show', $service->slug) }}">{{ $service->t('name') }}</a></li>
                    @endforeach
                    @foreach (array_keys(App\Http\Controllers\LandingController::PAGES) as $slug)
                        <li><a href="{{ lroute('landing', $slug) }}">{{ __('site.landing.'.$slug) }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <nav aria-labelledby="footer-pages">
                <h2 id="footer-pages">{{ __('site.nav.menu') }}</h2>
                <ul>
                    @foreach (Arr::except($menu, 'services.index') as $name => $label)
                        <li><a href="{{ lroute($name) }}">{{ $label }}</a></li>
                    @endforeach
                    <li><a href="{{ auth()->check() ? route('account') : route('login') }}">{{ auth()->check() ? __('site.nav.account') : __('site.nav.login') }}</a></li>
                </ul>
            </nav>
            @if ($channels = array_filter(setting('channels', []), fn ($c) => filled($c['url'] ?? null)))
                <nav aria-labelledby="footer-channels">
                    <h2 id="footer-channels">{{ __('site.channels.heading') }}</h2>
                    <ul>
                        @foreach ($channels as $channel)
                            <li><a href="{{ $channel['url'] }}" target="_blank" rel="noopener">{{ $channel['name'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </div>
        <div class="wrap footer-end">
            <p>© {{ App\Support\Digits::localize((string) now()->year) }} mehmedit</p>
            <nav aria-label="{{ __('site.nav.legal') }}">
                <a href="{{ lroute('privacy') }}">{{ __('site.nav.privacy') }}</a>
                <a href="{{ lroute('terms') }}">{{ __('site.nav.terms') }}</a>
            </nav>
        </div>
    </footer>
</body>
</html>
