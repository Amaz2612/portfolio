<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Services\GitHub\GitHubService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * De homepage: een one-pager met hero, over mij, skills, projecten, GitHub en contact.
     *
     * ?status=afgerond of ?status=in_ontwikkeling filtert de projecten. Alle projecten worden
     * wel gerenderd (de rest met het hidden-attribuut), zodat de filter in JavaScript
     * zonder herladen kan wisselen en zonder JavaScript ook werkt.
     */
    public function __invoke(Request $request, GitHubService $github): View
    {
        return view('home', [
            'projects' => Project::published()->ordered()->with('screenshots')->get(),
            'projectFilter' => ProjectStatus::tryFrom((string) $request->query('status')),
            'repositories' => $github->repositories(),
            'githubProfileUrl' => $github->profileUrl(),
            'cvAvailable' => CvController::exists(),
        ]);
    }
}
