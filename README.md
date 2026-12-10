# Portfolio – Zakaria

Mijn persoonlijke portfoliowebsite. Ik ben mbo-4 student **Software Development** en zoek een stageplek (BPV). Op deze site laat ik zien wat ik kan: mijn projecten, mijn skills en mijn openbare code op GitHub.

![Screenshot van de homepage](docs/screenshot.png)

## Functionaliteit

- **One-pager** met hero, over mij, skills, projecten, GitHub-repo's en contact
- **Projectpagina's** (`/projecten/{slug}`) met probleem, oplossing, wat ik geleerd heb en screenshots
- **Projectstatus**: projecten zijn *afgerond* of *in ontwikkeling*. Projecten in ontwikkeling tonen een voortgangsbalk (handmatig of berekend uit de roadmap), een roadmap-checklist en de verwachte oplevering. Filterknoppen (Alles · Afgerond · In ontwikkeling) werken met én zonder JavaScript.
- **GitHub-integratie**: mijn openbare repo's worden opgehaald via de GitHub REST API en een uur gecachet. Is de API niet bereikbaar, dan zie je een nette fallback in plaats van een foutmelding.
- **Contactformulier** met server-side validatie, CSRF-bescherming, honeypot en rate limiting (max. 5 per uur per IP). Berichten worden opgeslagen en per e-mail doorgestuurd.
- **Beheer** (`/admin`): projecten toevoegen, bewerken en verwijderen (inclusief screenshot-upload) en contactberichten lezen
- **Cv** downloaden via `/cv` (als `CV_Zakaria_Amazian.pdf`) of bekijken in de browser via `/cv/bekijken`; vervangen via `/admin/cv`
- **Licht/donker thema** (keuze wordt onthouden), subtiele scroll-animaties met respect voor `prefers-reduced-motion`
- **Toegankelijk en responsive**: semantische HTML, skip-link, focus-states, toetsenbordnavigatie, mobile-first CSS
- **SEO**: title en meta description per pagina, Open Graph-tags, `sitemap.xml` en `robots.txt`

## Gebruikte technieken

| Onderdeel  | Techniek                                                                    |
| ---------- | --------------------------------------------------------------------------- |
| Back-end   | PHP 8.2+, Laravel 12 (Eloquent, Form Requests, Mail, Cache, HTTP-client)    |
| Front-end  | Blade-templates, eigen CSS (custom properties, grid/flexbox), vanilla JS (ES-modules) |
| Database   | SQLite                                                                      |
| Build      | Vite                                                                        |
| Tests      | PHPUnit feature-tests, `Http::fake()`, `Mail::fake()`, `Storage::fake()`    |
| Codestijl  | Laravel Pint                                                                |

Bewust **geen** CSS-framework (Tailwind/Bootstrap) en **geen** JS-framework: alles is zelf geschreven, zodat de code laat zien wat ik zelf beheers.

## Projectstructuur

```
app/
├── Enums/ProjectRole.php              # Solo/Team
├── Http/
│   ├── Controllers/                   # publieke controllers
│   │   └── Admin/                     # beheer: auth, projecten, berichten
│   └── Requests/                      # validatie (ContactRequest, Admin/ProjectRequest, Admin/LoginRequest)
├── Mail/ContactMessageReceived.php
├── Models/                            # Project, ProjectScreenshot, ContactMessage, User
└── Services/GitHub/                   # GitHubService + Repository (API-koppeling)
config/portfolio.php                   # persoonlijke instellingen (uit .env)
lang/nl/                               # ALLE teksten van de site (site.php, admin.php, validation.php)
resources/
├── css/                               # tokens, base, components, sections, admin
├── js/modules/                        # nav, theme, reveal, confirm
└── views/
    ├── components/                    # layouts, project-card, form-field, icon, prose
    ├── sections/                      # secties van de homepage
    ├── projects/show.blade.php
    └── admin/
tests/Feature/                         # feature-tests
```

## Installatie (lokaal)

Benodigd: PHP 8.2+ (met de extensies `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`), Composer en Node.js 20+.

```bash
git clone https://github.com/Amaz2612/portfolio.git
cd portfolio

composer install
npm install

cp .env.example .env          # Windows (cmd): copy .env.example .env
php artisan key:generate
```

Vul in `.env` minimaal deze waarden in:

```dotenv
CONTACT_EMAIL=jouw@email.nl
GITHUB_USERNAME=jouw-github-naam
ADMIN_EMAIL=jouw@email.nl
ADMIN_PASSWORD=een-sterk-wachtwoord
```

