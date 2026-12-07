<?php

namespace App\Services\GitHub;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use UnexpectedValueException;

/**
 * Haalt mijn openbare repositories op via de GitHub REST API.
 *
 * Het resultaat wordt gecachet, zodat we niet bij elke paginaweergave de API
 * aanroepen (de API staat zonder token maar 60 requests per uur toe).
 * Gaat er iets mis, dan geeft repositories() null terug en toont de view een fallback.
 */
class GitHubService
{
    private const API_URL = 'https://api.github.com';

    /** Hoe lang we na een mislukte poging wachten voordat we het opnieuw proberen. */
    private const FAILURE_BACKOFF_SECONDS = 300;

    public function __construct(
        private readonly ?string $username,
        private readonly ?string $token = null,
        private readonly int $cacheTtl = 3600,
    ) {}

    /**
     * Openbare, eigen repositories (geen forks), meest recent bijgewerkt eerst.
     *
     * @return Collection<int, Repository>|null null als de API niet bereikbaar is of geen username is ingesteld
     */
    public function repositories(int $limit = 6): ?Collection
    {
        if (! $this->isConfigured() || Cache::has($this->cacheKey('failed'))) {
            return null;
        }

        try {
            $repos = Cache::remember(
                $this->cacheKey('repos'),
                $this->cacheTtl,
                fn () => $this->fetchRepositories(),
            );
        } catch (ConnectionException|RequestException|UnexpectedValueException $e) {
            // Geen foutmelding voor de bezoeker: loggen, even niet opnieuw proberen en een fallback tonen.
            Log::warning('GitHub API niet bereikbaar: '.$e->getMessage());
            Cache::put($this->cacheKey('failed'), true, self::FAILURE_BACKOFF_SECONDS);

            return null;
        }

        return collect($repos)
            ->take($limit)
            ->map(fn (array $repo) => Repository::fromArray($repo));
    }

    public function profileUrl(): string
    {
        return 'https://github.com/'.($this->username ?: 'GITHUB_USERNAME');
    }

    /**
     * Doet de daadwerkelijke API-call. Gooit een exception als de request mislukt,
     * zodat een fout nooit in de cache belandt.
     *
     * @return array<int, array<string, mixed>>
     */
    private function fetchRepositories(): array
    {
        $response = Http::baseUrl(self::API_URL)
            ->withHeaders([
                'Accept' => 'application/vnd.github+json',
                'X-GitHub-Api-Version' => '2022-11-28',
            ])
            ->when($this->token, fn ($request) => $request->withToken($this->token))
            ->timeout(5)
            ->get("/users/{$this->username}/repos", [
                'type' => 'owner',
                'sort' => 'pushed',
                'per_page' => 100,
            ])
            ->throw();

        $repos = $response->json();

        if (! is_array($repos) || ! array_is_list($repos)) {
            throw new UnexpectedValueException('Onverwacht antwoord van de GitHub API.');
        }

        // Alleen de velden bewaren die we nodig hebben; dat houdt de cache klein.
        return collect($repos)
            ->reject(fn (array $repo) => $repo['fork'] ?? false)
            ->sortByDesc(fn (array $repo) => $repo['pushed_at'] ?? $repo['updated_at'])
            ->map(fn (array $repo) => array_intersect_key($repo, array_flip([
                'name', 'description', 'language', 'stargazers_count', 'html_url', 'pushed_at', 'updated_at',
            ])))
            ->values()
            ->all();
    }

    private function isConfigured(): bool
    {
        return filled($this->username) && $this->username !== 'GITHUB_USERNAME';
    }

    private function cacheKey(string $suffix): string
    {
        return "github.{$this->username}.{$suffix}";
    }
}
