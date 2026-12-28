<!DOCTYPE html>
<html lang="en" class="bg-ink-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('portfolio.profile.name') . ' — ' . config('portfolio.profile.title') }}</title>
    <meta name="description" content="{{ config('portfolio.profile.summary') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink-950 font-sans text-slate-200 antialiased">

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-200 focus:rounded-md focus:bg-signal-400 focus:px-4 focus:py-2 focus:text-ink-950 focus:font-mono focus:text-sm">
        Skip to content
    </a>

    <x-site-header />

    <main id="main">
        {{ $slot }}
    </main>

    <x-site-footer />

    <x-lightbox />
    <x-video-modal />

</body>
</html>
