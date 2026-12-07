<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_hero_shows_profile_photo_with_webp_and_jpg_fallback(): void
    {
        $this->get('/')
            ->assertSee('Zakaria Amazian')
            ->assertSee('Stagiair Software Development')
            ->assertSee('<source srcset="'.asset('images/profielfoto.webp').'" type="image/webp">', false)
            ->assertSee('src="'.asset('images/profielfoto.jpg').'" alt="Zakaria Amazian"', false);

        $this->assertFileExists(public_path('images/profielfoto.webp'));
        $this->assertFileExists(public_path('images/profielfoto.jpg'));
    }

    public function test_about_section_shows_cv_content(): void
    {
        $this->get('/')
            ->assertSee('Ik ben student Software Development aan ROC Rivor in Tiel')
            ->assertSeeInOrder(['Opleiding', 'Software Development (mbo 4)', '2018 – 2023', 'VMBO-TL'])
            ->assertSeeInOrder(['Werkervaring', 'Magazijnmedewerker', 'Picnic', 'Vakkenvuller', 'Jumbo', 'Pizzabakker', 'New York Pizza'])
            ->assertSee('Marokkaans Arabisch (vloeiend)')
            ->assertSee('kickboksen')
            ->assertSee('Open voor feedback');
    }

    public function test_email_address_and_phone_number_are_not_shown_on_the_site(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee(config('portfolio.email'))
            ->assertDontSee('mailto:', false)
            ->assertDontSee('41420027');
    }

    public function test_cv_can_be_downloaded_with_its_own_filename(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cv/CV_Zakaria_Amazian.pdf', '%PDF-1.4 test');

        $this->get('/cv')
            ->assertOk()
            ->assertDownload('CV_Zakaria_Amazian.pdf');
    }

    public function test_cv_can_be_viewed_in_the_browser(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cv/CV_Zakaria_Amazian.pdf', '%PDF-1.4 test');

        $response = $this->get('/cv/bekijken')->assertOk();

        $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_cv_buttons_are_shown_when_cv_exists(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cv/CV_Zakaria_Amazian.pdf', '%PDF-1.4 test');

        $this->get('/')
            ->assertSee(route('cv.download'))
            ->assertSee(route('cv.show'))
            ->assertSee('Bekijk CV');
    }

    public function test_cv_returns_404_and_buttons_are_hidden_when_file_is_missing(): void
    {
        Storage::fake('public');

        $this->get('/cv')->assertNotFound();
        $this->get('/cv/bekijken')->assertNotFound();
        $this->get('/')->assertDontSee('Bekijk CV');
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
