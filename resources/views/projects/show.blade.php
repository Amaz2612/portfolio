<x-layouts.app
    :title="$project->title"
    :description="$project->summary"
    :image="$project->screenshots->first() ? url($project->screenshots->first()->url) : null"
    type="article"
>
    <article class="project-detail">
        <header class="project-detail__header">
            <div class="container">
                <a href="{{ route('home') }}#projecten" class="back-link">
                    <x-icon name="arrow-left" />
                    {{ __('site.projects.back') }}
                </a>

                @if ($project->badge)
                    <p class="badge badge--highlight project-detail__badge">{{ $project->badge }}</p>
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
                </dl>

                <div class="project-detail__actions">
                    @if ($project->github_url)
                        <a href="{{ $project->github_url }}" class="btn btn--primary" target="_blank" rel="noopener">
                            <x-icon name="github" />
                            {{ __('site.projects.github') }}
                        </a>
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
            <section class="project-detail__block" aria-labelledby="problem-title" data-reveal>
                <h2 id="problem-title">{{ __('site.projects.problem') }}</h2>
                <x-prose :text="$project->problem" />
            </section>

            <section class="project-detail__block" aria-labelledby="solution-title" data-reveal>
                <h2 id="solution-title">{{ __('site.projects.solution') }}</h2>
                <x-prose :text="$project->solution" />
            </section>

            <section class="project-detail__block" aria-labelledby="learnings-title" data-reveal>
                <h2 id="learnings-title">{{ __('site.projects.learnings') }}</h2>
                <x-prose :text="$project->learnings" />
            </section>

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
