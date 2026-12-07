<?php

namespace Tests\Feature;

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
            'delete_screenshots' => [$screenshot->id],
        ])->assertSessionHasNoErrors();

        $this->assertSame(['JavaScript'], $project->fresh()->tech);
        $this->assertFalse($project->fresh()->is_published); // checkbox niet aangevinkt
        Storage::disk('public')->assertMissing($screenshot->path);

        $this->delete(route('admin.projects.destroy', $project))->assertRedirect(route('admin.projects.index'));
        $this->assertModelMissing($project);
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
