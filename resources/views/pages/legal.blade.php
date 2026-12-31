<x-layout :title="__('site.seo.'.$page.'.title')" :description="__('site.seo.'.$page.'.description')" :trail="[lroute($page) => __('site.legal.'.$page.'.heading')]">
    <article class="wrap article">
        <header class="page-head"><h1>{{ __('site.legal.'.$page.'.heading') }}</h1><p class="muted">{{ __('site.legal.updated') }}</p></header>
        <div class="prose">@foreach (__('site.legal.'.$page.'.sections') as [$heading, $text])<h2>{{ $heading }}</h2><p>{{ $text }}</p>@endforeach</div>
    </article>
</x-layout>
