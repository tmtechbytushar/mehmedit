{{-- Server, domain, lock and backup, connected and kept in order. --}}
<g class="lift rise"><rect x="34" y="24" width="222" height="262" rx="10" class="f-rack"/></g>
@for ($i = 0; $i < 4; $i++)
    <g class="slide d{{ 1 + $i }}"><rect x="50" y="{{ 40 + $i * 59 }}" width="190" height="49" rx="5" class="f-unit"/><circle cx="70" cy="{{ 64 + $i * 59 }}" r="6" class="led n{{ $i }}"/><circle cx="88" cy="{{ 64 + $i * 59 }}" r="4" class="f-in"/><path d="M112 {{ 57 + $i * 59 }}h72M112 {{ 71 + $i * 59 }}h110" class="s-in"/><rect x="200" y="{{ 53 + $i * 59 }}" width="24" height="8" rx="2" class="f-mint load n{{ $i }}"/></g>
@endfor
<path d="M256 155h46v-85h46" class="s-in"/><path d="M256 155h46v-85h46" pathLength="1" class="s-mint draw d4"/><circle r="6" class="f-white packet"/>
<g class="lift rise d3"><rect x="348" y="24" width="340" height="262" rx="10" class="f-white"/></g>
<g class="rise d4"><rect x="364" y="40" width="308" height="44" rx="22" class="f-paper"/></g>
<g class="slide d5"><text x="412" y="70" font-size="23" class="t-dark t-bold" translate="no">yourshop.com</text></g>
<g class="pop d6"><path d="M383 60v-6a7 7 0 0 1 14 0v6" class="s-bottle shackle"/><rect x="379" y="59" width="22" height="16" rx="3" class="f-bottle"/></g>
<rect x="364" y="96" width="308" height="86" rx="5" class="f-bottle wipe d8"/><g class="rise d9"><text x="382" y="132" font-size="22" class="t-white t-bold">{{ $s['sale'][0] }}</text><text x="382" y="160" font-size="22" class="t-mint t-bold">{{ $s['sale'][1] }}</text><use href="#g-tee" x="578" y="102" width="74" height="74" class="c-mint"/></g>
@foreach ([['g-shoe', 'c-warm'], ['g-bag', 'c-green'], ['g-tee', 'c-warm']] as $i => [$item, $tone])
    <g class="rise d{{ 10 + $i }}"><rect x="{{ 364 + $i * 106 }}" y="194" width="96" height="78" rx="5" class="f-paper"/><use href="#{{ $item }}" x="{{ 384 + $i * 106 }}" y="204" width="56" height="58" class="{{ $tone }}"/></g>
@endforeach
@foreach ($s['care'] as $i => $item)
    <g class="pop d{{ 6 + $i * 4 }}"><rect x="{{ 34 + $i * 222 }}" y="308" width="210" height="54" rx="8" class="f-in"/><circle cx="{{ 64 + $i * 222 }}" cy="335" r="14" class="f-mint"/><path d="m{{ 57 + $i * 222 }} 335 5 6 10-11" class="s-dark draw d{{ 7 + $i * 4 }}"/><text x="{{ 90 + $i * 222 }}" y="343" font-size="23" class="t-white t-bold">{{ $item }}</text></g>
@endforeach
