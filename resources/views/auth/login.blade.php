<x-auth-page :heading="__('site.auth.login')" :intro="__('site.auth.login_intro')">
    <form class="form" method="post" action="{{ route('login.store') }}">
        @csrf
        <x-field name="email" type="email" :label="__('site.auth.email')" required autocomplete="username" />
        <x-field name="password" type="password" :label="__('site.auth.password')" required autocomplete="current-password" />
        <label class="check"><input type="checkbox" name="remember"> {{ __('site.auth.remember') }}</label>
        <button class="button">{{ __('site.auth.login') }}</button>
    </form>
    <p><a class="text-link" href="{{ route('password.request') }}">{{ __('site.auth.forgot') }}</a></p>
    <p>{{ __('site.auth.no_account') }} <a class="text-link" href="{{ route('register') }}">{{ __('site.auth.register') }}</a></p>
</x-auth-page>
