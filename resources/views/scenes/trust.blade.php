{{-- The papers come first (price known, everything in the customer's name), then the seal and the name. --}}
@foreach ($s['trust'] as $i => $paper)
    @php($x = $i ? 486 : 24)
    <g class="lift rise d{{ 1 + $i * 4 }}"><rect x="{{ $x }}" y="26" width="210" height="232" rx="12" class="f-white"/></g>
    <g class="rise d{{ 2 + $i * 4 }}"><path d="M{{ $x }} 78V38a12 12 0 0 1 12-12h186a12 12 0 0 1 12 12v40z" class="f-bottle"/><text x="{{ $x + 105 }}" y="61" text-anchor="middle" font-size="24" class="t-white t-bold">{{ $paper['title'] }}</text></g>
    @foreach ($paper['items'] as $n => $item)
        <g class="slide d{{ 3 + $i * 4 + $n }}"><circle cx="{{ $x + 28 }}" cy="{{ 108 + $n * 36 }}" r="11" class="f-mint"/><path d="m{{ $x + 23 }} {{ 108 + $n * 36 }} 4 4 7-8" class="s-dark"/><text x="{{ $x + 50 }}" y="{{ 115 + $n * 36 }}" font-size="20" class="t-dark">{{ $item }}</text></g>
    @endforeach
    <g class="pop d{{ 6 + $i * 4 }}"><rect x="{{ $x + 14 }}" y="208" width="182" height="38" rx="19" class="f-warm"/><text x="{{ $x + 105 }}" y="234" text-anchor="middle" font-size="20" class="t-dark t-bold">{{ $paper['foot'] }}</text></g>
@endforeach
<g class="pop d10"><path d="M360 34 444 64v64c0 52-34 91-84 110-50-19-84-58-84-110V64z" class="f-warm"/><path d="M360 50 429 75v53c0 44-28 76-69 93-41-17-69-49-69-93V75z" class="f-bottle"/></g>
<path d="m328 134 23 23 43-46" pathLength="1" class="s-seal draw d11"/>
<g class="rise d12"><text x="356" y="342" text-anchor="middle" font-size="72" class="t-white t-wide" translate="no">Mehmed IT</text></g>
