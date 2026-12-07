<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return [
            'name' => 'Sanne de Vries',
            'email' => 'sanne@bedrijf.nl',
            'company' => 'Bedrijf BV',
            'message' => 'Hoi Zakaria, wij hebben een stageplek voor je!',
            ...$overrides,
        ];
    }

    public function test_required_fields_are_validated(): void
    {
        $this->from('/')
            ->post('/contact', [])
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHasErrors(['name', 'email', 'message'])
            ->assertSessionDoesntHaveErrors('company'); // bedrijf is optioneel

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_email_must_be_valid_and_message_long_enough(): void
    {
        $this->post('/contact', $this->validData(['email' => 'geen-email', 'message' => 'kort']))
            ->assertSessionHasErrors(['email', 'message']);
    }

    public function test_valid_message_is_stored_and_mailed(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validData())
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact_status');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Sanne de Vries',
            'email' => 'sanne@bedrijf.nl',
            'company' => 'Bedrijf BV',
            'read_at' => null,
        ]);

        Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail) {
            return $mail->hasTo('zakaria@example.com')
                && $mail->hasReplyTo('sanne@bedrijf.nl');
        });
    }

    public function test_mail_contains_the_message(): void
    {
        $message = ContactMessage::factory()->create(['message' => 'Unieke testinhoud']);

        (new ContactMessageReceived($message))->assertSeeInHtml('Unieke testinhoud');
    }

    public function test_honeypot_submissions_are_silently_ignored(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validData(['website' => 'https://spam.example']))
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact_status'); // bot denkt dat het gelukt is

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_contact_form_is_rate_limited_to_five_per_hour(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $this->validData())->assertSessionHasNoErrors();
        }

        $this->post('/contact', $this->validData())
            ->assertSessionHasErrors('form');

        $this->assertDatabaseCount('contact_messages', 5);
    }
}
