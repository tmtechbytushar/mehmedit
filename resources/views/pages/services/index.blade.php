<x-layout :title="__('site.seo.services.title')" :description="__('site.seo.services.description')" :trail="[lroute('services.index') => __('site.nav.services')]">
    <header class="wrap page-head"><h1 data-reveal>{{ __('site.services.page_heading') }}</h1><p>{{ __('site.services.intro') }}</p></header>
    <ul class="wrap big-list">
        @foreach ($services as $service)
            <li><a href="{{ lroute('services.show', $service->slug) }}"><h2>{{ $service->t('name') }}</h2><p>{{ $service->t('tagline') }}</p></a></li>
        @endforeach
    </ul>
    @if ($hasTools)<p class="wrap"><a class="button more" href="{{ lroute('tools') }}">{{ __('site.tools.more') }}</a></p>@endif
    <nav class="wrap split" aria-labelledby="landings">
        <h2 id="landings">{{ __('site.landing_heading') }}</h2>
        <ul class="names">@foreach (array_keys(App\Http\Controllers\LandingController::PAGES) as $slug)<li><a href="{{ lroute('landing', $slug) }}">{{ __('site.landing.'.$slug) }}</a></li>@endforeach</ul>
    </nav>
    @include('partials.closing')
</x-layout>
