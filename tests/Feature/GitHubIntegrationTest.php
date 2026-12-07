<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GitHubIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private const API = 'https://api.github.com/users/testuser/repos*';

    protected function setUp(): void
    {
        parent::setUp();

        config(['portfolio.github.username' => 'testuser']);
    }

    private function repo(array $overrides = []): array
    {
        return [
            'name' => 'quotevault',
            'description' => 'Quotes ontdekken en bewaren',
            'language' => 'JavaScript',
            'stargazers_count' => 3,
            'html_url' => 'https://github.com/testuser/quotevault',
            'fork' => false,
            'pushed_at' => '2026-11-01T12:00:00Z',
            'updated_at' => '2026-11-01T12:00:00Z',
            ...$overrides,
        ];
    }

    public function test_repositories_from_the_api_are_shown(): void
    {
        Http::fake([self::API => Http::response([
            $this->repo(),
            $this->repo(['name' => 'een-fork', 'fork' => true]),
        ])]);

        $this->get('/')
            ->assertOk()
            ->assertSee('quotevault')
            ->assertSee('Quotes ontdekken en bewaren')
            ->assertSee('JavaScript')
            ->assertSee('3 sterren')
            ->assertDontSee('een-fork'); // forks tonen we niet

        Http::assertSent(fn ($request) => str_starts_with($request->url(), 'https://api.github.com/users/testuser/repos'));
    }

    public function test_api_result_is_cached(): void
    {
        Http::fake([self::API => Http::response([$this->repo()])]);

        $this->get('/')->assertOk();
        $this->get('/')->assertOk();

        Http::assertSentCount(1);
    }

    public function test_fallback_is_shown_when_api_returns_an_error(): void
    {
        Http::fake([self::API => Http::response(['message' => 'API rate limit exceeded'], 403)]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-github-fallback', false)
            ->assertSee(__('site.github.fallback'))
            ->assertSee('https://github.com/testuser')
            ->assertDontSee('rate limit');
    }

    public function test_fallback_is_shown_when_api_is_unreachable(): void
    {
        Http::fake(fn () => throw new ConnectionException('Timeout'));

        $this->get('/')
            ->assertOk()
            ->assertSee(__('site.github.fallback'));
    }

    public function test_failed_request_is_not_cached_as_success(): void
    {
        Http::fake([self::API => Http::sequence()
            ->push([], 500)
            ->push([$this->repo()])]);

        $this->get('/')->assertSee(__('site.github.fallback'));

        // Na de wachttijd (5 min) proberen we het opnieuw, en dan lukt het wel.
        $this->travel(6)->minutes();

        $this->get('/')->assertSee('quotevault')->assertDontSee(__('site.github.fallback'));
    }
}
