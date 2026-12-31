@props(['heading'])
<x-layout :title="$heading" :index="false">
    <div class="wrap account">
        <nav class="account-nav" aria-label="{{ __('site.nav.account') }}">
            <a href="{{ route('account') }}" @if (request()->routeIs('account', 'orders.*')) aria-current="page" @endif>{{ __('site.account.orders') }}</a>
            <a href="{{ route('account.profile') }}" @if (request()->routeIs('account.profile')) aria-current="page" @endif>{{ __('site.account.profile') }}</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button>{{ __('site.auth.logout') }}</button></form>
        </nav>
        <div>
            <h1>{{ $heading }}</h1>
            <x-flash />
            {{ $slot }}
        </div>
    </div>
</x-layout>
