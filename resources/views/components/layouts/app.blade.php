{{--
    Hoofdlayout voor alle publieke pagina's.
    Gebruik: <x-layouts.app title="..." description="..."> ... </x-layouts.app>
--}}
@props([
    'title' => null,
    'description' => __('site.meta.description'),
    'image' => null,        // absolute URL voor de deelpreview (Open Graph), optioneel
    'type' => 'website',    // og:type, bijv. 'article' voor een projectpagina
])

@php
    // Paginatitel: "Pagina | Zakaria" of alleen de sitenaam op de homepage.
    $fullTitle = $title ? $title.' | '.config('portfolio.name') : config('app.name');
    $canonical = url()->current();

    // Zonder eigen afbeelding (bijv. een screenshot) gebruiken we de profielfoto als deelpreview.
    $ogImage = $image ?? asset('images/profielfoto.jpg');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">

    {{-- Open Graph: zo ziet de link eruit als je hem deelt op LinkedIn, WhatsApp, enz. --}}
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:locale" content="nl_NL">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main">{{ __('site.skip_link') }}</a>

    @include('partials.nav')

    <main id="main" tabindex="-1">
        {{ $slot }}
    </main>

    @include('partials.footer')
</body>
</html>
