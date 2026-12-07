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

        {{-- Decoratief codeblok: puur visueel, daarom verborgen voor screenreaders. --}}
        <div class="hero__code" aria-hidden="true">
            <div class="code-window">
                <div class="code-window__bar">
                    <span></span><span></span><span></span>
                    <span class="code-window__file">Student.php</span>
                </div>
<pre class="code-window__body"><code><span class="tok-var">$zakaria</span> = <span class="tok-kw">new</span> <span class="tok-class">Student</span>(
    opleiding: <span class="tok-str">'Software Development'</span>,
    niveau: <span class="tok-str">'mbo 4'</span>,
    stack: [<span class="tok-str">'Laravel'</span>, <span class="tok-str">'PHP'</span>, <span class="tok-str">'JS'</span>],
);

<span class="tok-var">$zakaria</span>-><span class="tok-fn">zoekStage</span>(); <span class="tok-comment">// 👋</span></code></pre>
            </div>
        </div>
    </div>
</section>
