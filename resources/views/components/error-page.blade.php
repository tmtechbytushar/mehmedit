@props(['code'])
@php if (request()->is('en', 'en/*')) app()->setLocale('en'); @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <title>{{ __("site.errors.$code")[0] }} | mehmedit</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite('resources/css/app.css')
</head>
<body class="error-body">
    <a class="logo-link" href="/" aria-label="mehmedit"><x-logo /></a>
    <main><h1>{{ __("site.errors.$code")[0] }}</h1><p>{{ __("site.errors.$code")[1] }}</p><a class="button" href="{{ lroute('home') }}">{{ __('site.errors.home') }}</a></main>
</body>
</html>
