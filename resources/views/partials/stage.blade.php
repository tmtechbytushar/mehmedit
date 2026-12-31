@php
    $s = __('site.stage');
    $partners = array_slice(array_values(array_filter(array_column(setting('collaborations', []), 'name'))), 0, 6);
    // Most scenes are named after their service; these two are not.
    $serviceOf = ['comment-reply' => 'auto-reply', 'ads' => 'facebook-ads'];
    // These are not services: the first is about the business itself, subscriptions are sold in the store, and the courses have no page yet, so they lead to the contact page.
    $pages = ['trust' => lroute('about'), 'subscriptions' => setting('store_url', 'https://store.mehmedit.com'), 'courses' => lroute('contact'), 'ads' => lroute('services.index')];
    $scenes = collect(__('site.hero.lines'))
        ->filter(fn (string $line, string $scene): bool => in_array($scene, ['trust', 'subscriptions', 'courses'], true) || $services->contains('slug', $serviceOf[$scene] ?? $scene))
        ->map(fn (string $line, string $scene): array => [$line, $pages[$scene] ?? lroute('services.show', $serviceOf[$scene] ?? $scene)])
        ->when($partners, fn ($all) => $all->put('partners', [$s['partners'], lroute('about')]));
    $words = json_encode([...$s, 'steps' => [], 'partners' => $partners], JSON_UNESCAPED_UNICODE);
    $reel = App\Support\Reel::files($scenes->keys()->all(), $words);
@endphp
<div class="stage" data-stage data-film="{{ $words }}" @if ($reel) data-reel="{{ json_encode($reel, JSON_UNESCAPED_SLASHES) }}" @endif>
    <div class="captions" data-layer>
        @foreach ($scenes as [$line, $url])
            <a href="{{ $url }}" @class(['is-on' => $loop->first, 'is-long' => mb_strlen($line) > (app()->getLocale() === 'bn' ? 28 : 26)])>{{ $line }}<i class="caret" aria-hidden="true"></i></a>
        @endforeach
    </div>
    <div class="scenes" aria-hidden="true" data-layer>
        @foreach ($scenes as $slug => $scene)
            <div @class(['scene', "scene-$slug", 'is-on' => $loop->first]) data-scene="{{ $slug }}"><svg viewBox="0 0 720 384">@include("scenes.$slug")</svg></div>
        @endforeach
    </div>
    <div class="steps" data-layer>
        @foreach ($scenes as $slug => $scene)
            <ol @class(['is-on' => $loop->first])>@foreach ($s['steps'][$slug] as $step)<li>{{ $step }}</li>@endforeach</ol>
        @endforeach
    </div>
    <div class="stage-bar">
        <div class="hero-actions">
            <a class="button" href="{{ lroute('contact') }}">{{ __('site.hero.cta') }}</a>
            @if ($whatsapp)<a class="text-link" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener">{{ __('site.hero.whatsapp') }}</a>@endif
        </div>
        <ol data-layer>
            @foreach ($scenes as [$line])
                <li @class(['is-on' => $loop->first])><button type="button" aria-label="{{ $line }}" @if ($loop->first) aria-current="true" @endif><i></i></button></li>
            @endforeach
        </ol>
        <button class="tool motion" type="button" data-motion-toggle data-pause="{{ __('site.hero.pause') }}" data-play="{{ __('site.hero.play') }}" aria-label="{{ __('site.hero.pause') }}"><x-glyph name="pause" class="i-pause" /><x-glyph name="play" class="i-play" /></button>
    </div>
</div>
@include('scenes.symbols')
