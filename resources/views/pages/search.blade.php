<x-layout :title="__('site.search.heading')" :index="false">
    <header class="wrap page-head"><h1>{{ __('site.search.heading') }}</h1></header>
    <div class="wrap search-page">
        <form action="{{ lroute('search') }}" method="get" role="search">
            <label class="sr-only" for="q">{{ __('site.nav.search') }}</label>
            <input id="q" type="search" name="q" value="{{ $query }}" maxlength="80" placeholder="{{ __('site.search.placeholder') }}">
            <button class="button">{{ __('site.nav.search') }}</button>
        </form>
        @if ($query !== '') @include('partials.search-results') @endif
    </div>
</x-layout>
