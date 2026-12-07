<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProjectRole;
use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * CRUD voor projecten in het beheer (resource controller).
 */
class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::ordered()->withCount('screenshots')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.create', [
            'project' => new Project(['role' => ProjectRole::Solo, 'status' => ProjectStatus::Completed, 'is_published' => true, 'tech' => []]),
            'roles' => ProjectRole::cases(),
            'statuses' => ProjectStatus::cases(),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = DB::transaction(function () use ($request) {
            $project = Project::create($request->projectData());
            $this->storeScreenshots($project, $request);

            return $project;
        });

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', __('admin.projects.created'));
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', [
            'project' => $project->load('screenshots'),
            'roles' => ProjectRole::cases(),
            'statuses' => ProjectStatus::cases(),
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        DB::transaction(function () use ($request, $project) {
            $project->update($request->projectData());

            // Aangevinkte screenshots verwijderen (het bestand wordt opgeruimd in het model).
            $project->screenshots()
                ->whereIn('id', $request->validated('delete_screenshots', []))
                ->get()
                ->each->delete();

            // Onderschriften van de overige screenshots bijwerken.
            foreach ($request->validated('captions', []) as $id => $caption) {
                $project->screenshots()->whereKey($id)->update(['caption' => $caption]);
            }

            $this->storeScreenshots($project, $request);
        });

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', __('admin.projects.updated'));
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', __('admin.projects.deleted', ['title' => $project->title]));
    }

    /**
     * Slaat geüploade screenshots op in storage/app/public/projects en koppelt ze aan het project.
     */
    private function storeScreenshots(Project $project, ProjectRequest $request): void
    {
        $nextOrder = (int) $project->screenshots()->max('sort_order') + 1;

        foreach ($request->file('screenshots', []) as $file) {
            $project->screenshots()->create([
                'path' => $file->store('projects', 'public'),
                'sort_order' => $nextOrder++,
            ]);
        }
    }
}
