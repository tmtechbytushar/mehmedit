<x-layout :title="$page['title']" :description="$page['description']" :schema="App\Support\Seo::landingSchema($slug, $page)" :faq="$page['faq']"
    :trail="[lroute('services.index') => __('site.nav.services'), lroute('landing', $slug) => __('site.landing.'.$slug)]">
    <header class="wrap page-head landing-head">
        <div>
            <h1 data-reveal>{{ $page['heading'] }}</h1>
            <p>{{ $page['description'] }}</p>
            <a class="button" href="{{ lroute('contact') }}">{{ __('site.hero.cta') }}</a>
        </div>
        <img src="{{ asset($photo) }}" alt="" width="640" height="640" fetchpriority="high">
    </header>
    <div class="wrap split details">
        <p class="details-label">{{ __('site.landing.'.$slug) }}</p>
        <div class="prose">{!! str($page['body'])->sanitizeHtml() !!}</div>
    </div>
    <x-faq :items="$page['faq']" />
    <nav class="wrap split" aria-label="{{ __('site.services.heading') }}">
        <h2>{{ __('site.services.heading') }}</h2>
        <ul class="names">@foreach ($services as $service)<li><a href="{{ lroute('services.show', $service->slug) }}">{{ $service->t('name') }}</a></li>@endforeach</ul>
    </nav>
    @if ($posts->isNotEmpty())
        <section class="wrap related">
            <h2 data-reveal>{{ __('site.blog.related') }}</h2>
            @include('partials.posts', ['lead' => false, 'heading' => 'h3'])
        </section>
    @endif
    @include('partials.closing')
</x-layout>
