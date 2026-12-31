<x-layout :title="__('site.seo.about.title')" :description="__('site.seo.about.description')" :trail="[lroute('about') => __('site.nav.about')]">
    <header class="wrap page-head"><h1 data-reveal>{{ __('site.about.heading') }}</h1></header>
    <div class="wrap about-body">@foreach (__('site.about.paragraphs') as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
    <section class="wrap split">
        <h2>{{ __('site.about.principles_heading') }}</h2>
        <dl class="principles">@foreach (__('site.about.principles') as [$term, $text])<div><dt>{{ $term }}</dt><dd>{{ $text }}</dd></div>@endforeach</dl>
    </section>
    @include('partials.collab')
    @include('partials.closing')
</x-layout>
