<section id="skills" class="section" aria-labelledby="skills-title">
    <div class="container">
        <header class="section__header" data-reveal>
            <span class="section__eyebrow">{{ __('site.skills.eyebrow') }}</span>
            <h2 id="skills-title">{{ __('site.skills.title') }}</h2>
            <p class="section__intro">{{ __('site.skills.intro') }}</p>
        </header>

        @php
            // Skills die een eigen icoon krijgen (naam => icoon in <x-icon>).
            $skillIcons = ['Git' => 'git', 'GitHub' => 'github'];
        @endphp

        <div class="skills">
            @foreach (__('site.skills.groups') as $group)
                <div class="skill-group" data-reveal>
                    <h3 class="skill-group__title">{{ $group['name'] }}</h3>
                    <ul class="badge-list" role="list">
                        @foreach ($group['items'] as $skill)
                            <li class="badge">
                                @isset($skillIcons[$skill])
                                    <x-icon :name="$skillIcons[$skill]" />
                                @endisset
                                {{ $skill }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>
