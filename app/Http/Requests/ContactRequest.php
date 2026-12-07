<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validatie van het contactformulier. Laravel voert dit automatisch uit
 * voordat ContactController@store wordt aangeroepen.
 */
class ContactRequest extends FormRequest
{
    /** Naam van het verborgen honeypot-veld (zie ContactController). */
    public const HONEYPOT = 'website';

    public function authorize(): bool
    {
        return true; // iedereen mag het formulier versturen
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'naam',
            'email' => 'e-mailadres',
            'company' => 'bedrijf',
            'message' => 'bericht',
        ];
    }

    /** Bij een fout terug naar het formulier, niet naar de bovenkant van de pagina. */
    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl().'#contact';
    }
}
