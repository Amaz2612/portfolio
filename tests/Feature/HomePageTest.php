<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_with_all_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(__('site.hero.role'))
            ->assertSee('id="over-mij"', false)
            ->assertSee('id="skills"', false)
            ->assertSee('id="projecten"', false)
            ->assertSee('id="github"', false)
            ->assertSee('id="contact"', false);
    }

    public function test_homepage_has_seo_meta_tags(): void
    {
        $this->get('/')
            ->assertSee('<meta name="description"', false)
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<link rel="canonical"', false);
    }

    public function test_homepage_shows_only_published_projects(): void
    {
        Project::factory()->create(['title' => 'Zichtbaar Project']);
        Project::factory()->unpublished()->create(['title' => 'Geheim Project']);

        $this->get('/')
            ->assertSee('Zichtbaar Project')
            ->assertDontSee('Geheim Project');
    }

    public function test_cv_can_be_downloaded(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cv.pdf', UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf')->getContent());

        $this->get('/cv')
            ->assertOk()
            ->assertDownload();
    }

    public function test_cv_returns_404_when_file_is_missing(): void
    {
        Storage::fake('public');

        $this->get('/cv')->assertNotFound();
    }

    public function test_sitemap_lists_published_projects(): void
    {
        $project = Project::factory()->create();
        $hidden = Project::factory()->unpublished()->create();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('projects.show', $project))
            ->assertDontSee(route('projects.show', $hidden));
    }
}
