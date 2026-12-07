<?php

namespace Database\Seeders;

use App\Enums\ProjectRole;
use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Database\Seeder;

/**
 * Vult de database met mijn projecten. Daarna kun je ze aanpassen via /admin.
 * updateOrCreate op slug zorgt dat je de seeder vaker kunt draaien zonder dubbele projecten.
 *
 * Teksten tussen [vierkante haken] zijn placeholders die ik nog moet invullen.
 */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $github = 'https://github.com/'.config('portfolio.github.username', 'GITHUB_USERNAME');

        $projects = [
            // --- Afgerond ---
            [
                'title' => 'QuoteVault',
                'slug' => 'quotevault',
                'summary' => 'Webapp om quotes te ontdekken, doorzoeken en bewaren. Gebouwd in vanilla JavaScript met OOP en een MVC-architectuur.',
                'problem' => 'Voor het schoolproject "JS OOP en MVC" moest ik een complete front-end applicatie bouwen zonder framework. De uitdaging was om de code zo op te delen dat data, weergave en logica los van elkaar staan, zodat de app overzichtelijk en uitbreidbaar blijft.',
                'solution' => "QuoteVault haalt quotes op via de DummyJSON-API. Je ziet elke dag een vaste quote van de dag, kunt een willekeurige quote ophalen, zoeken op woord of auteur (met paginering) en favorieten bewaren met een persoonlijke notitie.\n\nDe code is opgedeeld volgens MVC: models regelen de data, de API en LocalStorage (zonder DOM-code), views bouwen de HTML op en geven gebruikersacties door, en controllers koppelen die twee. Als de API niet bereikbaar is, valt de app terug op een reservekopie van quotes.",
                'learnings' => 'Ik heb geleerd hoe je met klassen en ES-modules een applicatie opbouwt en waarom het scheiden van verantwoordelijkheden (MVC) het makkelijker maakt om fouten te vinden en features toe te voegen. Daarnaast heb ik gewerkt met fetch en async/await, LocalStorage, en het netjes afhandelen van fouten wanneer een externe API faalt. Met Git heb ik mijn voortgang stap voor stap vastgelegd.',
                'tech' => ['JavaScript', 'OOP', 'MVC', 'API', 'LocalStorage', 'Git'],
                'role' => ProjectRole::Solo,
                'role_note' => 'Individueel schoolproject',
                'badge' => null,
                'status' => ProjectStatus::Completed,
                'github_url' => $github.'/quotevault',
                'sort_order' => 1,
            ],
            [
                'title' => 'Formulierensysteem Digikrachtig',
                'slug' => 'formulierensysteem-digikrachtig',
                'summary' => 'Formulierensysteem waarmee ca. 2.500 stagiairs bij hun stagebedrijf een vragenlijst over digitale vaardigheden invullen.',
                'problem' => 'Digikrachtig Rivierenland wil weten hoe digitaal vaardig bedrijven in de regio zijn, op onderwerpen als Microsoft 365, de website, social media, AI en kenniscafés. Ongeveer 2.500 stagiairs van ROC Rivor vullen daarvoor een vragenlijst in bij hun stagebedrijf. Daar was een betrouwbaar systeem voor nodig dat veel inzendingen veilig opslaat.',
                'solution' => "Samen met een medestudent heb ik het formulier en de opslag in de database gebouwd, in PHP zonder framework met MySQL/MariaDB. De opdrachtgever kan de antwoorden bekijken op een beheerpagina. Namen van studenten worden versleuteld opgeslagen.\n\nHet inloggen met een eenmalige code (OTP) werd door een externe partij geleverd; wij hebben ons formulier daarop aangesloten.",
                'learnings' => 'Dit was mijn eerste project voor een echte opdrachtgever en met echte gebruikers. Ik heb geleerd hoe je een database-structuur ontwerpt, hoe je invoer valideert en hoe je gevoelige gegevens beschermt. Ook heb ik ervaren hoe je in een team werkt met Git en hoe je je code laat aansluiten op een onderdeel dat iemand anders bouwt.',
                'tech' => ['Formulieren', 'Database', 'Teamwork', 'Git'],
                'role' => ProjectRole::Team,
                'role_note' => 'Samen met een medestudent',
                'badge' => null,
                'status' => ProjectStatus::Completed,
                'github_url' => $github.'/digikrachtig-formulier',
                'sort_order' => 2,
            ],
            [
                'title' => 'Film Beheer App',
                'slug' => 'film-beheer-app',
                'summary' => 'Webapp in Python en Flask om films toe te voegen, te bewerken, te zoeken en te verwijderen, met tests via GitHub Actions.',
                'problem' => 'Voor de verdiepingsopdracht Software Development in Python moest ik een webapplicatie bouwen waarmee gebruikers een filmcollectie kunnen beheren. De app moest invoer betrouwbaar controleren en de code moest goed testbaar zijn.',
                'solution' => "Een Flask-webapp met Jinja2-templates waarin je films kunt toevoegen, bewerken, zoeken en verwijderen. De gegevens worden opgeslagen in een JSON-bestand.\n\nEen Film-class bevat de gegevens van een film, en de opslag zit in een aparte laag, zodat de rest van de app niet hoeft te weten hoe de data wordt bewaard. Alle invoer wordt server-side gevalideerd. Tests met pytest draaien automatisch via GitHub Actions bij elke push.",
                'learnings' => 'Ik heb geleerd hoe je een webapp bouwt met Flask en Jinja2, en hoe je met OOP de logica scheidt van de opslag. Daarnaast heb ik geoefend met server-side validatie, het schrijven van tests met pytest en het automatisch draaien van die tests met GitHub Actions (CI).',
                'tech' => ['Python', 'Flask', 'Jinja2', 'JSON', 'OOP', 'pytest', 'GitHub Actions'],
                'role' => ProjectRole::Solo,
                'role_note' => 'Individuele schoolopdracht',
                'badge' => 'Verdiepingsopdracht',
                'status' => ProjectStatus::Completed,
                'github_url' => $github.'/film-beheer-app',
                'sort_order' => 3,
            ],
            [
                'title' => 'Deze portfoliowebsite',
                'slug' => 'portfoliowebsite',
                'summary' => 'Deze website: een portfolio in Laravel met Blade, eigen CSS en vanilla JavaScript, met projectbeheer, GitHub-koppeling en tests.',
                'problem' => 'Als student die een stage zoekt wil ik stagebedrijven snel laten zien wat ik kan. Een statische pagina is niet genoeg: ik wil projecten zelf kunnen beheren en laten zien dat ik een complete Laravel-applicatie kan bouwen.',
                'solution' => "Een Laravel-applicatie met Blade-templates, eigen CSS (zonder framework) en vanilla JavaScript-modules. Projecten staan in een SQLite-database en beheer ik via een beveiligd admin-gedeelte met CRUD en screenshot-upload. Mijn openbare GitHub-repo's worden via de GitHub REST API opgehaald en een uur gecachet.\n\nHet contactformulier gebruikt een Form Request voor validatie, een honeypot en rate limiting tegen spam, en verstuurt een e-mail via Laravel Mail. Feature-tests controleren de belangrijkste onderdelen.",
                'learnings' => 'Ik heb geleerd hoe de onderdelen van Laravel samenwerken: routes, controllers, Eloquent, Form Requests, Mail, Cache en de HTTP-client. Ook heb ik geoefend met toegankelijkheid, responsive design met CSS grid en het schrijven van feature-tests met PHPUnit en Http::fake().',
                'tech' => ['Laravel', 'PHP', 'Blade', 'CSS', 'JavaScript', 'SQLite', 'PHPUnit'],
                'role' => ProjectRole::Solo,
                'role_note' => 'Eigen project',
                'badge' => null,
                'status' => ProjectStatus::Completed,
                'github_url' => $github.'/portfolio',
                'sort_order' => 4,
            ],

            // --- In ontwikkeling ---
            [
                'title' => '[NAAM LARAVEL-PROJECT]',
                'slug' => 'laravel-project',
                'summary' => '[PLACEHOLDER: korte omschrijving van het Laravel-project]',
                'problem' => null,
                'solution' => '[PLACEHOLDER: wat ga ik bouwen?]',
                'learnings' => '[PLACEHOLDER: wat wil ik leren?]',
                'tech' => ['Laravel', 'PHP', 'Eloquent', 'MySQL'],
                'role' => ProjectRole::Solo,
                'role_note' => null,
                'badge' => null,
                'status' => ProjectStatus::InDevelopment,
                'progress' => null, // wordt berekend uit de roadmap
                'verwachte_oplevering' => 'Januari 2027',
                'roadmap' => [
                    ['taak' => 'Database-ontwerp en migrations', 'klaar' => true],
                    ['taak' => 'Models en relaties met Eloquent', 'klaar' => false],
                    ['taak' => 'CRUD met resource controllers en validatie', 'klaar' => false],
                    ['taak' => 'Authenticatie en autorisatie', 'klaar' => false],
                    ['taak' => 'Feature-tests', 'klaar' => false],
                ],
                'github_url' => null, // repository volgt
                'sort_order' => 5,
            ],
            [
                'title' => '[NAAM POSTMAN-PROJECT]',
                'slug' => 'postman-project',
                'summary' => '[PLACEHOLDER: korte omschrijving van het Postman-project]',
                'problem' => null,
                'solution' => '[PLACEHOLDER: wat ga ik bouwen?]',
                'learnings' => '[PLACEHOLDER: wat wil ik leren?]',
                'tech' => ['REST API', 'Postman', 'JSON', 'HTTP', 'API-testing'],
                'role' => ProjectRole::Solo,
                'role_note' => null,
                'badge' => null,
                'status' => ProjectStatus::InDevelopment,
                'progress' => 42, // handmatig ingesteld (anders berekend uit de roadmap)
                'verwachte_oplevering' => 'Januari 2027',
                'roadmap' => [
                    ['taak' => 'Endpoints in kaart brengen', 'klaar' => true],
                    ['taak' => 'Postman-collection met alle requests', 'klaar' => false],
                    ['taak' => 'Environments en variabelen (dev/prod)', 'klaar' => false],
                    ['taak' => 'Test-scripts per request (statuscodes, response-velden)', 'klaar' => false],
                    ['taak' => 'Gepubliceerde API-documentatie', 'klaar' => false],
                ],
                'github_url' => null,
                'sort_order' => 6,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
