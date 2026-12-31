{{-- Three comments land on a post, and each one gets its answer. --}}
<g class="lift rise"><rect x="30" y="16" width="270" height="352" rx="10" class="f-bg"/></g>
<circle cx="58" cy="46" r="16" class="f-bottle"/><text x="84" y="44" font-size="19" class="t-ink t-bold">{{ $s['page'] }}</text><circle cx="89" cy="58" r="4" class="f-accent blip"/><text x="99" y="64" font-size="15" class="t-accent">{{ $s['assistant'] }}</text>
<rect x="30" y="78" width="270" height="196" class="f-bottle"/><g class="sway"><use href="#g-tee" x="88" y="90" width="154" height="172" class="c-warm"/></g>
<text x="48" y="304" font-size="20" class="t-ink t-bold">{{ $s['tee'] }}</text><path d="M30 318h270" class="s-line"/>
<g class="pop d14"><circle cx="60" cy="343" r="12" class="f-accent"/><path d="m54 343 5 5 8-10" class="s-on draw d15"/><text x="82" y="350" font-size="19" class="t-accent t-bold">{{ $s['answered'] }}</text></g>
@foreach ($s['comments'] as $i => [$comment, $answer])
    @php($y = 16 + $i * 120)
    <g class="rise d{{ 1 + $i * 2 }}"><circle cx="346" cy="{{ $y + 22 }}" r="19" class="f-line"/><use href="#g-person" x="335" y="{{ $y + 9 }}" width="22" height="26" class="c-quiet"/><rect x="374" y="{{ $y }}" width="226" height="46" rx="16" class="f-bg"/><text x="392" y="{{ $y + 30 }}" font-size="21" class="t-ink">{{ $comment }}</text></g>
    <path d="M346 {{ $y + 48 }}v14q0 14 14 14h32" pathLength="1" class="s-mint draw d{{ 6 + $i * 2 }}"/>
    <g class="rise d{{ 7 + $i * 2 }}"><rect x="396" y="{{ $y + 54 }}" width="292" height="46" rx="16" class="f-mint"/><path d="M420 {{ $y + 65 }}l-9 14h8l-3 10 11-15h-8l4-9z" class="f-dark"/><text x="438" y="{{ $y + 84 }}" font-size="20" class="t-dark t-bold">{{ $answer }}</text></g>
@endforeach
