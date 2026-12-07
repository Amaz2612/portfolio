<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

/**
 * Bestanden voor zoekmachines. Ze worden dynamisch gemaakt, zodat nieuwe
 * projecten automatisch in de sitemap staan en de URL's kloppen met APP_URL.
 */
class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $projects = Project::published()->ordered()->get(['slug', 'updated_at']);

        return response()
            ->view('seo.sitemap', ['projects' => $projects])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
