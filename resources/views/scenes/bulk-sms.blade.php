{{-- One message goes from the owner's own phone number to every customer at once. --}}
<g class="lift rise"><rect x="34" y="8" width="246" height="368" rx="26" class="bezel"/><rect x="42" y="17" width="230" height="350" rx="18" class="f-bg"/><rect x="129" y="23" width="56" height="7" rx="3" class="f-dark"/></g>
<text x="60" y="62" font-size="21" class="t-ink t-bold">{{ $s['compose'] }}</text><path d="M42 78h230" class="s-line"/>
<g class="pop d2"><rect x="56" y="90" width="202" height="62" rx="8" class="f-bottle"/><path d="M70 104h15l8 8v26H70z" class="f-warm"/><rect x="75" y="118" width="13" height="13" rx="2" class="f-bottle"/><text x="106" y="115" font-size="16" class="t-mint">{{ $s['own'] }}</text><text x="106" y="139" font-size="19" class="t-white t-bold" translate="no">01XXX-XXXXXX</text></g>
<use href="#g-person" x="60" y="164" width="18" height="22" class="c-accent"/><text x="88" y="182" font-size="18" class="t-muted">{{ $s['contacts'] }}</text>
<rect x="56" y="196" width="202" height="88" rx="10" class="f-panel"/><g class="wipe d6"><text x="72" y="233" font-size="27" class="t-ink t-bold">{{ $s['sms'][0] }}</text></g><g class="wipe d8"><text x="72" y="265" font-size="21" class="t-ink">{{ $s['sms'][1] }}</text></g>
<g class="press d10"><rect x="56" y="300" width="202" height="48" rx="6" class="f-accent"/><text x="142" y="332" text-anchor="middle" font-size="22" class="t-on t-bold">{{ $s['send'] }}</text><path d="M184 315l26 9-26 9 5-9z" class="f-on"/></g>
<g class="pop d15"><rect x="56" y="300" width="202" height="48" rx="6" class="f-mint"/><path d="m76 324 7 8 14-16" class="s-dark draw d16"/><text x="170" y="332" text-anchor="middle" font-size="20" class="t-dark t-bold">{{ $s['delivered'] }}</text></g>
<use href="#g-hand" x="190" y="322" width="20" height="30" class="hand d7"/>
@for ($i = 0; $i < 12; $i++)
    @php([$x, $y] = [390 + ($i % 4) * 80, 14 + intdiv($i, 4) * 122])
    <path d="M280 324C334 324 {{ $x - 50 }} {{ $y + 55 }} {{ $x }} {{ $y + 55 }}" pathLength="1" class="s-mint beam b{{ $i % 4 }}"/>
@endfor
@for ($i = 0; $i < 12; $i++)
    @php([$x, $y] = [390 + ($i % 4) * 80, 14 + intdiv($i, 4) * 122])
    <g class="buzz b{{ $i % 4 }}"><rect x="{{ $x }}" y="{{ $y }}" width="62" height="112" rx="11" class="bezel"/><rect x="{{ $x + 4 }}" y="{{ $y + 5 }}" width="54" height="102" rx="7" class="f-screen"/><rect x="{{ $x + 22 }}" y="{{ $y + 9 }}" width="18" height="4" rx="2" class="f-phone"/><path d="M{{ $x + 24 }} {{ $y + 100 }}h14" class="s-in thin"/>
        <g class="got b{{ $i % 4 }}"><rect x="{{ $x + 8 }}" y="{{ $y + 22 }}" width="46" height="38" rx="6" class="f-white"/><rect x="{{ $x + 14 }}" y="{{ $y + 30 }}" width="28" height="5" rx="2" class="f-dark"/><rect x="{{ $x + 14 }}" y="{{ $y + 40 }}" width="34" height="4" rx="2" class="f-steel"/><rect x="{{ $x + 14 }}" y="{{ $y + 48 }}" width="22" height="4" rx="2" class="f-steel"/></g>
        <g class="read b{{ $i % 4 }}"><circle cx="{{ $x + 31 }}" cy="{{ $y + 80 }}" r="11" class="f-mint"/><path d="m{{ $x + 26 }} {{ $y + 80 }} 4 4 7-8" class="s-dark"/></g></g>
@endfor
