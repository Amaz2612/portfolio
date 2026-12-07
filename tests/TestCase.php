<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Tests hebben geen gebouwde CSS/JS nodig.
        $this->withoutVite();

        // Tests mogen nooit echte HTTP-requests doen (bijv. naar de GitHub API).
        // Tests die de API nodig hebben, gebruiken Http::fake().
        Http::preventStrayRequests();

        // Standaard geen GitHub-account; GitHubIntegrationTest stelt dit zelf in.
        config(['portfolio.github.username' => null]);
    }
}
