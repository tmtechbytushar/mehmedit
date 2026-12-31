{{-- AI writes one article; copies land on both blogs. --}}
<g class="lift rise"><rect x="34" y="20" width="330" height="344" rx="8" class="f-bg"/></g>
<g class="pop d1"><rect x="54" y="36" width="176" height="34" rx="17" class="f-panel"/><path d="M72 45l2.500 5.500L80 53l-5.500 2.500L72 61l-2.500-5.500L64 53l5.500-2.500z" class="f-accent blip"/><text x="88" y="59" font-size="17" class="t-ink">{{ $s['topic'] }}</text></g>
<g class="wipe d2"><text x="54" y="106" font-size="27" class="t-ink t-bold">{{ $s['post'][0] }}</text></g><g class="wipe d4"><text x="54" y="138" font-size="27" class="t-ink t-bold">{{ $s['post'][1] }}</text></g>
<rect x="54" y="154" width="290" height="110" rx="5" class="f-bottle wipe d6"/><use href="#g-plant" x="135" y="162" width="128" height="98" class="c-mint pop d8"/>
@foreach ([290, 270, 284, 190] as $i => $width)
    <rect x="54" y="{{ 280 + $i * 18 }}" width="{{ $width }}" height="8" rx="4" class="f-quiet faint wipe quick d{{ 7 + $i }}"/>
@endforeach
<path d="M364 150C410 150 392 98 440 98" pathLength="1" class="s-accent draw d11"/><path d="M364 236C410 236 392 284 440 284" pathLength="1" class="s-accent draw d11"/>
@foreach (['Blogger' => 20, 'WordPress' => 206] as $name => $y)
    <g class="lift rise"><rect x="440" y="{{ $y }}" width="246" height="158" rx="8" class="f-bg"/></g><path d="M440 {{ $y + 38 }}h246" class="s-line"/><circle cx="460" cy="{{ $y + 19 }}" r="8" class="{{ $loop->first ? 'f-warm' : 'f-accent' }}"/><text x="476" y="{{ $y + 26 }}" font-size="20" class="t-ink t-bold" translate="no">{{ $name }}</text>
    <g class="land d13"><rect x="454" y="{{ $y + 50 }}" width="84" height="64" rx="4" class="f-bottle"/><use href="#g-plant" x="466" y="{{ $y + 55 }}" width="60" height="54" class="c-mint"/><text x="550" y="{{ $y + 68 }}" font-size="16" class="t-ink t-bold">{{ $s['post'][0] }}</text><text x="550" y="{{ $y + 88 }}" font-size="16" class="t-ink t-bold">{{ $s['post'][1] }}</text><rect x="550" y="{{ $y + 101 }}" width="110" height="6" rx="3" class="f-line"/></g>
    <g class="pop d{{ $loop->first ? 14 : 15 }}"><rect x="454" y="{{ $y + 122 }}" width="112" height="28" rx="14" class="f-accent"/><path d="m466 {{ $y + 136 }} 5 5 9-10" class="s-on"/><text x="488" y="{{ $y + 142 }}" font-size="17" class="t-on t-bold">{{ $s['published'] }}</text></g>
@endforeach
