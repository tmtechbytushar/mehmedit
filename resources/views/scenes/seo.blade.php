{{-- A search is typed; every fix on the page lifts it, from fifth place to first. --}}
<g class="lift rise"><rect x="70" y="12" width="618" height="54" rx="27" class="f-bg"/></g><circle cx="102" cy="37" r="9" class="s-accent"/><path d="m109 44 8 8" class="s-accent"/>
<g class="wipe typed"><text x="134" y="47" font-size="24" class="t-ink">{{ $s['query'] }}</text></g>
@foreach (array_reverse($s['digits']) as $i => $digit)
    <text x="42" y="{{ 117 + $i * 60 }}" text-anchor="middle" font-size="{{ $i ? 24 : 34 }}" class="{{ $i ? 't-soft' : 't-mint t-bold' }}">{{ $digit }}</text>
@endforeach
@foreach ($s['others'] as $i => $title)
    <g class="fall f{{ $i }}"><rect x="70" y="{{ 142 + $i * 60 }}" width="618" height="52" rx="6" class="f-dim"/><circle cx="96" cy="{{ 168 + $i * 60 }}" r="11" class="f-line"/><text x="120" y="{{ 165 + $i * 60 }}" font-size="18" class="t-muted">{{ $title }}</text><rect x="120" y="{{ 175 + $i * 60 }}" width="{{ [400, 330, 440, 280][$i] }}" height="6" rx="3" class="f-line"/></g>
@endforeach
<g class="climb"><g class="lift"><rect x="70" y="78" width="618" height="58" rx="7" class="f-bg"/><rect x="70" y="78" width="7" height="58" rx="3" class="f-warm"/></g><rect x="88" y="86" width="42" height="42" rx="6" class="f-bottle"/><use href="#g-chair" x="94" y="90" width="30" height="34" class="c-mint"/><text x="142" y="105" font-size="22" class="t-accent t-bold">{{ $s['result'] }}</text><text x="142" y="125" font-size="14" class="t-muted" translate="no">yourshop.com</text>
    @foreach ($s['fixes'] as $i => $fix)
        <g><rect x="{{ 356 + $i * 108 }}" y="92" width="100" height="30" rx="15" class="f-panel"/><circle cx="{{ 372 + $i * 108 }}" cy="107" r="8" class="s-line"/><text x="{{ 386 + $i * 108 }}" y="113" font-size="16" class="t-ink">{{ $fix }}</text></g><g class="pop d{{ [6, 9, 11][$i] }}"><circle cx="{{ 372 + $i * 108 }}" cy="107" r="9" class="f-accent"/><path d="m{{ 367.5 + $i * 108 }} 107 3.500 4 6-7" class="s-on thin"/></g>
    @endforeach
</g>
