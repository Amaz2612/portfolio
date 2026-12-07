@use('App\Enums\ProjectStatus')

@php
    // Filteropties: null = alles. Elke optie is een gewone link, zodat de filter
    // ook zonder JavaScript werkt (resources/js/modules/project-filter.js voorkomt het herladen).
    $filters = [
        ['status' => null, 'label' => __('site.projects.filter.all'), 'count' => $projects->count()],
        ...collect(ProjectStatus::cases())->map(fn (ProjectStatus $status) => [
            'status' => $status,
            'label' => $status->label(),
            'count' => $projects->where('status', $status)->count(),
        ]),
    ];
    $visibleCount = $projectFilter ? $projects->where('status', $projectFilter)->count() : $projects->count();
@endphp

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
            <nav class="project-filter" aria-label="{{ __('site.projects.filter.label') }}" data-project-filter>
                <ul class="project-filter__list" role="list">
                    @foreach ($filters as $filter)
                        <li>
                            <a
                                href="{{ route('home', $filter['status'] ? ['status' => $filter['status']->value] : []) }}#projecten"
                                class="project-filter__button"
                                data-filter="{{ $filter['status']?->value ?? 'alles' }}"@if ($projectFilter === $filter['status']) aria-current="true"@endif
                            >
                                {{ $filter['label'] }}
                                <span class="project-filter__count">{{ $filter['count'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="card-grid" data-project-list>
                @foreach ($projects as $project)
                    <x-project-card :project="$project" :hidden="$projectFilter && $project->status !== $projectFilter" />
                @endforeach
            </div>

            <p class="text-muted" data-project-empty @if ($visibleCount > 0) hidden @endif>
                {{ __('site.projects.filter.empty') }}
            </p>
        @endif
    </div>
</section>
