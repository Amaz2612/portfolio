<?php

/*
|--------------------------------------------------------------------------
| Teksten van het beheer (/admin)
|--------------------------------------------------------------------------
*/

return [

    'title' => 'Beheer',
    'nav' => [
        'projects' => 'Projecten',
        'messages' => 'Berichten',
        'view_site' => 'Bekijk site',
        'logout' => 'Uitloggen',
    ],

    'auth' => [
        'title' => 'Inloggen',
        'intro' => 'Log in om projecten en berichten te beheren.',
        'email' => 'E-mailadres',
        'password' => 'Wachtwoord',
        'remember' => 'Ingelogd blijven',
        'submit' => 'Inloggen',
        'failed' => 'Deze combinatie van e-mailadres en wachtwoord is onjuist.',
        'throttle' => 'Te veel inlogpogingen. Probeer het over :seconds seconden opnieuw.',
    ],

    'projects' => [
        'title' => 'Projecten',
        'new' => 'Nieuw project',
        'edit' => 'Project bewerken',
        'empty' => 'Er zijn nog geen projecten.',
        'created' => 'Project aangemaakt.',
        'updated' => 'Wijzigingen opgeslagen.',
        'deleted' => 'Project ":title" verwijderd.',
        'confirm_delete' => 'Weet je zeker dat je dit project en alle screenshots wilt verwijderen?',
        'published' => 'Online',
        'draft' => 'Verborgen',
        'columns' => [
            'title' => 'Titel',
            'role' => 'Rol',
            'screenshots' => 'Screenshots',
            'status' => 'Status',
            'order' => 'Volgorde',
            'actions' => 'Acties',
        ],
        'fields' => [
            'title' => 'Titel',
            'slug' => 'Slug (URL)',
            'slug_hint' => 'leeg = automatisch op basis van de titel',
            'summary' => 'Korte omschrijving',
            'summary_hint' => 'max. 300 tekens, zichtbaar op de projectkaart',
            'problem' => 'Het probleem',
            'solution' => 'De oplossing',
            'learnings' => 'Wat ik geleerd heb',
            'paragraph_hint' => 'lege regel = nieuwe alinea',
            'tech' => 'Technieken',
            'tech_hint' => 'gescheiden door komma\'s, bijv. PHP, Laravel, SQL',
            'role' => 'Rol',
            'role_note' => 'Toelichting rol',
            'role_note_hint' => 'bijv. "Samen met een medestudent"',
            'badge' => 'Label',
            'badge_hint' => 'optioneel, bijv. "Verdiepingsopdracht" (zichtbaar op de projectkaart)',
            'github_url' => 'GitHub-link',
            'demo_url' => 'Live demo-link',
            'sort_order' => 'Volgorde',
            'sort_order_hint' => 'laag = eerst',
            'is_published' => 'Zichtbaar op de website',
            'screenshots' => 'Screenshots toevoegen',
            'screenshots_hint' => 'jpg, png of webp, max. 4 MB per afbeelding',
            'current_screenshots' => 'Huidige screenshots',
            'caption' => 'Onderschrift (ook alt-tekst)',
            'delete_screenshot' => 'Verwijderen',
        ],
        'save' => 'Opslaan',
        'cancel' => 'Annuleren',
        'delete' => 'Verwijderen',
        'edit_action' => 'Bewerken',
        'view_action' => 'Bekijken',
    ],

    'messages' => [
        'title' => 'Contactberichten',
        'empty' => 'Nog geen berichten ontvangen.',
        'unread' => 'Nieuw',
        'from' => 'Van',
        'company' => 'Bedrijf',
        'received' => 'Ontvangen',
        'back' => 'Terug naar berichten',
        'reply' => 'Beantwoorden per e-mail',
        'delete' => 'Verwijderen',
        'deleted' => 'Bericht verwijderd.',
        'confirm_delete' => 'Weet je zeker dat je dit bericht wilt verwijderen?',
    ],

];
