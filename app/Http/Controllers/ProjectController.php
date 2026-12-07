<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Detailpagina van een project: probleem, oplossing, wat ik geleerd heb en screenshots.
     * Route model binding zoekt het project op via de slug (zie routes/web.php).
     */
    public function show(Project $project): View
    {
        // Verborgen projecten zijn niet bereikbaar via de publieke site.
        abort_unless($project->is_published, 404);

        $project->load('screenshots');

        // Vorige/volgende project voor navigatie onderaan de pagina.
        $projects = Project::published()->ordered()->get(['id', 'title', 'slug']);
        $index = $projects->search(fn (Project $p) => $p->is($project));

        return view('projects.show', [
            'project' => $project,
            'previous' => $index > 0 ? $projects[$index - 1] : null,
            'next' => $projects[$index + 1] ?? null,
        ]);
    }
}
