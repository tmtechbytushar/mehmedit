{{-- The shop is shut at night, the inbox is not. --}}
<path d="M104 30a34 34 0 1 0 40 46 29 29 0 0 1-40-46z" class="f-mint rise"/>
<g class="stars"><circle cx="196" cy="42" r="3"/><circle cx="246" cy="88" r="2.500"/><circle cx="44" cy="112" r="2.500"/><circle cx="284" cy="36" r="2"/><circle cx="26" cy="40" r="2"/></g>
<rect x="-300" y="350" width="1400" height="400" class="f-deep"/>
<rect x="38" y="186" width="256" height="164" class="f-deep"/>
<rect x="60" y="222" width="138" height="128" class="f-bottle"/><g class="shutter"><rect x="60" y="222" width="138" height="128" class="f-steel"/><path d="M60 238h138M60 254h138M60 270h138M60 286h138M60 302h138M60 318h138M60 334h138" class="s-deep"/></g>
<rect x="216" y="222" width="58" height="72" class="f-bottle"/><path d="M245 222v72M216 258h58" class="s-deep"/>
<path d="M26 186l18-46h244l18 46z" class="f-mint"/><path d="M82 140l-9 46h47l4-46zM166 140v46h47l-5-46zM250 140l10 46h46l-18-46z" class="f-white"/>
<path d="M26 186a23 17 0 0 0 47 0 23 17 0 0 0 47 0z" class="f-mint"/><path d="M73 186a23 17 0 0 0 47 0zM166 186a23 17 0 0 0 47 0zM260 186a23 17 0 0 0 46 0z" class="f-white"/><path d="M120 186a23 17 0 0 0 46 0zM213 186a23 17 0 0 0 47 0z" class="f-mint"/>
<g class="swing"><path d="m108 262 21-16 21 16" class="s-dark"/><rect x="88" y="262" width="82" height="38" rx="4" class="f-white"/><text x="129" y="290" text-anchor="middle" font-size="23" class="t-dark t-bold">{{ $s['closed'] }}</text></g>
<g class="lift"><rect x="350" y="16" width="338" height="352" rx="18" class="f-chat"/></g><path d="M350 72h338" class="s-in thin"/>
<circle cx="382" cy="44" r="16" class="f-mint"/><path d="M374 45h16M374 39h16M374 51h9" class="s-dark"/><text x="408" y="42" font-size="19" class="t-white t-bold">{{ $s['page'] }}</text><circle cx="413" cy="56" r="4" class="f-mint blip"/><text x="423" y="62" font-size="15" class="t-mint">{{ $s['assistant'] }}</text><text x="670" y="50" text-anchor="end" font-size="17" class="t-mint">{{ $s['night'] }}</text>
<g class="rise d4"><path d="M368 88h162a18 18 0 0 1 18 18v10a18 18 0 0 1-18 18H372a4 4 0 0 1-4-4z" class="f-in"/><text x="386" y="119" font-size="22" class="t-white">{{ $s['ask'] }}</text></g>
<g class="dots typing"><rect x="598" y="144" width="74" height="38" rx="18" class="f-white"/><circle cx="619" cy="163" r="4.500"/><circle cx="635" cy="163" r="4.500"/><circle cx="651" cy="163" r="4.500"/></g>
<g class="rise d8"><path d="M414 142h240a18 18 0 0 1 18 18v24a4 4 0 0 1-4 4H414a18 18 0 0 1-18-18v-10a18 18 0 0 1 18-18z" class="f-white"/><text x="414" y="173" font-size="22" class="t-dark">{{ $s['reply'] }}</text></g>
<g class="rise d10"><path d="M368 196h180a18 18 0 0 1 18 18v10a18 18 0 0 1-18 18H372a4 4 0 0 1-4-4z" class="f-in"/><text x="386" y="227" font-size="22" class="t-white">{{ $s['want'] }}</text></g>
<g class="rise d12"><rect x="368" y="252" width="304" height="102" rx="12" class="f-white"/><rect x="368" y="252" width="7" height="102" rx="3" class="f-warm"/><use href="#g-tee" x="388" y="268" width="68" height="68" class="c-warm"/><text x="474" y="284" font-size="22" class="t-dark t-bold">{{ $s['order'] }}</text>
    @foreach ($s['fields'] as $i => $field)
        <path d="m{{ [474, 566, 474][$i] }} {{ [307, 307, 333][$i] }} 5 5 9-11" class="s-bottle draw d{{ 13 + $i }}"/><text x="{{ [494, 586, 494][$i] }}" y="{{ [313, 313, 339][$i] }}" font-size="18" class="t-dark">{{ $field }}</text>
    @endforeach
</g>
