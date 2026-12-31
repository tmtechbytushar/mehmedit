@php
    $portrait = setting('portrait');
    $whatsapp = preg_replace('/\D/', '', (string) setting('whatsapp'));
@endphp
<x-layout :faq="__('site.home_faq')">
    <section class="hero">
        @if ($portrait)
            <div class="portrait"><img src="{{ Storage::disk('public')->url($portrait) }}" alt="{{ __('site.hero.portrait_alt') }}" fetchpriority="high"></div>
        @endif
        <div class="hero-text">
            <h1>{{ __('site.hero.lead') }}</h1>
            @include('partials.stage')
        </div>
    </section>

    @if ($services->isNotEmpty())
        <section class="wrap demos">
            <header class="section-head">
                <h2 data-reveal>{{ __('site.demo.heading') }}</h2>
                <div>
                    <p>{{ __('site.services.intro') }}</p>
                    <a class="text-link" href="{{ lroute('services.index') }}">{{ __('site.services.heading') }}</a>
                </div>
            </header>
            <div class="demo-grid">
                @foreach ($services as $service)
                    <article class="demo demo-{{ $service->slug }}">
                        @if (is_file(public_path($photo = "img/props/{$service->slug}.webp")))<img class="prop" src="{{ asset($photo) }}" alt="" width="640" height="640" loading="lazy" decoding="async">@endif
                        <header>
                            <h3><a href="{{ lroute('services.show', $service->slug) }}">{{ $service->t('name') }}</a></h3>
                            <p>{{ $service->t('tagline') }}</p>
                        </header>
                        @include('partials.demo', ['slug' => $service->slug])
                    </article>
                @endforeach
            </div>
            @if ($hasTools)<a class="button more" href="{{ lroute('tools') }}">{{ __('site.tools.more') }}</a>@endif
        </section>
    @endif

    <section class="statement">
        <div class="wrap">
            <p data-fill>{{ __('site.statement') }}</p>
            <a class="text-link" href="{{ lroute('about') }}">{{ __('site.statement_link') }}</a>
            <h2 class="sr-only">{{ __('site.about.principles_heading') }}</h2>
            <dl class="vows">@foreach (__('site.about.principles') as [$term, $text])<div><dt>{{ $term }}</dt><dd>{{ $text }}</dd></div>@endforeach</dl>
        </div>
    </section>

    @if ($projects->isNotEmpty())
        <section class="wrap listing">
            <h2 data-reveal>{{ __('site.work.heading') }}</h2>
            @include('partials.rows', ['items' => $projects, 'route' => 'projects.show', 'text' => 'summary'])
            <a class="text-link" href="{{ lroute('projects.index') }}">{{ __('site.work.all') }}</a>
        </section>
    @endif

    @include('partials.collab')

    @if ($posts->isNotEmpty())
        <section class="wrap listing">
            <h2 data-reveal>{{ __('site.blog.heading') }}</h2>
            @include('partials.rows', ['items' => $posts, 'route' => 'posts.show', 'text' => 'excerpt'])
            <a class="text-link" href="{{ lroute('posts.index') }}">{{ __('site.blog.all') }}</a>
        </section>
    @endif

    <x-faq :items="__('site.home_faq')" />

    @include('partials.closing')
</x-layout>
