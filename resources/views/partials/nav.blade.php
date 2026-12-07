{{-- Sticky navigatie. Op mobiel klapt het menu in achter een hamburgerknop (zie resources/js/modules/nav.js). --}}
@php
    // Op de homepage linken we naar ankers, op andere pagina's terug naar de homepage + anker.
    $base = request()->routeIs('home') ? '' : route('home');
    $links = [
        'about' => '#over-mij',
        'skills' => '#skills',
        'projects' => '#projecten',
        'github' => '#github',
        'contact' => '#contact',
    ];
@endphp

<header class="site-header" data-header>
    <div class="container site-header__inner">
        <a href="{{ route('home') }}" class="site-header__logo" aria-label="{{ config('portfolio.name') }} – {{ __('site.nav.home') }}">
            {{ config('portfolio.name') }}<span class="accent">.</span>
        </a>

        <div class="site-header__actions">
            <nav class="nav" aria-label="{{ __('site.nav.label') }}">
                <button
                    class="nav__toggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="nav-menu"
                    data-nav-toggle
                    data-label-open="{{ __('site.nav.open_menu') }}"
                    data-label-close="{{ __('site.nav.close_menu') }}"
                >
                    <span class="visually-hidden" data-nav-toggle-label>{{ __('site.nav.open_menu') }}</span>
                    <span class="nav__toggle-bar" aria-hidden="true"></span>
                </button>

                <ul class="nav__menu" id="nav-menu" data-nav-menu>
                    @foreach ($links as $key => $anchor)
                        <li><a class="nav__link" href="{{ $base.$anchor }}" data-nav-link>{{ __('site.nav.'.$key) }}</a></li>
                    @endforeach
                </ul>
            </nav>

            @include('partials.theme-toggle')
        </div>
    </div>
</header>
