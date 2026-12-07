<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Projecten met de status "in ontwikkeling": voortgang, weergave, sortering en filter.
 */
class ProjectStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_progress_is_calculated_from_the_roadmap(): void
    {
        $project = Project::factory()->inDevelopment()->make([
            'progress' => null,
            'roadmap' => [
                ['taak' => 'Een', 'klaar' => true],
                ['taak' => 'Twee', 'klaar' => false],
                ['taak' => 'Drie', 'klaar' => false],
                ['taak' => 'Vier', 'klaar' => false],
                ['taak' => 'Vijf', 'klaar' => false],
            ],
        ]);

        $this->assertSame(20, $project->progressPercentage()); // 1 van de 5 taken klaar
    }

    public function test_filled_in_progress_overrides_the_roadmap(): void
    {
        $project = Project::factory()->inDevelopment()->make(['progress' => 75]);

        $this->assertSame(75, $project->progressPercentage());
    }

    public function test_progress_is_zero_without_roadmap(): void
    {
        $project = Project::factory()->inDevelopment()->make(['progress' => null, 'roadmap' => null]);

        $this->assertSame(0, $project->progressPercentage());
    }

    public function test_project_in_development_without_repo_shows_no_github_link(): void
    {
        $project = Project::factory()->inDevelopment()->create(['title' => 'Laravel Project', 'slug' => 'laravel-project']);

        $this->get('/')
            ->assertOk()
            ->assertSee('In ontwikkeling')
            ->assertSee('Verwacht: Februari 2027')
            ->assertSee('aria-valuenow="50"', false) // 1 van de 2 roadmap-taken klaar
            ->assertSee('Repository volgt binnenkort')
            ->assertDontSee('Volg de voortgang op GitHub');

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('Repository volgt binnenkort')
            ->assertDontSee('Volg de voortgang op GitHub')
            ->assertDontSee('href="https://github.com/', false)
            ->assertSeeInOrder(['Wat ik ga bouwen', 'Wat ik wil leren', 'Roadmap', 'Database-ontwerp', 'Models']);
    }

    public function test_project_in_development_with_repo_links_to_github(): void
    {
        $project = Project::factory()->inDevelopment()->create(['github_url' => 'https://github.com/example/wip']);

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertSee('Volg de voortgang op GitHub')
            ->assertSee('href="https://github.com/example/wip"', false)
            ->assertDontSee('Repository volgt binnenkort');
    }

    public function test_completed_projects_are_listed_before_projects_in_development(): void
    {
        Project::factory()->inDevelopment()->create(['title' => 'Wip Project', 'sort_order' => 0]);
        Project::factory()->create(['title' => 'Klaar Project', 'sort_order' => 9]);

        $this->get('/')->assertSeeInOrder(['Klaar Project', 'Wip Project']);
    }

    public function test_filter_hides_projects_with_another_status(): void
    {
        Project::factory()->create(['title' => 'Klaar Project']);
        Project::factory()->inDevelopment()->create(['title' => 'Wip Project']);

        // Zonder filter: alle kaarten zichtbaar, "Alles" is actief.
        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-project-status="afgerond" hidden', false)
            ->assertDontSee('data-project-status="in_ontwikkeling" hidden', false)
            ->assertSee('data-filter="alles" aria-current="true"', false);

        // Met filter: de andere status krijgt het hidden-attribuut (werkt ook zonder JavaScript).
        $this->get('/?status=in_ontwikkeling')
            ->assertOk()
            ->assertSee('data-project-status="afgerond" hidden', false)
            ->assertDontSee('data-project-status="in_ontwikkeling" hidden', false)
            ->assertSee('data-filter="in_ontwikkeling" aria-current="true"', false);

        $this->get('/?status=afgerond')
            ->assertSee('data-project-status="in_ontwikkeling" hidden', false)
            ->assertDontSee('data-project-status="afgerond" hidden', false);
    }

    public function test_unknown_filter_value_shows_all_projects(): void
    {
        Project::factory()->create();

        $this->get('/?status=onzin')
            ->assertOk()
            ->assertDontSee('data-project-status="afgerond" hidden', false)
            ->assertSee('data-filter="alles" aria-current="true"', false);
    }
}
