<section id="projecten" class="section section--alt" aria-labelledby="projects-title">
    <div class="container">
        <header class="section__header" data-reveal>
            <span class="section__eyebrow">{{ __('site.projects.eyebrow') }}</span>
            <h2 id="projects-title">{{ __('site.projects.title') }}</h2>
            <p class="section__intro">{{ __('site.projects.intro') }}</p>
        </header>

        @if ($projects->isEmpty())
            <p class="text-muted">{{ __('site.projects.empty') }}</p>
        @else
            <div class="card-grid">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        @endif
    </div>
</section>
