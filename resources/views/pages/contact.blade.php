@php $whatsapp = preg_replace('/\D/', '', (string) setting('whatsapp')); $email = setting('email'); $address = setting('address'); @endphp
<x-layout :title="__('site.seo.contact.title')" :description="__('site.seo.contact.description')" :trail="[lroute('contact') => __('site.nav.contact')]">
    <header class="wrap page-head"><h1 data-reveal>{{ __('site.contact.heading') }}</h1><p>{{ __('site.contact.intro') }}</p></header>
    <div class="wrap contact-grid" id="form">
        <form class="form" action="{{ lroute('contact.store') }}" method="post">
            @csrf
            <x-flash />
            <input type="hidden" name="opened_at" value="{{ Crypt::encryptString((string) now()->timestamp) }}">
            <div class="trap" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
            <x-field name="name" :label="__('site.contact.name')" :value="auth()->user()?->name" required maxlength="120" autocomplete="name" />
            <x-field name="contact" :label="__('site.contact.contact')" :value="auth()->user()?->email" required maxlength="190" />
            <div class="field">
                <label for="service_id">{{ __('site.contact.service') }}</label>
                <select id="service_id" name="service_id">
                    <option value="">{{ __('site.contact.service_any') }}</option>
                    @foreach ($services as $service)<option value="{{ $service->id }}" @selected((int) old('service_id', $selected) === $service->id)>{{ $service->t('name') }}</option>@endforeach
                </select>
                @error('service_id')<p class="error">{{ $message }}</p>@enderror
            </div>
            <x-field name="message" type="textarea" :label="__('site.contact.message')" required minlength="10" maxlength="3000" />
            <button class="button">{{ __('site.contact.send') }}</button>
        </form>
        @if ($whatsapp || $email || $address)
            <dl class="direct">
                @if ($whatsapp)<div><dt>{{ __('site.contact.whatsapp') }}</dt><dd><a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener">+{{ $whatsapp }}</a></dd></div>@endif
                @if ($email)<div><dt>{{ __('site.contact.email') }}</dt><dd><a href="mailto:{{ $email }}">{{ $email }}</a></dd></div>@endif
                @if ($address)<div><dt>{{ __('site.contact.address') }}</dt><dd>{{ $address }}</dd></div>@endif
            </dl>
        @endif
    </div>
</x-layout>
