<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * De homepage: een one-pager met hero, over mij, skills, projecten, GitHub en contact.
     */
    public function __invoke(): View
    {
        return view('home', [
            'projects' => Project::published()->ordered()->get(),
        ]);
    }
}
