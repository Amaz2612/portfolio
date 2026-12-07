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
    'new_tab' => 'opent in een nieuw tabblad',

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

    'theme' => [
        'to_light' => 'Schakel naar licht thema',
        'to_dark' => 'Schakel naar donker thema',
    ],

    'hero' => [
        'greeting' => 'Hoi, ik ben',
        'role' => 'Stagiair Software Development',
        'location' => 'Tiel',
        'license' => 'Rijbewijs B',
        'photo_alt' => 'Zakaria Amazian',
        'pitch' => 'Ik bouw webapplicaties met Laravel, PHP en JavaScript en vind het mooi om een idee om te zetten in werkende, nette code. Ik zoek een BPV-stage waar ik kan meebouwen aan echte projecten en veel kan leren van een ervaren team.',
        'cta_projects' => 'Bekijk projecten',
        'cta_github' => 'GitHub',
        'cta_cv' => 'Download CV',
        'cta_cv_view' => 'Bekijk CV',
        'available' => 'Beschikbaar voor stage',
    ],

    'about' => [
        'eyebrow' => '01 — Over mij',
        'title' => 'Over mij',
        'text' => [
            'Ik ben student Software Development aan ROC Rivor in Tiel en zoek een stageplek waar ik mijn programmeervaardigheden verder kan ontwikkelen en kan leren hoe software in een professionele werkomgeving wordt gebouwd. Ik heb ervaring opgedaan met HTML, CSS en JavaScript en heb daarnaast gewerkt aan schoolprojecten met PHP, Laravel en Python. Ik ben leergierig, werk graag aan praktische opdrachten en vind het belangrijk om nette, begrijpelijke code te schrijven.',
        ],
        'personal_skills_title' => 'Persoonlijke vaardigheden',
        'personal_skills' => ['Leergierig', 'Nauwkeurig en gestructureerd', 'Goed in samenwerken', 'Open voor feedback', 'Betrouwbaar'],
        'facts' => [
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
                'value' => 'Nederlands (vloeiend), Engels (vloeiend), Marokkaans Arabisch (vloeiend)',
            ],
            'interests' => [
                'label' => 'Interesses',
                'value' => 'Software en technologie, auto\'s, voetbal, kickboksen en krachttraining',
            ],
        ],

        // Tijdlijnen: meest recent bovenaan
        'education' => [
            'title' => 'Opleiding',
            'items' => [
                ['title' => 'Software Development (mbo 4)', 'place' => 'ROC Rivor, Tiel', 'period' => 'Lopend'],
                ['title' => 'VMBO-TL', 'place' => 'Lingecollege, Tiel', 'period' => '2018 – 2023'],
            ],
        ],
        'experience' => [
            'title' => 'Werkervaring',
            'items' => [
                [
                    'title' => 'Magazijnmedewerker',
                    'place' => 'Picnic',
                    'period' => 'Mei [JAAR] – heden',
                    'text' => 'Nauwkeurig werken volgens vaste procedures, inclusief kwaliteitscontrole.',
                ],
                [
                    'title' => 'Vakkenvuller',
                    'place' => 'Jumbo',
                    'period' => 'Feb 2023 – mei 2023',
                    'text' => 'Klanten helpen en zelfstandig werken.',
                ],
                [
                    'title' => 'Pizzabakker',
                    'place' => 'New York Pizza',
                    'period' => 'Nov 2021 – okt 2022',
                    'text' => 'Georganiseerd werken onder tijdsdruk en samenwerken in een team.',
                ],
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
                'items' => ['HTML', 'CSS', 'JavaScript'],
            ],
            [
                'name' => 'Back-end',
                'items' => ['PHP', 'Laravel', 'Python', 'Flask'],
            ],
            [
                'name' => 'Concepten',
                'items' => ['CRUD', 'MVC', 'REST API\'s', 'LocalStorage'],
            ],
            [
                'name' => 'Tools',
                'items' => ['Git', 'GitHub', 'Postman'],
            ],
        ],
    ],

    'projects' => [
        'eyebrow' => '03 — Projecten',
        'title' => 'Projecten',
        'intro' => 'Een selectie van projecten waar ik aan gewerkt heb. Klik op een project voor het hele verhaal.',
        'empty' => 'Er staan nog geen projecten online.',
        'role' => 'Rol',
        'tech' => 'Technieken',
        'view' => 'Bekijk project',
        'github' => 'Code op GitHub',
        'demo' => 'Live demo',
        'back' => 'Terug naar alle projecten',
        'problem' => 'Het probleem',
        'solution' => 'De oplossing',
        'learnings' => 'Wat ik geleerd heb',
        'screenshots' => 'Screenshots',
        'no_screenshots' => 'Screenshots volgen binnenkort.',
        'screenshot_alt' => 'Screenshot van :title',
        'previous' => 'Vorig project',
        'next' => 'Volgend project',
        'more' => 'Meer projecten',

        // Filter boven de projectenlijst
        'filter' => [
            'label' => 'Projecten filteren',
            'all' => 'Alles',
            'empty' => 'Geen projecten in deze categorie.',
        ],

        // Projecten die nog in ontwikkeling zijn
        'in_development' => 'In ontwikkeling',
        'progress' => 'Voortgang',
        'expected' => 'Verwacht: :date',
        'expected_label' => 'Verwachte oplevering',
        'follow_progress' => 'Volg de voortgang op GitHub',
        'repo_soon' => 'Repository volgt binnenkort',
        'building' => 'Wat ik ga bouwen',
        'want_to_learn' => 'Wat ik wil leren',
        'roadmap' => 'Roadmap',
        'roadmap_done' => 'Klaar',
        'roadmap_open' => 'Nog te doen',
    ],

    'github' => [
        'eyebrow' => '04 — GitHub',
        'title' => 'Recent op GitHub',
        'intro' => 'Mijn openbare repositories, automatisch opgehaald via de GitHub API.',
        'no_description' => 'Geen beschrijving.',
        'stars' => '{0} Geen sterren|{1} 1 ster|[2,*] :count sterren',
        'updated' => 'Bijgewerkt :date',
        'language' => 'Taal',
        'view_profile' => 'Bekijk mijn GitHub-profiel',
        'fallback' => 'De repositories kunnen op dit moment niet geladen worden. Je vindt al mijn code direct op GitHub.',
        'empty' => 'Er staan nog geen openbare repositories op mijn profiel.',
    ],

    'contact' => [
        'eyebrow' => '05 — Contact',
        'title' => 'Laten we kennismaken',
        'intro' => 'Heeft jouw bedrijf een stageplek voor een gemotiveerde Software Development-student? Stuur me een bericht, ik reageer binnen twee werkdagen.',
        'name' => 'Naam',
        'email' => 'E-mailadres',
        'company' => 'Bedrijf',
        'optional' => 'optioneel',
        'message' => 'Bericht',
        'submit' => 'Verstuur bericht',
        'success' => 'Bedankt voor je bericht! Ik neem zo snel mogelijk contact met je op.',
        'has_errors' => 'Controleer de gemarkeerde velden en probeer het opnieuw.',
        'too_many' => 'Je hebt al een aantal berichten verstuurd. Probeer het over een uur opnieuw.',
    ],

    'footer' => [
        'made_with' => 'Gebouwd met Laravel, Blade en vanilla JavaScript.',
    ],

];
