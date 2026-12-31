{{-- Four kinds of site: each opens large, then takes its place in the set. The app comes last, on a phone in front of them. --}}
@foreach (array_slice($s['sites'], 0, 4) as $k => $site)
    <g transform="translate({{ [30, 372][$k % 2] }} {{ [14, 200][intdiv($k, 2)] }})"><g class="site k{{ $k }}">
        <rect width="318" height="170" rx="8" class="f-bg"/><path d="M0 25h318" class="s-line"/><circle cx="14" cy="13" r="3.500" class="f-danger"/><circle cx="25" cy="13" r="3.500" class="f-warm"/><circle cx="36" cy="13" r="3.500" class="f-accent"/><text x="306" y="18" text-anchor="end" font-size="14" class="t-muted">{{ $site['name'] }}</text>
        @switch($k)
            @case(0)
                <rect x="10" y="33" width="298" height="92" rx="4" class="f-bottle"/>
                <g class="rise d1"><text x="24" y="62" font-size="21" class="t-white t-bold">{{ $site['title'] }}</text><text x="24" y="83" font-size="14" class="t-mint">{{ $site['items'][0] }}</text></g>
                <g class="pop d2"><rect x="24" y="93" width="84" height="23" rx="4" class="f-mint"/><text x="66" y="110" text-anchor="middle" font-size="14" class="t-dark t-bold">{{ $site['items'][1] }}</text></g>
                <g class="rise d1"><rect x="206" y="64" width="40" height="61" class="f-steel"/><rect x="246" y="42" width="48" height="83" class="f-mint"/><path d="M214 76h24M214 90h24M214 104h24" class="s-deep"/><path d="M256 56h28M256 70h28M256 84h28M256 98h28" class="s-deep"/><rect x="263" y="108" width="14" height="17" class="f-deep"/></g>
                @for ($i = 0; $i < 3; $i++)<g class="rise d{{ 2 + $i }}"><rect x="{{ 10 + $i * 101 }}" y="133" width="96" height="29" rx="4" class="f-panel"/><circle cx="{{ 26 + $i * 101 }}" cy="147.500" r="7" class="f-accent"/><rect x="{{ 41 + $i * 101 }}" y="141" width="52" height="5" rx="2" class="f-quiet"/><rect x="{{ 41 + $i * 101 }}" y="150" width="34" height="4" rx="2" class="f-line"/></g>@endfor
                @break
            @case(1)
                <text x="12" y="48" font-size="18" class="t-ink t-wide">{{ $site['title'] }}</text><use href="#g-bag" x="280" y="30" width="22" height="22" class="c-accent"/><g class="pop d7"><circle cx="302" cy="34" r="6" class="f-warm"/></g>
                @foreach ([['g-tee', 'c-accent'], ['g-shoe', 'c-warm'], ['g-bag', 'c-accent']] as $i => [$item, $tone])
                    <g class="rise d{{ 5 + $i }}"><rect x="{{ 10 + $i * 101 }}" y="58" width="96" height="104" rx="4" class="f-panel"/><use href="#{{ $item }}" x="{{ 31 + $i * 101 }}" y="63" width="54" height="46" class="{{ $tone }}"/><text x="{{ 58 + $i * 101 }}" y="128" text-anchor="middle" font-size="15" class="t-ink t-bold">{{ $s['prices'][$i] }}</text><g @class(['press d7' => $i === 0])><rect x="{{ 24 + $i * 101 }}" y="136" width="68" height="20" rx="3" class="f-accent"/><text x="{{ 58 + $i * 101 }}" y="151" text-anchor="middle" font-size="13" class="t-on t-bold">{{ $s['shop'] }}</text></g></g>
                @endforeach
                <use href="#g-hand" x="66" y="146" width="20" height="30" class="hand d4"/>
                @break
            @case(2)
                <rect x="10" y="33" width="186" height="102" rx="4" class="f-bottle"/><text x="24" y="60" font-size="18" class="t-white t-bold rise d8">{{ $site['title'] }}</text>
                <g class="pop d8"><circle cx="103" cy="86" r="18" class="f-mint"/><path d="M98 77l14 9-14 9z" class="f-deep"/></g><rect x="20" y="121" width="166" height="5" rx="2" class="f-unit"/><rect x="20" y="121" width="112" height="5" rx="2" class="f-mint wipe d9"/>
                <rect x="10" y="144" width="130" height="6" rx="3" class="f-quiet"/><rect x="10" y="155" width="92" height="5" rx="2" class="f-line"/>
                @for ($i = 0; $i < 4; $i++)<rect x="206" y="{{ 33 + $i * 33 }}" width="102" height="28" rx="4" class="f-panel"/><circle cx="221" cy="{{ 47 + $i * 33 }}" r="7.500" class="s-line"/><text x="236" y="{{ 52 + $i * 33 }}" font-size="14" class="t-ink">{{ $site['items'][$i] }}</text>@if ($i < 3)<g class="pop d{{ 9 + $i }}"><circle cx="221" cy="{{ 47 + $i * 33 }}" r="8" class="f-accent"/><path d="m217.500 {{ 47 + $i * 33 }} 2.500 3 5-6" class="s-on thin"/></g>@endif @endfor
                @break
            @case(3)
                <rect x="10" y="33" width="186" height="129" rx="4" class="f-panel"/>
                <g class="rise d12"><path d="M103 74V42" class="s-ink"/><rect x="104" y="42" width="26" height="16" class="f-accent"/><circle cx="115" cy="50" r="4.500" class="f-danger"/><path d="M26 98l77-30 77 30z" class="f-warm"/><rect x="34" y="98" width="138" height="54" class="f-bottle"/><rect x="92" y="122" width="22" height="30" class="f-mint"/><path d="M48 108h12v12H48zM70 108h12v12H70zM124 108h12v12h-12zM146 108h12v12h-12zM48 130h12v12H48zM70 130h12v12H70zM124 130h12v12h-12zM146 130h12v12h-12z" class="f-mint"/></g><path d="M20 153h166" class="s-ink"/>
                @foreach ($site['items'] as $i => $item)<g class="slide d{{ 12 + $i }}"><rect x="206" y="{{ 33 + $i * 45 }}" width="102" height="39" rx="4" class="f-panel"/><rect x="206" y="{{ 33 + $i * 45 }}" width="4" height="39" class="f-accent"/><text x="219" y="{{ 58 + $i * 45 }}" font-size="15" class="t-ink t-bold">{{ $item }}</text></g>@endforeach
                @break
        @endswitch
    </g></g>
