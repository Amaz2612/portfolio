<?php

namespace App\Providers;

use App\Services\GitHub\GitHubService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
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

        // Nederlandse URL's voor resource routes: /admin/projecten/nieuw en /admin/projecten/1/bewerken
        Route::resourceVerbs(['create' => 'nieuw', 'edit' => 'bewerken']);

        $this->configureRateLimiting();
    }

    private function configureRateLimiting(): void
    {
        // Contactformulier: max. 5 verzendpogingen per uur per IP-adres.
        // In plaats van een kale 429-pagina krijgt de bezoeker een nette melding bij het formulier.
        RateLimiter::for('contact', fn (Request $request) => Limit::perHour(5)
            ->by($request->ip())
            ->response(fn () => redirect()->to(url()->previous().'#contact')
                ->withInput()
                ->withErrors(['form' => __('site.contact.too_many')])));
    }
}
