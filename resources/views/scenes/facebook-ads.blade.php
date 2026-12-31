{{-- A crowd narrows, filter by filter, to the people who would buy. --}}
@php($stay = [10, 13, 19, 24, 30, 33])
@foreach ($s['filters'] as $i => $filter)
    <g class="pop d{{ 1 + $i * 3 }}"><rect x="{{ 30 + $i * 132 }}" y="20" width="122" height="42" rx="21" class="f-accent"/><path d="m{{ 46 + $i * 132 }} 41 5 5 9-10" class="s-on"/><text x="{{ 67 + $i * 132 }}" y="48" font-size="18" class="t-on t-bold">{{ $filter }}</text></g>
@endforeach
@for ($i = 0; $i < 40; $i++)
    @php([$x, $y, $keep] = [32 + ($i % 8) * 49, 82 + intdiv($i, 8) * 58, in_array($i, $stay, true)])
    @if ($keep)<path d="M{{ $x + 34 }} {{ $y + 20 }}C{{ $x + 110 }} {{ $y + 6 }} 400 190 456 190" pathLength="1" class="s-accent draw d12"/>@endif
    <g class="{{ $keep ? 'keep' : 'leave l'.(($i * 7) % 3) }}"><use href="#g-person" x="{{ $x }}" y="{{ $y }}" width="34" height="40"/></g>
@endfor
<g class="lift rise"><rect x="456" y="16" width="232" height="352" rx="10" class="f-bg"/></g>
<circle cx="484" cy="46" r="15" class="f-bottle"/><text x="508" y="44" font-size="19" class="t-ink t-bold">{{ $s['brand'] }}</text><text x="508" y="61" font-size="14" class="t-muted">{{ $s['sponsored'] }}</text>
<rect x="456" y="76" width="232" height="176" class="f-bottle"/><g class="sway"><use href="#g-tee" x="500" y="88" width="144" height="152" class="c-warm"/></g>
<g class="pop d9"><circle cx="652" cy="106" r="0"/><rect x="592" y="86" width="86" height="34" rx="4" class="f-white"/><text x="635" y="110" text-anchor="middle" font-size="19" class="t-dark t-bold">{{ $s['prices'][0] }}</text></g>
<text x="474" y="282" font-size="20" class="t-ink t-bold">{{ $s['tee'] }}</text>
<g class="press d16"><rect x="472" y="302" width="200" height="48" rx="6" class="f-accent"/><text x="572" y="334" text-anchor="middle" font-size="22" class="t-on t-bold">{{ $s['buy'] }}</text></g>
