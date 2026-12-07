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

            <h3 class="about__subtitle">{{ __('site.about.personal_skills_title') }}</h3>
            <ul class="badge-list" role="list">
                @foreach (__('site.about.personal_skills') as $skill)
                    <li class="badge">{{ $skill }}</li>
                @endforeach
            </ul>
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

        {{-- Opleiding en werkervaring als tijdlijn, meest recent bovenaan. --}}
        <div class="about__timelines">
            @foreach (['education', 'experience'] as $timeline)
                <div class="about__timeline" data-reveal>
                    <h3 class="about__subtitle">{{ __("site.about.{$timeline}.title") }}</h3>
                    <ol class="timeline" role="list">
                        @foreach (__("site.about.{$timeline}.items") as $item)
                            <li class="timeline__item">
                                <p class="timeline__period">{{ $item['period'] }}</p>
                                <h4 class="timeline__title">{{ $item['title'] }} <span class="timeline__place">– {{ $item['place'] }}</span></h4>
                                @isset($item['text'])
                                    <p class="timeline__text">{{ $item['text'] }}</p>
                                @endisset
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
        </div>
    </div>
</section>
