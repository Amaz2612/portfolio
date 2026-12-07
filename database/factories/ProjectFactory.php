<?php

namespace Database\Factories;

use App\Enums\ProjectRole;
use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Nepdata voor tests.
 *
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'summary' => fake()->sentence(12),
            'problem' => fake()->paragraph(),
            'solution' => fake()->paragraph(),
            'learnings' => fake()->paragraph(),
            'tech' => fake()->randomElements(['PHP', 'Laravel', 'JavaScript', 'CSS', 'SQL'], 3),
            'role' => fake()->randomElement(ProjectRole::cases()),
            'status' => ProjectStatus::Completed,
            'github_url' => 'https://github.com/example/'.Str::slug($title),
            'demo_url' => null,
            'sort_order' => 0,
            'is_published' => true,
        ];
    }

    /** Een project dat (nog) niet zichtbaar is op de site. */
    public function unpublished(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }

    /** Een project dat nog in ontwikkeling is, met een roadmap en (nog) zonder repository. */
    public function inDevelopment(): static
    {
        return $this->state(fn () => [
            'status' => ProjectStatus::InDevelopment,
            'problem' => null,
            'github_url' => null,
            'verwachte_oplevering' => 'Februari 2027',
            'roadmap' => [
                ['taak' => 'Database-ontwerp', 'klaar' => true],
                ['taak' => 'Models', 'klaar' => false],
            ],
        ]);
    }
}
