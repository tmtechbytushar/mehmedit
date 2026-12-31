{{-- A five-second ad that lasts exactly five seconds. --}}
<g class="rain">@for ($i = 0; $i < 44; $i++)<path d="M{{ ($i * 97) % 1300 - 280 }} {{ ($i * 53) % 400 - 400 }}l-8 30M{{ ($i * 97) % 1300 - 280 }} {{ ($i * 53) % 400 }}l-8 30" class="s-rain"/>@endfor</g>
<rect x="-300" y="300" width="1400" height="100" class="f-puddle"/><ellipse cx="456" cy="312" rx="150" ry="9" class="f-ripple"/>
<g class="rise d1"><text x="40" y="96" font-size="45" class="t-white t-bold">{{ $s['hook'][0] }}</text></g>
<g class="rise d6"><text x="40" y="152" font-size="45" class="t-mint t-bold">{{ $s['hook'][1] }}</text></g>
<g class="walk"><g class="step"><use href="#g-shoe" x="0" y="0" width="264" height="140" class="c-warm"/></g></g>
<g class="splash"><path d="M300 300q-10-34-34-40M316 300q-2-30-14-52M560 300q4-32 26-46M576 300q12-26 36-30" class="s-mint"/></g>
<g><circle cx="664" cy="48" r="28" class="s-in"/><g class="turn"><circle cx="664" cy="48" r="28" pathLength="1" class="s-mint ring"/></g>
    @foreach ($s['digits'] as $i => $digit)<text x="664" y="58" text-anchor="middle" font-size="29" class="t-white t-bold digit n{{ $i }}">{{ $digit }}</text>@endforeach
</g>
<g class="pop d11"><g class="press d15"><rect x="40" y="188" width="186" height="56" rx="6" class="f-mint"/><text x="133" y="225" text-anchor="middle" font-size="25" class="t-dark t-bold">{{ $s['buy'] }}</text></g></g>
<text x="40" y="336" font-size="18" class="t-mint">{{ $s['ad'] }}</text><path d="M40 354h640" class="s-in"/><rect x="40" y="352" width="640" height="5" class="f-mint playhead"/>
