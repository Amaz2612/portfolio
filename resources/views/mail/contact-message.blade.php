<x-mail::message>
# Nieuw contactbericht

**Naam:** {{ $contactMessage->name }}<br>
**E-mail:** {{ $contactMessage->email }}<br>
**Bedrijf:** {{ $contactMessage->company ?: '–' }}

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

<x-mail::button :url="route('admin.messages.show', $contactMessage)">
Bekijk in het beheer
</x-mail::button>

Je kunt direct op deze e-mail antwoorden.
</x-mail::message>
