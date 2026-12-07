<?php

/*
|--------------------------------------------------------------------------
| Portfolio-instellingen
|--------------------------------------------------------------------------
|
| Persoonlijke gegevens die op meerdere plekken in de site terugkomen.
| De waarden komen uit .env, zodat je ze kunt aanpassen zonder code te
| wijzigen. Teksten zelf staan in lang/nl/site.php.
|
*/

return [

    'name' => env('PORTFOLIO_NAME', 'Zakaria'),

    'email' => env('CONTACT_EMAIL', 'jouw@email.nl'),

    'linkedin_url' => env('LINKEDIN_URL'),

    'github' => [
        'username' => env('GITHUB_USERNAME'),
        'profile_url' => 'https://github.com/'.env('GITHUB_USERNAME', 'GITHUB_USERNAME'),
        // Optioneel: een token verhoogt de API-limiet van 60 naar 5000 requests per uur.
        'token' => env('GITHUB_TOKEN'),
        // Hoe lang de repo-lijst in de cache blijft (in seconden).
        'cache_ttl' => (int) env('GITHUB_CACHE_TTL', 3600),
    ],

    'admin' => [
        'name' => env('ADMIN_NAME', 'Zakaria'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
