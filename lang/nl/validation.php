<?php

/*
|--------------------------------------------------------------------------
| Nederlandse validatiemeldingen
|--------------------------------------------------------------------------
|
| Alleen de regels die in deze applicatie gebruikt worden. Ontbreekt er een,
| dan valt Laravel terug op de Engelse melding.
|
*/

return [

    'array' => ':Attribute moet een lijst zijn.',
    'boolean' => ':Attribute moet waar of onwaar zijn.',
    'email' => ':Attribute moet een geldig e-mailadres zijn.',
    'image' => ':Attribute moet een afbeelding zijn.',
    'integer' => ':Attribute moet een geheel getal zijn.',
    'in' => 'De gekozen :attribute is ongeldig.',
    'max' => [
        'array' => ':Attribute mag niet meer dan :max items bevatten.',
        'file' => ':Attribute mag niet groter zijn dan :max kilobytes.',
        'numeric' => ':Attribute mag niet groter zijn dan :max.',
        'string' => ':Attribute mag niet uit meer dan :max tekens bestaan.',
    ],
    'mimes' => ':Attribute moet een bestand zijn van het type: :values.',
    'min' => [
        'array' => ':Attribute moet minimaal :min items bevatten.',
        'file' => ':Attribute moet minimaal :min kilobytes zijn.',
        'numeric' => ':Attribute moet minimaal :min zijn.',
        'string' => ':Attribute moet minimaal :min tekens bevatten.',
    ],
    'regex' => 'Het formaat van :attribute is ongeldig.',
    'required' => ':Attribute is verplicht.',
    'string' => ':Attribute moet tekst zijn.',
    'unique' => 'Deze :attribute is al in gebruik.',
    'url' => ':Attribute moet een geldige URL zijn.',

    'attributes' => [],

];
