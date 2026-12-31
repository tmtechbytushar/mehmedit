@props(['items'])
@if ($items)
    <section class="wrap split" id="faq">
        <h2>{{ __('site.faq') }}</h2>
        <div class="faq">
            @foreach ($items as $item)
                <details @if ($loop->first) open @endif><summary>{{ $item['q'] }}</summary><p>{{ $item['a'] }}</p></details>
            @endforeach
        </div>
    </section>
@endif
