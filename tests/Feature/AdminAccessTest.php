<?php

namespace Tests\Feature;

use App\Enums\ProjectStatus;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Echte (1x1) PNG, zodat de image-validatie slaagt zonder de GD-extensie
     * die UploadedFile::fake()->image() nodig heeft.
     */
    private function fakePng(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));
    }

    public static function protectedRoutes(): array
    {
        return [
            'dashboard' => ['get', '/admin'],
            'projecten' => ['get', '/admin/projecten'],
            'nieuw project' => ['get', '/admin/projecten/nieuw'],
            'opslaan' => ['post', '/admin/projecten'],
            'berichten' => ['get', '/admin/berichten'],
            'cv' => ['get', '/admin/cv'],
            'cv uploaden' => ['put', '/admin/cv'],
        ];
    }

    #[DataProvider('protectedRoutes')]
    public function test_guests_are_redirected_to_login(string $method, string $uri): void
    {
        $this->{$method}($uri)->assertRedirect(route('admin.login'));
    }

    public function test_guests_cannot_delete_projects(): void
    {
        $project = Project::factory()->create();

        $this->delete(route('admin.projects.destroy', $project))->assertRedirect(route('admin.login'));
        $this->assertModelExists($project);
    }

    public function test_admin_can_log_in_and_out(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.com', 'password' => 'geheim-wachtwoord']);

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'geheim-wachtwoord'])
            ->assertRedirect(route('admin.projects.index'));
        $this->assertAuthenticatedAs($user);

        $this->post('/admin/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['email' => 'admin@example.com']);

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'fout'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_seeder_uses_credentials_from_config(): void
    {
        config(['portfolio.admin' => ['name' => 'Zakaria', 'email' => 'zakaria@example.com', 'password' => 'uit-env']]);

        $this->seed(AdminUserSeeder::class);

        $this->post('/admin/login', ['email' => 'zakaria@example.com', 'password' => 'uit-env'])
            ->assertRedirect(route('admin.projects.index'));
    }

    public function test_admin_can_create_a_project_with_screenshot(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post('/admin/projecten', [
                'title' => 'Nieuw Project',
                'summary' => 'Korte omschrijving',
                'problem' => 'Probleem',
                'solution' => 'Oplossing',
                'learnings' => 'Geleerd',
                'tech' => 'PHP, Laravel, , PHP',
                'role' => 'team',
                'status' => 'afgerond',
                'is_published' => '1',
                'screenshots' => [$this->fakePng('home.png')],
            ])
            ->assertSessionHasNoErrors();

        $project = Project::where('slug', 'nieuw-project')->firstOrFail();
        $this->assertSame(['PHP', 'Laravel'], $project->tech);
        $this->assertCount(1, $project->screenshots);
        Storage::disk('public')->assertExists($project->screenshots->first()->path);
    }

    public function test_admin_can_update_and_delete_a_project(): void
    {
        Storage::fake('public');
        $project = Project::factory()->create();
        $screenshot = $project->screenshots()->create([
            'path' => $this->fakePng('a.png')->store('projects', 'public'),
        ]);

        $this->actingAs(User::factory()->create());

        $this->put(route('admin.projects.update', $project), [
            ...$project->only(['title', 'slug', 'summary', 'problem', 'solution', 'learnings']),
            'tech' => 'JavaScript',
            'role' => 'solo',
            'status' => 'afgerond',
            'delete_screenshots' => [$screenshot->id],
        ])->assertSessionHasNoErrors();

        $this->assertSame(['JavaScript'], $project->fresh()->tech);
        $this->assertFalse($project->fresh()->is_published); // checkbox niet aangevinkt
        Storage::disk('public')->assertMissing($screenshot->path);

        $this->delete(route('admin.projects.destroy', $project))->assertRedirect(route('admin.projects.index'));
        $this->assertModelMissing($project);
    }

    public function test_admin_can_save_a_project_in_development_with_roadmap(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/projecten', [
                'title' => 'Laravel Project',
                'summary' => 'Wordt nog gebouwd',
                'solution' => 'Wat ik ga bouwen',
                'learnings' => 'Wat ik wil leren',
                'tech' => 'Laravel',
                'role' => 'solo',
                'status' => 'in_ontwikkeling',
                'verwachte_oplevering' => 'Februari 2027',
                'roadmap' => [
                    ['taak' => 'Migrations', 'klaar' => '1'],
                    ['taak' => 'Models', 'klaar' => '0'],
                    ['taak' => '   ', 'klaar' => '0'], // lege regel wordt genegeerd
                ],
            ])
            ->assertSessionHasNoErrors(); // probleem is niet verplicht bij een project in ontwikkeling

        $project = Project::where('slug', 'laravel-project')->firstOrFail();
        $this->assertSame(ProjectStatus::InDevelopment, $project->status);
        $this->assertNull($project->problem);
        $this->assertNull($project->progress);
        $this->assertSame([
            ['taak' => 'Migrations', 'klaar' => true],
            ['taak' => 'Models', 'klaar' => false],
        ], $project->roadmap);
    }

    public function test_problem_is_required_for_a_completed_project(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/admin/projecten', [
                'title' => 'Klaar Project',
                'summary' => 'Afgerond',
                'solution' => 'Oplossing',
                'learnings' => 'Geleerd',
                'tech' => 'PHP',
                'role' => 'solo',
                'status' => 'afgerond',
            ])
            ->assertSessionHasErrors('problem');
    }

    public function test_admin_can_replace_the_cv(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->get(route('admin.cv.edit'))
            ->assertOk();

        $pdf = UploadedFile::fake()->createWithContent('mijn-nieuwe-cv.pdf', "%PDF-1.4\n%nieuw cv\n");

        $this->put(route('admin.cv.update'), ['cv' => $pdf])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.cv.edit'));

        // Altijd onder dezelfde naam opgeslagen, ongeacht de naam van het geüploade bestand.
        Storage::disk('public')->assertExists('cv/CV_Zakaria_Amazian.pdf');
        $this->assertStringContainsString('nieuw cv', Storage::disk('public')->get('cv/CV_Zakaria_Amazian.pdf'));
    }

    public function test_cv_page_shows_the_current_cv(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('cv/CV_Zakaria_Amazian.pdf', str_repeat('x', 2048));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.cv.edit'))
            ->assertOk()
            ->assertSee('Huidig cv: 2 KB')
            ->assertSee(route('cv.show'));
    }

    public function test_cv_upload_only_accepts_pdf(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->put(route('admin.cv.update'), ['cv' => $this->fakePng('cv.png')])
            ->assertSessionHasErrors('cv');

        Storage::disk('public')->assertMissing('cv/CV_Zakaria_Amazian.pdf');
    }

    public function test_reading_a_message_marks_it_as_read(): void
    {
        $message = ContactMessage::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSee($message->email);

        $this->assertNotNull($message->fresh()->read_at);
    }
}
