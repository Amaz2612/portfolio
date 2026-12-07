<?php

namespace App\Providers;

use App\Services\GitHub\GitHubService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // De GitHubService krijgt zijn instellingen uit config/portfolio.php (en dus uit .env).
        $this->app->singleton(GitHubService::class, fn () => new GitHubService(
            username: config('portfolio.github.username'),
            token: config('portfolio.github.token'),
            cacheTtl: config('portfolio.github.cache_ttl'),
        ));
    }

    public function boot(): void
    {
        // Datums in het Nederlands, bijv. "3 dagen geleden".
        Carbon::setLocale(config('app.locale'));

        // Tijdens ontwikkelen streng zijn: waarschuwt o.a. voor N+1-queries (lazy loading).
        Model::shouldBeStrict(! $this->app->isProduction());
    }
}
