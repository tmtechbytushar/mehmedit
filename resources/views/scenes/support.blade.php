{{-- The line jams, gets repaired, and runs again. --}}
<g class="belt">@for ($i = 0; $i < 20; $i++)<g><rect x="{{ -760 + $i * 100 }}" y="226" width="66" height="60" rx="5" class="{{ $i % 2 ? 'f-warm' : 'f-mint' }}"/><rect x="{{ -735 + $i * 100 }}" y="226" width="16" height="24" class="f-tape"/><path d="M{{ -750 + $i * 100 }} 274h18" class="s-tape"/></g>@endfor</g>
<rect x="-400" y="286" width="1600" height="16" rx="3" class="f-ink"/>
@for ($i = 0; $i < 18; $i++)<g><circle cx="{{ -330 + $i * 80 }}" cy="324" r="17" class="f-bg s-ink"/><g class="gear"><circle cx="{{ -330 + $i * 80 }}" cy="324" r="13" class="f-clear"/><path d="M{{ -330 + $i * 80 }} 313v22M{{ -341 + $i * 80 }} 324h22" class="s-ink"/></g></g>@endfor
<g class="lift shake"><rect x="206" y="44" width="308" height="242" rx="14" class="f-bottle"/></g>
<g class="shake"><rect x="226" y="206" width="268" height="80" class="f-deep"/><rect x="226" y="62" width="268" height="44" rx="6" class="f-deep"/>
    <circle cx="250" cy="84" r="8" class="lamp"/><text x="272" y="92" font-size="22" class="t-mint t-bold runs-before">{{ $s['works'] }}</text><text x="272" y="92" font-size="22" class="t-alert t-bold jam">{{ $s['stuck'] }}</text><text x="272" y="92" font-size="22" class="t-mint t-bold runs">{{ $s['running'] }}</text>
    <path d="M400 84h16l6-12 10 24 8-18 5 6h32" class="s-mint pulse"/></g>
<g class="gear"><circle cx="312" cy="158" r="34" class="s-gear"/><circle cx="312" cy="158" r="27" class="f-mint"/><circle cx="312" cy="158" r="10" class="f-bottle"/></g>
<g class="gear back"><circle cx="390" cy="158" r="34" class="s-gear"/><circle cx="390" cy="158" r="27" class="f-mint"/><circle cx="390" cy="158" r="10" class="f-bottle"/></g>
<g class="lift wrench"><path d="M432 78a28 28 0 0 0-38 36l-5 5 17 17 5-5 78 78a14 14 0 0 0 20-20l-78-78a28 28 0 0 0 1-33l-15 15-14-3-3-14z" class="f-white s-dark"/></g>
