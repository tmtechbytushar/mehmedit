<x-auth-page :heading="__('site.auth.reset')">
    <form class="form" method="post" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-field name="email" type="email" :label="__('site.auth.email')" :value="$request->email" required autocomplete="username" />
        <x-field name="password" type="password" :label="__('site.auth.password')" :hint="__('site.auth.password_hint')" required minlength="10" autocomplete="new-password" />
        <x-field name="password_confirmation" type="password" :label="__('site.auth.password_confirm')" required autocomplete="new-password" />
        <button class="button">{{ __('site.auth.save_password') }}</button>
    </form>
</x-auth-page>
