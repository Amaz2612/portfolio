<section id="over-mij" class="section section--alt" aria-labelledby="about-title">
    <div class="container about">
        <header class="section__header about__header" data-reveal>
            <span class="section__eyebrow">{{ __('site.about.eyebrow') }}</span>
            <h2 id="about-title">{{ __('site.about.title') }}</h2>
        </header>

        <div class="about__text" data-reveal>
            @foreach (__('site.about.text') as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        {{-- Feitenlijst als description list: label + waarde horen semantisch bij elkaar. --}}
        <dl class="about__facts">
            @foreach (__('site.about.facts') as $fact)
                <div class="about__fact" data-reveal>
                    <dt>{{ $fact['label'] }}</dt>
                    <dd>{{ $fact['value'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
