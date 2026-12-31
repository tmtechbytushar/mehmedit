<ul class="rows">
    @foreach ($items as $item)
        <li>
            <a href="{{ lroute($route, $item->slug) }}">
                @if ($item->imageUrl())<img src="{{ $item->imageUrl() }}" alt="" width="1200" height="630" loading="lazy" decoding="async">@endif
                <div>
                    <{{ $heading ?? 'h3' }}>{{ $item->t('title') }}</{{ $heading ?? 'h3' }}>
                    <p>{{ $item->t($text) }}</p>
                </div>
                <time datetime="{{ $item->published_at->toDateString() }}">{{ App\Support\Digits::date($item->published_at) }}</time>
            </a>
        </li>
    @endforeach
</ul>
