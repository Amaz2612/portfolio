<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\GitHub\GitHubService;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * De homepage: een one-pager met hero, over mij, skills, projecten, GitHub en contact.
     */
    public function __invoke(GitHubService $github): View
    {
        return view('home', [
            'projects' => Project::published()->ordered()->get(),
            'repositories' => $github->repositories(),
            'githubProfileUrl' => $github->profileUrl(),
        ]);
    }
}
