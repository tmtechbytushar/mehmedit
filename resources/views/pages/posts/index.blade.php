<x-layout :title="__('site.seo.blog.title')" :description="__('site.seo.blog.description')" :trail="[lroute('posts.index') => __('site.nav.blog')]" :index="$posts->isNotEmpty()">
    <header class="wrap page-head"><h1 data-reveal>{{ __('site.blog.heading') }}</h1><p>{{ __('site.blog.intro') }}</p></header>
    <div class="wrap listing">
        @if ($posts->isEmpty())<p class="muted">{{ __('site.blog.empty') }}</p>@else @include('partials.posts', ['lead' => $posts->onFirstPage()]) @endif
        {{ $posts->links('partials.pagination') }}
    </div>
    @include('partials.closing')
</x-layout>
