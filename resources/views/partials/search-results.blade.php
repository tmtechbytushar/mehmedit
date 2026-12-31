@if (mb_strlen($query) < 2)
    <p class="muted">{{ __('site.search.hint') }}</p>
@elseif ($results->isEmpty())
    <p class="muted">{{ __('site.search.none', ['q' => $query]) }}</p>
@else
    <ul class="result-list">
        @foreach ($results as $result)
            <li><a href="{{ $result['url'] }}"><strong>{{ $result['title'] }}</strong><span>{{ __('site.search.types.'.$result['type']) }}</span><p>{{ $result['text'] }}</p></a></li>
        @endforeach
    </ul>
@endif
