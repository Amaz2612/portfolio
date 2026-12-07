<section class="hero" aria-labelledby="hero-title">
    <div class="container hero__inner">
        <div class="hero__content">
            <p class="hero__badge">
                <span class="hero__badge-dot" aria-hidden="true"></span>
                {{ __('site.hero.available') }}
            </p>

            <h1 id="hero-title" class="hero__title">
                {{ __('site.hero.greeting') }} <span class="accent">{{ config('portfolio.name') }}</span>.
            </h1>

            <p class="hero__role">{{ __('site.hero.role') }}</p>
            <ul class="hero__details" role="list">
                <li><x-icon name="map-pin" /> {{ __('site.hero.location') }}</li>
                <li><x-icon name="car" /> {{ __('site.hero.license') }}</li>
            </ul>
            <p class="hero__pitch">{{ __('site.hero.pitch') }}</p>

            <div class="hero__actions">
                <a href="#projecten" class="btn btn--primary">
                    {{ __('site.hero.cta_projects') }}
                    <x-icon name="arrow-right" />
                </a>
                <a href="{{ config('portfolio.github.profile_url') }}" class="btn btn--secondary" target="_blank" rel="noopener">
                    <x-icon name="github" />
                    {{ __('site.hero.cta_github') }}
                </a>
                {{-- Cv-knoppen alleen tonen als er een cv is geüpload. --}}
                @if ($cvAvailable)
                    <a href="{{ route('cv.download') }}" class="btn btn--ghost" download>
                        <x-icon name="download" />
                        {{ __('site.hero.cta_cv') }}
                    </a>
                    <a href="{{ route('cv.show') }}" class="btn btn--ghost" target="_blank" rel="noopener">
                        <x-icon name="external" />
                        {{ __('site.hero.cta_cv_view') }}<span class="visually-hidden"> ({{ __('site.new_tab') }})</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- WebP voor moderne browsers, JPG als fallback. Vaste afmetingen voorkomen verspringen tijdens laden. --}}
        <picture class="hero__photo">
            <source srcset="{{ asset('images/profielfoto.webp') }}" type="image/webp">
            <img src="{{ asset('images/profielfoto.jpg') }}" alt="{{ __('site.hero.photo_alt') }}" width="600" height="600" fetchpriority="high">
        </picture>
    </div>
</section>
