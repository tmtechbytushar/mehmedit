@php $saved = in_array(session('status'), ['profile-information-updated', 'password-updated'], true); if ($saved) session()->now('status', __('site.account.saved')); @endphp
<x-account-page :heading="__('site.account.profile')">
    <section>
        <h2>{{ __('site.account.details') }}</h2>
        <form class="form" method="post" action="{{ route('user-profile-information.update') }}">
            @csrf @method('put')
            <x-field name="name" bag="updateProfileInformation" :label="__('site.auth.name')" :value="auth()->user()->name" required autocomplete="name" />
            <x-field name="email" type="email" bag="updateProfileInformation" :label="__('site.auth.email')" :value="auth()->user()->email" required autocomplete="username" />
            <x-field name="current_password" id="profile_password" type="password" bag="updateProfileInformation" :label="__('site.account.current_password')" :hint="__('site.account.email_needs_password')" autocomplete="current-password" />
            <button class="button">{{ __('site.account.save') }}</button>
        </form>
    </section>
    <section>
        <h2>{{ __('site.account.change_password') }}</h2>
        <form class="form" method="post" action="{{ route('user-password.update') }}">
            @csrf @method('put')
            <x-field name="current_password" type="password" bag="updatePassword" :label="__('site.account.current_password')" required autocomplete="current-password" />
            <x-field name="password" type="password" bag="updatePassword" :label="__('site.account.new_password')" :hint="__('site.auth.password_hint')" required minlength="10" autocomplete="new-password" />
            <x-field name="password_confirmation" type="password" bag="updatePassword" :label="__('site.auth.password_confirm')" required autocomplete="new-password" />
            <button class="button">{{ __('site.auth.save_password') }}</button>
        </form>
    </section>
</x-account-page>
