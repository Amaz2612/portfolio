<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    /**
     * Slaat een contactbericht op en stuurt mij een e-mail.
     * Spambescherming: CSRF-token (standaard in Laravel), honeypot-veld en rate limiting op de route.
     */
    public function store(ContactRequest $request): RedirectResponse
    {
        $redirect = redirect()->to(route('home').'#contact')
            ->with('contact_status', __('site.contact.success'));

        // Honeypot: echte bezoekers zien dit veld niet. Is het toch ingevuld, dan is het
        // vrijwel zeker een bot. We doen alsof het gelukt is, zodat de bot niets leert.
        if ($request->filled(ContactRequest::HONEYPOT)) {
            return $redirect;
        }

        $message = ContactMessage::create([
            ...$request->validated(),
            'ip_address' => $request->ip(),
        ]);

        // Het bericht staat al veilig in de database; een mailfout mag de bezoeker dus niet zien.
        try {
            Mail::to(config('portfolio.email'))->send(new ContactMessageReceived($message));
        } catch (Throwable $e) {
            report($e);
        }

        return $redirect;
    }
}
