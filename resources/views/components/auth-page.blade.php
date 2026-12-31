@props(['heading', 'intro' => null])
<x-layout :title="$heading" :index="false">
    <div class="wrap narrow-page">
        <h1>{{ $heading }}</h1>
        @if ($intro)<p class="muted">{{ $intro }}</p>@endif
        <x-flash />
        {{ $slot }}
    </div>
</x-layout>
