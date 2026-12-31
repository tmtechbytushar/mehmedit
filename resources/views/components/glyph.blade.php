@props(['name'])
<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('search')<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.500 4.500"/>@break
        @case('theme')<circle cx="12" cy="12" r="8"/><path d="M12 4v16a8 8 0 0 0 0-16z" fill="currentColor"/>@break
        @case('menu')<path d="M4 8h16M4 16h16"/>@break
        @case('close')<path d="m6 6 12 12M18 6 6 18"/>@break
        @case('out')<path d="M8 16 17 7M9 7h8v8"/>@break
        @case('pause')<path d="M9 6v12M15 6v12"/>@break
        @case('play')<path d="M8 5.500v13l10-6.500z"/>@break
    @endswitch
</svg>
