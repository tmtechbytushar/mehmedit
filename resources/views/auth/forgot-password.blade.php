<x-auth-page :heading="__('site.auth.forgot')" :intro="__('site.auth.forgot_intro')">
    <form class="form" method="post" action="{{ route('password.email') }}">
        @csrf
        <x-field name="email" type="email" :label="__('site.auth.email')" required autocomplete="username" />
        <button class="button">{{ __('site.auth.send_link') }}</button>
    </form>
</x-auth-page>
