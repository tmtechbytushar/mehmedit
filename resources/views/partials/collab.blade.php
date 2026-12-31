@php
    $collaborations = array_filter(setting('collaborations', []), fn ($c) => filled($c['name'] ?? null));
    $channels = array_filter(setting('channels', []), fn ($c) => filled($c['name'] ?? null));
@endphp
@if ($collaborations || $channels)
    <section class="wrap people">
        @if ($collaborations)
            <div>
                <h2>{{ __('site.collab.heading') }}</h2>
                <ul class="names" translate="no">
                    @foreach ($collaborations as $company)
                        <li>@if (filled($company['url'] ?? null))<a href="{{ $company['url'] }}" target="_blank" rel="noopener sponsored">{{ $company['name'] }}</a>@else<span>{{ $company['name'] }}</span>@endif</li>
                    @endforeach
                </ul>
                <p class="muted">{{ __('site.collab.note') }}</p>
            </div>
        @endif
        @if ($channels)
            <div>
                <h2>{{ __('site.channels.heading') }}</h2>
                <ul class="channels">
                    @foreach ($channels as $channel)
                        <li>
                            <span class="muted">{{ __('site.channels.'.$channel['type']) }}</span>
                            @if (filled($channel['url'] ?? null))<a href="{{ $channel['url'] }}" target="_blank" rel="noopener">{{ $channel['name'] }}<x-glyph name="out" /></a>@else<span>{{ $channel['name'] }}</span>@endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>
@endif
