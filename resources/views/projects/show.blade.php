<x-layouts.app
    :title="$project->title"
    :description="$project->summary"
    :image="$project->screenshots->first() ? url($project->screenshots->first()->url) : null"
    type="article"
>
    @php($inDevelopment = $project->isInDevelopment())

    <article class="project-detail">
        <header class="project-detail__header">
            <div class="container">
                <a href="{{ route('home') }}#projecten" class="back-link">
                    <x-icon name="arrow-left" />
                    {{ __('site.projects.back') }}
                </a>

                @if ($inDevelopment || $project->badge)
                    <div class="project-detail__labels">
                        @if ($inDevelopment)
                            <span class="badge badge--warning"><span aria-hidden="true">🚧</span> {{ __('site.projects.in_development') }}</span>
                        @endif
                        @if ($project->badge)
                            <span class="badge badge--highlight">{{ $project->badge }}</span>
                        @endif
                    </div>
                @endif
                <h1 class="project-detail__title">{{ $project->title }}</h1>
                <p class="project-detail__summary">{{ $project->summary }}</p>

                <dl class="project-detail__facts">
                    <div>
                        <dt>{{ __('site.projects.role') }}</dt>
                        <dd>
                            <x-icon :name="$project->role->icon()" />
                            {{ $project->role->label() }}@if ($project->role_note) – {{ $project->role_note }}@endif
                        </dd>
                    </div>
                    <div>
                        <dt>{{ __('site.projects.tech') }}</dt>
                        <dd>
                            <ul class="badge-list" role="list">
                                @foreach ($project->tech as $tech)
                                    <li class="badge badge--tag">{{ $tech }}</li>
                                @endforeach
                            </ul>
                        </dd>
                    </div>
                    @if ($inDevelopment && $project->verwachte_oplevering)
                        <div>
                            <dt>{{ __('site.projects.expected_label') }}</dt>
                            <dd>{{ $project->verwachte_oplevering }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($inDevelopment)
                    <x-progress :value="$project->progressPercentage()" :id="'progress-'.$project->slug" class="project-detail__progress" />
                @endif

                <div class="project-detail__actions">
                    @if ($project->github_url)
                        <a href="{{ $project->github_url }}" class="btn btn--primary" target="_blank" rel="noopener">
                            <x-icon name="github" />
                            {{ $inDevelopment ? __('site.projects.follow_progress') : __('site.projects.github') }}
                        </a>
                    @elseif ($inDevelopment)
                        {{-- Nog geen openbare repo: geen (kapotte) link, wel een duidelijke melding. --}}
                        <p class="project-detail__soon">
                            <x-icon name="lock" />
                            {{ __('site.projects.repo_soon') }}
                        </p>
                    @endif
                    @if ($project->demo_url)
                        <a href="{{ $project->demo_url }}" class="btn btn--secondary" target="_blank" rel="noopener">
                            <x-icon name="external" />
                            {{ __('site.projects.demo') }}
                        </a>
                    @endif
                </div>
            </div>
        </header>

        <div class="container project-detail__body">
            @if ($project->problem)
                <section class="project-detail__block" aria-labelledby="problem-title" data-reveal>
                    <h2 id="problem-title">{{ __('site.projects.problem') }}</h2>
                    <x-prose :text="$project->problem" />
                </section>
            @endif

            {{-- Bij een project in ontwikkeling beschrijven deze teksten de plannen in plaats van het resultaat. --}}
            <section class="project-detail__block" aria-labelledby="solution-title" data-reveal>
                <h2 id="solution-title">{{ $inDevelopment ? __('site.projects.building') : __('site.projects.solution') }}</h2>
                <x-prose :text="$project->solution" />
            </section>

            <section class="project-detail__block" aria-labelledby="learnings-title" data-reveal>
                <h2 id="learnings-title">{{ $inDevelopment ? __('site.projects.want_to_learn') : __('site.projects.learnings') }}</h2>
                <x-prose :text="$project->learnings" />
            </section>

            @if (! empty($project->roadmap))
                <section class="project-detail__block" aria-labelledby="roadmap-title" data-reveal>
                    <h2 id="roadmap-title">{{ __('site.projects.roadmap') }}</h2>
                    <ul class="roadmap" role="list">
                        @foreach ($project->roadmap as $item)
                            <li @class(['roadmap__item', 'roadmap__item--done' => $item['klaar']])>
                                <span class="roadmap__mark" aria-hidden="true">{{ $item['klaar'] ? '✓' : '○' }}</span>
                                <span class="visually-hidden">{{ $item['klaar'] ? __('site.projects.roadmap_done') : __('site.projects.roadmap_open') }}:</span>
                                {{ $item['taak'] }}
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section class="project-detail__block" aria-labelledby="screenshots-title" data-reveal>
                <h2 id="screenshots-title">{{ __('site.projects.screenshots') }}</h2>

                @if ($project->screenshots->isEmpty())
                    <p class="text-muted">{{ __('site.projects.no_screenshots') }}</p>
                @else
                    <div class="gallery">
                        @foreach ($project->screenshots as $screenshot)
                            <figure class="gallery__item">
                                <a href="{{ $screenshot->url }}" target="_blank" rel="noopener">
                                    <img
                                        src="{{ $screenshot->url }}"
                                        alt="{{ $screenshot->caption ?: __('site.projects.screenshot_alt', ['title' => $project->title]) }}"
                                        loading="lazy"
                                    >
                                </a>
                                @if ($screenshot->caption)
                                    <figcaption>{{ $screenshot->caption }}</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        @if ($previous || $next)
            <nav class="container pager" aria-label="{{ __('site.projects.more') }}">
                @if ($previous)
                    <a href="{{ route('projects.show', $previous) }}" class="pager__link pager__link--prev">
                        <span class="pager__label">{{ __('site.projects.previous') }}</span>
                        <span class="pager__title">{{ $previous->title }}</span>
                    </a>
                @endif
                @if ($next)
                    <a href="{{ route('projects.show', $next) }}" class="pager__link pager__link--next">
                        <span class="pager__label">{{ __('site.projects.next') }}</span>
                        <span class="pager__title">{{ $next->title }}</span>
                    </a>
                @endif
            </nav>
        @endif
    </article>
</x-layouts.app>
