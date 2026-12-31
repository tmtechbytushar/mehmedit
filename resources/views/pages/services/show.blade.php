<x-layout :title="$service->t('seo_title') ?: __('site.seo.service', ['name' => $service->t('name')])" :description="$service->t('seo_description') ?: App\Support\Seo::service($service)" :faq="$service->t('faq') ?: []" :schema="App\Support\Seo::serviceSchema($service)"
    :trail="[lroute('services.index') => __('site.nav.services'), lroute('services.show', $service->slug) => $service->t('name')]">
    <header class="wrap page-head"><h1 data-reveal>{{ $service->t('name') }}</h1><p>{{ $service->t('tagline') }}</p></header>
    <div class="wrap service-body">
        <div class="prose">{!! str($service->t('body'))->sanitizeHtml() !!}</div>
        <div class="demo demo-{{ $service->slug }}">@include('partials.demo', ['slug' => $service->slug])</div>
    </div>
    @if ($deliverables = array_filter((array) $service->t('deliverables')))
        <section class="wrap split">
            <h2>{{ __('site.services.you_get') }}</h2>
            <ul class="lines">@foreach ($deliverables as $line)<li>{{ $line }}</li>@endforeach</ul>
        </section>
    @endif
    <section class="wrap split" id="packages">
        <h2>{{ __('site.services.packages') }}</h2>
        @if ($service->packages->isEmpty())
            <div><p>{{ __('site.services.no_price') }}</p><a class="button" href="{{ lroute('contact', ['service' => $service->slug]) }}">{{ __('site.services.quote') }}</a></div>
        @else
            <ul class="packages">
                @foreach ($service->packages as $package)
                    <li>
                        <h3>{{ $package->t('name') }}</h3>
                        <ul>@foreach (array_filter((array) $package->t('features')) as $feature)<li>{{ $feature }}</li>@endforeach</ul>
                        <p class="price">{{ $package->price() }}</p>
                        <a class="button" href="{{ route('checkout', $package) }}">{{ __('site.services.buy') }}</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
    @if ($details = $service->t('details'))
        <div class="wrap split details">
            <p class="details-label">{{ $service->t('name') }}</p>
            <div class="prose">{!! str($details)->sanitizeHtml() !!}</div>
        </div>
    @endif
    <x-faq :items="$service->t('faq') ?: []" />
    @if ($posts->isNotEmpty())
        <section class="wrap related">
            <h2 data-reveal>{{ __('site.blog.related') }}</h2>
            @include('partials.posts', ['lead' => false, 'heading' => 'h3'])
        </section>
    @endif
    @if ($others->isNotEmpty())
        <nav class="wrap split" aria-label="{{ __('site.services.others') }}">
            <h2>{{ __('site.services.others') }}</h2>
            <ul class="names">@foreach ($others as $other)<li><a href="{{ lroute('services.show', $other->slug) }}">{{ $other->t('name') }}</a></li>@endforeach</ul>
        </nav>
    @endif
    @include('partials.closing')
</x-layout>
