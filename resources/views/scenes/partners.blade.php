{{-- Company names as plain text; their logos belong to them. --}}
@php($step = 344 / max(count($partners), 1))
<g class="rise"><text x="262" y="206" text-anchor="end" font-size="46" class="t-white t-wide" translate="no">mehmedit</text></g><rect x="270" y="164" width="6" height="52" class="f-mint"/>
@foreach ($partners as $i => $name)
    @php($y = round(20 + $step * ($i + .5)))
    <path d="M288 190C356 190 330 {{ $y }} 398 {{ $y }}" class="s-in thin"/><path d="M288 190C356 190 330 {{ $y }} 398 {{ $y }}" pathLength="1" class="s-mint draw d{{ 1 + $i * 2 }}"/>
    <circle cx="404" cy="{{ $y }}" r="7" class="f-mint pop d{{ 2 + $i * 2 }}"/>
    <g class="slide d{{ 2 + $i * 2 }}"><text x="428" y="{{ $y + 16 }}" font-size="{{ count($partners) > 5 ? 38 : 46 }}" class="t-white partner p{{ $i }}" translate="no">{{ $name }}</text></g>
@endforeach
