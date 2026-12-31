{{-- A taka coin pays on the phone; the subscriptions stand around it. --}}
<g class="rise">
    <rect x="288" y="66" width="144" height="286" rx="22" class="f-dark lift"/><rect x="295" y="73" width="130" height="272" rx="16" class="f-white"/>
    <path d="M295 89q0-16 16-16h98q16 0 16 16v44H295z" class="f-bottle"/><text x="360" y="112" font-size="14" text-anchor="middle" class="t-white t-bold">{{ $s['subs']['title'] }}</text>
    @foreach (array_slice($s['products'], 0, 4) as $i => $product)
        <rect x="303" y="{{ 143 + $i * 37 }}" width="114" height="31" rx="8" class="f-paper"/><circle cx="319" cy="{{ 158.5 + $i * 37 }}" r="8" fill="{{ ['#1fa583', '#d9795a', '#5b6df0', '#2a3033'][$i] }}"/><text x="334" y="{{ 163 + $i * 37 }}" font-size="13" class="t-ink t-bold">{{ $product }}</text>
    @endforeach
</g>
<g class="pop d5"><rect x="303" y="299" width="114" height="34" rx="17" class="f-accent"/><path d="M322 316l5 6 9-11" class="s-mint"/><text x="368" y="321" font-size="15" text-anchor="middle" class="t-white t-bold">{{ $s['paid'] }}</text></g>
@php($signs = ['M4 3h16q2 0 2 2v10q0 2-2 2h-9l-5 4v-4H4q-2 0-2-2V5q0-2 2-2z', 'M3 21l1.500-6L16 3.500q1-1 2 0L20.500 6q1 1 0 2L9 19.500z', 'M12 1q1.500 9.500 11 11-9.500 1.500-11 11-1.500-9.500-11-11 9.500-1.500 11-11z', 'M2 9h3v6H2zM7 5h3v14H7zM12 2h3v20h-3zM17 7h3v10h-3z', 'M7 6h10q5 0 6 7 .5 6-2.500 6-2 0-4-4h-9q-2 4-4 4-3 0-2.500-6 1-7 6-7z', 'M6 3v18l15-9z', 'M5 8h14l1.500 13h-17zM8 10V7q0-4 4-4t4 4v3h-2V7q0-2-2-2t-2 2v3z'])
@foreach ($s['products'] as $i => $product)
    @php([$x, $y, $w, $h] = $i < 4 ? [20 + ($i % 2) * 130, 106 + intdiv($i, 2) * 112, 120, 98] : [450 + ($i - 4) * 86, 122, 78, 178])
    <g class="pop d{{ 7 + $i }}">
        <rect x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" rx="12" fill="{{ ['#178a6c', '#cf6c4b', '#5b6df0', '#22282b', '#235f88', '#148565', '#e4e9e6'][$i] }}"/>
        @if ($i > 3)<path d="M{{ $x }} {{ $y + 24 }}h{{ $w }}v9h-{{ $w }}z" class="f-warm"/>@endif
        <path transform="translate({{ $i < 4 ? $x + 14 : $x + $w / 2 - 20 }} {{ $i < 4 ? $y + 16 : $y + 60 }}) scale({{ $i < 4 ? 1.25 : 1.67 }})" d="{{ $signs[$i] }}" fill="{{ $i === 6 ? '#1d7a5a' : '#fff' }}"/>
        <text x="{{ $i < 4 ? $x + 14 : $x + $w / 2 }}" y="{{ $y + $h - 18 }}" font-size="{{ $i < 4 ? 18 : 13 }}" @if ($i > 3) text-anchor="middle" @endif class="{{ $i === 6 ? 't-dark' : 't-white' }} t-bold">{{ $product }}</text>
    </g>
@endforeach
<g class="pop d3"><circle cx="440" cy="92" r="30" class="f-warm"/><circle cx="440" cy="92" r="23" fill="#f3c67d"/><text x="440" y="104" font-size="32" text-anchor="middle" class="t-dark t-bold">৳</text></g>
<g class="rise d15"><rect x="244" y="12" width="232" height="40" rx="20" class="f-warm"/><text x="360" y="39" font-size="19" text-anchor="middle" class="t-dark t-bold">{{ $s['subs']['banner'] }}</text></g>
