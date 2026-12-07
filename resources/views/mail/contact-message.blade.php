<x-mail::message>
# Nieuw contactbericht

**Naam:** {{ $contactMessage->name }}<br>
**E-mail:** {{ $contactMessage->email }}<br>
**Bedrijf:** {{ $contactMessage->company ?: '–' }}

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

Je kunt direct op deze e-mail antwoorden.
</x-mail::message>
