{{-- A lesson, four steps, and the students who reached the top. --}}
<g class="rise">
    <rect x="36" y="70" width="248" height="164" rx="14" class="f-dark lift"/><rect x="44" y="78" width="232" height="148" rx="8" class="f-bottle"/>
    <text x="62" y="116" font-size="24" class="t-white t-bold">{{ $s['course'][0] }}</text><text x="62" y="140" font-size="16" class="t-mint">{{ $s['sites'][2]['title'] }}</text>
    <rect x="62" y="204" width="196" height="6" rx="3" class="f-in"/><rect x="62" y="204" width="124" height="6" rx="3" class="f-mint wipe d3"/>
    <rect x="154" y="234" width="12" height="92" class="f-steel"/><rect x="112" y="322" width="96" height="10" rx="5" class="f-steel"/>
</g>
<g class="pop d1"><circle cx="230" cy="166" r="24" class="f-mint"/><path d="M223 154v24l19-12z" class="f-deep"/></g>
@foreach (array_slice($s['sites'][2]['items'], 0, 4) as $i => $class)
    @php([$x, $h] = [310 + $i * 94, 56 + $i * 40])
    <g class="rise d{{ 3 + $i }}"><rect x="{{ $x }}" y="{{ 332 - $h }}" width="88" height="{{ $h }}" rx="8" class="f-unit"/><rect x="{{ $x + 8 }}" y="{{ 338 - $h }}" width="72" height="4" rx="2" class="f-mint"/></g>
    <g class="pop d{{ 7 + $i * 2 }}"><circle cx="{{ $x + 18 }}" cy="{{ 364 - $h }}" r="9" class="f-mint"/><path d="M{{ $x + 14 }} {{ 364 - $h }}l3 4 6-7" class="s-deep"/><text x="{{ $x + 32 }}" y="{{ 370 - $h }}" font-size="16" class="t-white">{{ $class }}</text></g>
    <g class="pop d{{ $i === 3 ? 13 : 14 + $i }}">
        <path d="M{{ $x + 24 }} {{ 332 - $h }}v-26q0-20 20-20t20 20v26z" class="{{ ['f-mint', 'f-white', 'f-steel', 'f-warm'][$i] }}"/><circle cx="{{ $x + 44 }}" cy="{{ 270 - $h }}" r="15" fill="{{ ['#c98d62', '#a86b45', '#8e5a3a', '#b97a50'][$i] }}"/>
        <path d="M{{ $x + 20 }} {{ 256 - $h }}l24-10 24 10-24 10z" class="f-deep"/><path d="M{{ $x + 68 }} {{ 256 - $h }}v14" stroke="#e2a354" class="s-warm"/>
    </g>
@endforeach
<g class="rise d15"><rect x="330" y="20" width="236" height="44" rx="22" class="f-warm"/><text x="448" y="50" font-size="22" text-anchor="middle" class="t-dark t-bold">{{ $s['course'][1] }}</text></g>
