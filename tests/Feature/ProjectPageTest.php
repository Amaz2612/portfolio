<?php

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_detail_page_loads(): void
    {
        $project = Project::factory()->create([
            'title' => 'QuoteVault',
            'slug' => 'quotevault',
            'problem' => 'Dit is het probleem.',
            'solution' => 'Dit is de oplossing.',
            'learnings' => 'Dit heb ik geleerd.',
        ]);

        $this->get('/projecten/quotevault')
            ->assertOk()
            ->assertSee('<title>QuoteVault | ', false)
            ->assertSee('Dit is het probleem.')
            ->assertSee('Dit is de oplossing.')
            ->assertSee('Dit heb ik geleerd.')
            ->assertSee($project->github_url);
    }

    public function test_seeded_projects_have_working_detail_pages(): void
    {
        $this->seed(ProjectSeeder::class);

        foreach (['quotevault', 'formulierensysteem-digikrachtig', 'portfoliowebsite'] as $slug) {
            $this->get("/projecten/{$slug}")->assertOk();
        }
    }

    public function test_unpublished_project_is_not_found(): void
    {
        $project = Project::factory()->unpublished()->create();

        $this->get("/projecten/{$project->slug}")->assertNotFound();
    }

    public function test_unknown_project_is_not_found(): void
    {
        $this->get('/projecten/bestaat-niet')->assertNotFound();
    }
}