Maak daarna de database aan, vul hem met de projecten en het admin-account, en bouw de assets:

```bash
php artisan migrate --seed    # maakt database/database.sqlite aan als die nog niet bestaat
php artisan storage:link      # maakt geüploade screenshots en het cv publiek bereikbaar
npm run build                 # of `npm run dev` tijdens het ontwikkelen
php artisan serve
```

Open http://127.0.0.1:8000. Het beheer vind je op http://127.0.0.1:8000/admin.

E-mails worden in development niet echt verstuurd: met `MAIL_MAILER=log` komen ze in `storage/logs/laravel.log`.

### Tests draaien

```bash
php artisan test
```

De tests gebruiken een SQLite-database in het geheugen en doen nooit echte requests naar GitHub (`Http::preventStrayRequests()`).

## Teksten aanpassen

- **Teksten van de site** staan in [`lang/nl/site.php`](lang/nl/site.php): hero, over mij, skills, contact, enz.
- **Persoonlijke gegevens** (naam, e-mail, LinkedIn, GitHub) staan in `.env` en worden gelezen via [`config/portfolio.php`](config/portfolio.php).
- **Projecten** beheer je via `/admin`. De beginprojecten staan in [`database/seeders/ProjectSeeder.php`](database/seeders/ProjectSeeder.php).
- **Cv**: upload een nieuwe PDF via `/admin/cv`. Het bestand staat in `storage/app/public/cv/CV_Zakaria_Amazian.pdf` en wordt bewust **niet** meegecommit (er staan contactgegevens in). Upload het cv na een deploy dus opnieuw via het beheer; zolang er geen cv is, worden de cv-knoppen niet getoond.

## Deployment

De site staat live op **https://zakariaamazian.nl** (Ubuntu-VPS met Nginx, PHP-FPM 8.3 en Let's Encrypt).

Een update zet ik live met:

```powershell
.\deploy.ps1
```

Het script controleert dat alles gecommit is, pusht naar `main`, bouwt de assets lokaal en uploadt ze. Daarna voert het op de server `git pull`, `composer install`, de migraties en het opnieuw opbouwen van de caches uit, in onderhoudsmodus. Gaat er iets mis, dan komt de site automatisch weer online. Het script verwacht een SSH-host `portfolio` in `~/.ssh/config`.

### Zelf installeren

De site draait op elke host met PHP 8.2+ (bijv. een VPS, Laravel Forge, Ploi of shared hosting met SSH).

1. Zet de code op de server (bijv. `git clone`) en wijs de **document root naar de map `public/`**.
2. Installeer de dependencies en bouw de assets:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build      # of bouw lokaal en upload public/build
   ```
3. Maak `.env` aan op basis van `.env.example` en zet in elk geval:
   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://jouwdomein.nl
   MAIL_MAILER=smtp              # plus MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD
   MAIL_FROM_ADDRESS=noreply@jouwdomein.nl
   ```
4. Eenmalig:
   ```bash
   php artisan key:generate
   php artisan migrate --seed --force
   php artisan storage:link
   ```
5. Bij elke deploy:
   ```bash
   php artisan migrate --force
   php artisan optimize          # cachet config, routes en views
   ```
6. Zorg dat de webserver kan schrijven in `storage/`, `bootstrap/cache/` en `database/` (SQLite heeft schrijfrechten op de map nodig, niet alleen op het bestand).

> Let op: na `php artisan optimize` worden wijzigingen in `.env` pas actief na nog een keer `php artisan optimize` (of `php artisan optimize:clear`).

## Nog in te vullen

Deze placeholders moet ik nog aanpassen:

- [ ] `LINKEDIN_URL` in `.env` (de LinkedIn-link verschijnt automatisch zodra hij is ingevuld)
- [ ] Repository `film-beheer-app` openbaar maken op GitHub (de link geeft nu een 404), of de link aanpassen in het beheer
- [ ] Projectteksten in het beheer nalopen, met name de technieken van Formulierensysteem Digikrachtig en de rol bij Film Beheer App
- [ ] Screenshots van mijn projecten uploaden via `/admin`
- [ ] Projecten in ontwikkeling invullen via `/admin`: de omschrijvingen (`[PLACEHOLDER: ...]`). Zodra er een repository is, de GitHub-link invullen.
- [ ] Beschrijvingen toevoegen aan mijn repo's op GitHub (die worden in de GitHub-sectie getoond)
- [x] SMTP-gegevens instellen voor productie

## Licentie

De code is vrij te bekijken. De teksten en afbeeldingen zijn van mij en mogen niet zonder toestemming hergebruikt worden.
