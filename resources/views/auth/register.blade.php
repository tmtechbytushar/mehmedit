<x-auth-page :heading="__('site.auth.register')" :intro="__('site.auth.register_intro')">
    <form class="form" method="post" action="{{ route('register.store') }}">
        @csrf
        <x-field name="name" :label="__('site.auth.name')" required maxlength="255" autocomplete="name" />
        <x-field name="email" type="email" :label="__('site.auth.email')" required autocomplete="username" />
        <x-field name="password" type="password" :label="__('site.auth.password')" :hint="__('site.auth.password_hint')" required minlength="10" autocomplete="new-password" />
        <x-field name="password_confirmation" type="password" :label="__('site.auth.password_confirm')" required autocomplete="new-password" />
        <button class="button">{{ __('site.auth.register') }}</button>
    </form>
    <p>{{ __('site.auth.have_account') }} <a class="text-link" href="{{ route('login') }}">{{ __('site.auth.login') }}</a></p>
</x-auth-page>
