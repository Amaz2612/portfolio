<?php

/*
|--------------------------------------------------------------------------
| Teksten van de website
|--------------------------------------------------------------------------
|
| Alle zichtbare teksten staan centraal in dit bestand. Pas hier iets aan
| en het verandert overal op de site. Gebruik in Blade: {{ __('site.hero.title') }}
|
| Teksten tussen [vierkante haken] zijn placeholders die je nog moet invullen.
|
*/

return [

    'meta' => [
        'description' => 'Portfolio van Zakaria, mbo-4 student Software Development. Bekijk mijn projecten in Laravel, PHP en JavaScript en neem contact op voor een stageplek.',
    ],

    'skip_link' => 'Ga naar de inhoud',

    'nav' => [
        'label' => 'Hoofdnavigatie',
        'home' => 'Home',
        'about' => 'Over mij',
        'skills' => 'Skills',
        'projects' => 'Projecten',
        'github' => 'GitHub',
        'contact' => 'Contact',
        'open_menu' => 'Menu openen',
        'close_menu' => 'Menu sluiten',
    ],

    'hero' => [
        'greeting' => 'Hoi, ik ben',
        'role' => 'Student Software Development – op zoek naar een stageplek',
        'pitch' => 'Ik bouw webapplicaties met Laravel, PHP en JavaScript en vind het mooi om een idee om te zetten in werkende, nette code. Ik zoek een BPV-stage waar ik kan meebouwen aan echte projecten en veel kan leren van een ervaren team.',
        'cta_projects' => 'Bekijk projecten',
        'cta_github' => 'GitHub',
        'cta_cv' => 'Download CV',
        'available' => 'Beschikbaar voor stage',
    ],

    'about' => [
        'eyebrow' => '01 — Over mij',
        'title' => 'Over mij',
        'text' => [
            'Ik ben Zakaria, student Software Development op het mbo (niveau 4). Wat begon met nieuwsgierigheid naar hoe websites werken, is uitgegroeid tot een opleiding waarin ik elke dag bezig ben met programmeren.',
            'Ik werk het liefst aan de achterkant van webapplicaties: data opslaan, logica schrijven en zorgen dat alles veilig en betrouwbaar werkt. Tegelijk vind ik het belangrijk dat het eindresultaat er strak uitziet en prettig werkt voor de gebruiker.',
        ],
        'facts' => [
            'education' => [
                'label' => 'Opleiding',
                'value' => 'Software Development, mbo niveau 4',
            ],
            'internship' => [
                'label' => 'Ik zoek',
                'value' => 'Een BPV-stage als (junior) webdeveloper, bij voorkeur met PHP/Laravel of JavaScript',
            ],
            'availability' => [
                'label' => 'Beschikbaarheid',
                'value' => '[Vanaf maand jaar, X dagen per week]',
            ],
            'languages' => [
                'label' => 'Talen',
                'value' => 'Nederlands (moedertaal), Darija (moedertaal), Engels (basis), Frans (basis)',
            ],
        ],
    ],

    'skills' => [
        'eyebrow' => '02 — Skills',
        'title' => 'Waar ik mee werk',
        'intro' => 'Technieken die ik in schoolprojecten en eigen projecten heb gebruikt.',
        'groups' => [
            [
                'name' => 'Front-end',
                'items' => ['HTML', 'CSS', 'JavaScript (OOP/MVC)'],
            ],
            [
                'name' => 'Back-end',
                'items' => ['PHP', 'Laravel', 'Python', 'SQL'],
            ],
            [
                'name' => 'Tools',
                'items' => ['Git', 'GitHub', 'Composer', 'npm'],
            ],
        ],
    ],

    'footer' => [
        'made_with' => 'Gebouwd met Laravel, Blade en vanilla JavaScript.',
    ],

];
