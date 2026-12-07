{{-- $repositories is null als de GitHub API niet bereikbaar is: dan tonen we een nette fallback. --}}
<section id="github" class="section" aria-labelledby="github-title">
    <div class="container">
        <header class="section__header" data-reveal>
            <span class="section__eyebrow">{{ __('site.github.eyebrow') }}</span>
            <h2 id="github-title">{{ __('site.github.title') }}</h2>
            <p class="section__intro">{{ __('site.github.intro') }}</p>
        </header>

        @if ($repositories === null)
            <div class="notice" data-github-fallback>
                <p>{{ __('site.github.fallback') }}</p>
            </div>
        @elseif ($repositories->isEmpty())
            <p class="text-muted">{{ __('site.github.empty') }}</p>
        @else
            <ul class="card-grid repo-list" role="list">
                @foreach ($repositories as $repo)
                    <li class="card repo-card" data-reveal>
                        <h3 class="repo-card__name">
                            <a href="{{ $repo->url }}" class="card__link" target="_blank" rel="noopener">{{ $repo->name }}</a>
                        </h3>
                        <p class="repo-card__description">{{ $repo->description ?: __('site.github.no_description') }}</p>
                        <ul class="repo-card__meta" role="list">
                            @if ($repo->language)
                                <li>
                                    <span class="repo-card__dot" aria-hidden="true"></span>
                                    <span class="visually-hidden">{{ __('site.github.language') }}:</span>
                                    {{ $repo->language }}
                                </li>
                            @endif
                            <li>
                                <x-icon name="star" />
                                {{ trans_choice('site.github.stars', $repo->stars) }}
                            </li>
                            <li>
                                <time datetime="{{ $repo->updatedAt->toIso8601String() }}" title="{{ $repo->updatedAt->translatedFormat('j F Y') }}">
                                    {{ __('site.github.updated', ['date' => $repo->updatedAt->diffForHumans()]) }}
                                </time>
                            </li>
                        </ul>
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="github__profile">
            <a href="{{ $githubProfileUrl }}" class="btn btn--secondary" target="_blank" rel="noopener">
                <x-icon name="github" />
                {{ __('site.github.view_profile') }}
            </a>
        </p>
    </div>
</section>
