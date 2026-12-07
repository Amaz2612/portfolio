{{--
    Hoofdlayout voor alle publieke pagina's.
    Gebruik: <x-layouts.app title="..." description="..."> ... </x-layouts.app>
--}}
@props([
    'title' => null,
    'description' => __('site.meta.description'),
])

@php
    // Paginatitel: "Pagina | Zakaria" of alleen de sitenaam op de homepage.
    $fullTitle = $title ? $title.' | '.config('portfolio.name') : config('app.name');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">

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
