<ul class="post-grid">
    @foreach ($posts as $item)
        <li @class(['is-lead' => $lead && $loop->first])>
            <a href="{{ lroute('posts.show', $item->slug) }}">
                @if ($item->imageUrl())<img src="{{ $item->imageUrl() }}" alt="" width="1200" height="630" @if ($lead && $loop->first) fetchpriority="high" @else loading="lazy" decoding="async" @endif>@endif
                <div>
                    <{{ $heading ?? 'h2' }}>{{ $item->t('title') }}</{{ $heading ?? 'h2' }}>
                    <p>{{ $item->t('excerpt') }}</p>
                    <time datetime="{{ $item->published_at->toDateString() }}">{{ App\Support\Digits::date($item->published_at) }}</time>
                </div>
            </a>
        </li>
    @endforeach
</ul>
