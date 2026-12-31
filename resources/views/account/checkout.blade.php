<x-account-page :heading="__('site.checkout.heading')">
    <p class="order-title">{{ $package->service->t('name') }}</p>
    <dl class="facts">
        <div><dt>{{ __('site.checkout.package') }}</dt><dd>{{ $package->t('name') }}</dd></div>
        <div><dt>{{ __('site.checkout.total') }}</dt><dd>{{ $package->price() }}</dd></div>
    </dl>
    <form class="form" method="post" action="{{ route('checkout.store', $package) }}">
        @csrf
        <x-field name="contact_phone" type="tel" :label="__('site.checkout.phone')" :hint="__('site.checkout.phone_hint')" required maxlength="30" autocomplete="tel" />
        <x-field name="note" type="textarea" :label="__('site.checkout.note')" maxlength="2000" />
        <button class="button">{{ __('site.checkout.submit') }}</button>
        <p class="muted">{{ __('site.checkout.next') }}</p>
    </form>
</x-account-page>
