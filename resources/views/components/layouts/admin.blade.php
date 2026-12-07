{{-- Layout voor het beheer. Gebruikt dezelfde CSS als de site, plus admin.css. --}}
@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | {{ __('admin.title') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin">
    <a class="skip-link" href="#main">{{ __('site.skip_link') }}</a>

    @auth
        <header class="admin-header">
            <div class="container admin-header__inner">
                <a href="{{ route('admin.dashboard') }}" class="site-header__logo">
                    {{ __('admin.title') }}<span class="accent">.</span>
                </a>

                <nav aria-label="{{ __('admin.title') }}">
                    <ul class="admin-nav" role="list">
                        <li>
                            <a href="{{ route('admin.projects.index') }}" @class(['admin-nav__link', 'is-active' => request()->routeIs('admin.projects.*')]) @if (request()->routeIs('admin.projects.*')) aria-current="page" @endif>
                                {{ __('admin.nav.projects') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.messages.index') }}" @class(['admin-nav__link', 'is-active' => request()->routeIs('admin.messages.*')]) @if (request()->routeIs('admin.messages.*')) aria-current="page" @endif>
                                {{ __('admin.nav.messages') }}
                                @if ($unread = \App\Models\ContactMessage::unread()->count())
                                    <span class="count-badge">{{ $unread }}<span class="visually-hidden"> {{ __('admin.messages.unread') }}</span></span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.cv.edit') }}" @class(['admin-nav__link', 'is-active' => request()->routeIs('admin.cv.*')]) @if (request()->routeIs('admin.cv.*')) aria-current="page" @endif>
                                {{ __('admin.nav.cv') }}
                            </a>
                        </li>
                        <li><a href="{{ route('home') }}" class="admin-nav__link">{{ __('admin.nav.view_site') }}</a></li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="admin-nav__link admin-nav__button">{{ __('admin.nav.logout') }}</button>
                            </form>
                        </li>
                    </ul>
                </nav>

                @include('partials.theme-toggle')
            </div>
        </header>
    @endauth

    <main id="main" tabindex="-1" class="admin-main">
        <div class="container">
            @if (session('status'))
                <p class="alert alert--success" role="status">{{ session('status') }}</p>
            @endif

            {{ $slot }}
        </div>
    </main>
</body>
</html>
