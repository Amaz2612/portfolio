{{--
    Projectkaart. De hele kaart is klikbaar via de titel-link (zie .card__link::after in CSS),
    terwijl de GitHub- en demo-links apart aanklikbaar blijven.
    Projecten in ontwikkeling krijgen een slotje, een streeppatroon en een voortgangsbalk.
--}}
@props(['project', 'hidden' => false])

@php
    $inDevelopment = $project->isInDevelopment();
    $screenshot = $project->screenshots->first();
@endphp

<article
    @class(['card', 'project-card', 'project-card--wip' => $inDevelopment])
    data-reveal
    data-project-status="{{ $project->status->value }}"@if ($hidden) hidden @endif
>
    <div class="project-card__media">
        @if ($screenshot)
            <img src="{{ $screenshot->url }}" alt="" loading="lazy">
        @else
            <x-icon name="code" class="project-card__placeholder" />
        @endif

        @if ($inDevelopment)
            <span class="project-card__lock"><x-icon name="lock" /></span>
        @endif
    </div>

    <div class="project-card__meta">
        <span class="project-card__role">
            <x-icon :name="$project->role->icon()" />
            {{ $project->role->label() }}
        </span>
        @if ($inDevelopment)
            <span class="badge badge--warning"><span aria-hidden="true">🚧</span> {{ __('site.projects.in_development') }}</span>
        @endif
        @if ($project->badge)
            <span class="badge badge--highlight">{{ $project->badge }}</span>
        @endif
    </div>

    <h3 class="project-card__title">
        <a href="{{ route('projects.show', $project) }}" class="card__link">{{ $project->title }}</a>
    </h3>

    <p class="project-card__summary">{{ $project->summary }}</p>

    @if ($inDevelopment)
        <div class="project-card__progress">
            <x-progress :value="$project->progressPercentage()" :id="'progress-'.$project->slug" />
            @if ($project->verwachte_oplevering)
                <p class="project-card__expected">{{ __('site.projects.expected', ['date' => $project->verwachte_oplevering]) }}</p>
            @endif
        </div>
    @endif

    <ul class="badge-list project-card__tech" role="list" aria-label="{{ __('site.projects.tech') }}">
        @foreach ($project->tech as $tech)
            <li class="badge badge--tag">{{ $tech }}</li>
        @endforeach
    </ul>

    <div class="project-card__links">
        @if ($project->github_url)
            <a href="{{ $project->github_url }}" class="project-card__extern" target="_blank" rel="noopener">
                <x-icon name="github" />
                {{ $inDevelopment ? __('site.projects.follow_progress') : __('site.projects.github') }}<span class="visually-hidden">: {{ $project->title }}</span>
            </a>
        @elseif ($inDevelopment)
            <span class="project-card__soon">
                <x-icon name="lock" />
                {{ __('site.projects.repo_soon') }}
            </span>
        @endif
        @if ($project->demo_url)
            <a href="{{ $project->demo_url }}" class="project-card__extern" target="_blank" rel="noopener">
                <x-icon name="external" />
                {{ __('site.projects.demo') }}<span class="visually-hidden">: {{ $project->title }}</span>
            </a>
        @endif
        <span class="project-card__more" aria-hidden="true">
            <x-icon name="arrow-right" />
        </span>
    </div>
</article>
