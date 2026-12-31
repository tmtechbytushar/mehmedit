{{-- The customer pays, the payment is checked by itself, the order turns paid. --}}
<g class="lift rise"><rect x="34" y="14" width="196" height="356" rx="24" class="bezel"/><rect x="42" y="23" width="180" height="338" rx="16" class="f-white"/><rect x="104" y="29" width="56" height="7" rx="3" class="f-dark"/></g>
<text x="132" y="70" text-anchor="middle" font-size="18" class="t-grey">{{ $s['total'] }}</text><text x="132" y="106" text-anchor="middle" font-size="33" class="t-dark t-bold">{{ $s['prices'][0] }}</text>
@foreach ($s['wallets'] as $i => $wallet)
    <g class="slide d{{ $i }}"><rect x="56" y="{{ 124 + $i * 52 }}" width="152" height="44" rx="7" class="f-paper"/><circle cx="78" cy="{{ 146 + $i * 52 }}" r="8" class="s-bottle thin"/><text x="98" y="{{ 153 + $i * 52 }}" font-size="20" class="t-dark">{{ $wallet }}</text></g>
@endforeach
<g class="pop d1"><rect x="56" y="124" width="152" height="44" rx="7" class="s-bottle"/><circle cx="78" cy="146" r="4.500" class="f-bottle"/></g>
<g class="press d5"><rect x="56" y="292" width="152" height="50" rx="7" class="f-bottle"/><text x="132" y="325" text-anchor="middle" font-size="22" class="t-white t-bold">{{ $s['pay'] }}</text></g>
<path d="M230 192h94" class="s-in thin"/><path d="M230 192h94" pathLength="1" class="s-mint draw d6"/><path d="M428 192h44" class="s-in thin"/><path d="M428 192h44" pathLength="1" class="s-mint draw d12"/>
<g class="coin"><circle cx="230" cy="192" r="17" class="f-warm"/><text x="230" y="200" text-anchor="middle" font-size="22" class="t-dark t-bold">৳</text></g>
<circle cx="376" cy="192" r="52" class="f-bg"/><g class="scan"><circle cx="376" cy="192" r="52" pathLength="1" class="s-mint arc"/></g>
<path d="M376 158l28 11v19c0 18-12 31-28 38-16-7-28-20-28-38v-19z" class="f-accent"/><path d="m363 192 9 10 18-20" class="s-on draw d11"/>
<text x="376" y="278" text-anchor="middle" font-size="19" class="t-soft checking">{{ $s['checking'] }}</text><g class="pop d11"><text x="376" y="278" text-anchor="middle" font-size="21" class="t-mint t-bold">{{ $s['matched'] }}</text></g>
@foreach ($s['checks'] as $i => $check)
    <circle cx="336" cy="{{ 306 + $i * 28 }}" r="8" class="s-in thin"/><text x="352" y="{{ 312 + $i * 28 }}" font-size="17" class="t-soft">{{ $check }}</text><g class="pop d{{ 8 + $i * 2 }}"><circle cx="336" cy="{{ 306 + $i * 28 }}" r="9" class="f-mint"/><path d="m{{ 331.5 }} {{ 306 + $i * 28 }} 3.500 4 6-7" class="s-dark thin"/></g>
@endforeach
<use href="#g-hand" x="146" y="318" width="20" height="30" class="hand d2"/>
<g class="lift rise d1"><rect x="472" y="54" width="216" height="276" rx="10" class="f-bg"/></g><text x="492" y="90" font-size="21" class="t-ink t-bold">{{ $s['order'] }}</text><path d="M472 108h216" class="s-line"/>
<rect x="492" y="124" width="64" height="64" rx="5" class="f-bottle"/><use href="#g-tee" x="498" y="130" width="52" height="52" class="c-warm"/><text x="570" y="150" font-size="19" class="t-ink">{{ $s['tee'] }}</text><text x="570" y="178" font-size="20" class="t-ink t-bold">{{ $s['prices'][0] }}</text>
<path d="M472 206h216" class="s-line"/><g class="due"><rect x="492" y="226" width="176" height="44" rx="22" class="s-line"/><text x="580" y="255" text-anchor="middle" font-size="19" class="t-muted">{{ $s['due'] }}</text></g>
<g class="pop d14"><rect x="492" y="226" width="176" height="44" rx="22" class="f-accent"/><path d="m514 248 6 7 12-13" class="s-on draw d15"/><text x="594" y="256" text-anchor="middle" font-size="21" class="t-on t-bold">{{ $s['paid'] }}</text></g>
<g class="rise d16"><text x="580" y="304" text-anchor="middle" font-size="17" class="t-accent">{{ $s['confirmed'] }}</text></g>