@endforeach
@php($app = $s['sites'][4])
<g class="pop d16"><rect x="281" y="24" width="158" height="336" rx="24" class="f-phone"/><rect x="289" y="32" width="142" height="320" rx="17" class="f-paper"/><path d="M289 116V49a17 17 0 0 1 17-17h108a17 17 0 0 1 17 17v67z" class="f-bottle"/><rect x="338" y="38" width="44" height="11" rx="5.500" class="f-phone"/><text x="360" y="88" text-anchor="middle" font-size="14" class="t-white t-bold">{{ $app['title'] }}</text></g>
@foreach ($app['items'] as $i => $item)
    <g class="pop d17"><rect x="{{ 299 + ($i % 2) * 64 }}" y="{{ 130 + intdiv($i, 2) * 92 }}" width="58" height="82" rx="12" class="f-white"/><rect x="{{ 313 + ($i % 2) * 64 }}" y="{{ 141 + intdiv($i, 2) * 92 }}" width="30" height="30" rx="9" class="{{ ['f-bottle', 'f-mint', 'f-warm', 'f-steel'][$i] }}"/><text x="{{ 328 + ($i % 2) * 64 }}" y="{{ 197 + intdiv($i, 2) * 92 }}" text-anchor="middle" font-size="13" class="t-dark t-bold">{{ $item }}</text></g>
@endforeach
