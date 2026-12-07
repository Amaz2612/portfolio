<?php

namespace Database\Factories;

use App\Enums\ProjectRole;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Nepdata voor tests.
 *
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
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
}
