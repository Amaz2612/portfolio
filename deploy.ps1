<#
    Zet de laatste versie van main live op de server.

    Gebruik:  .\deploy.ps1

    Vereisten: een SSH-host "portfolio" in ~/.ssh/config, Node.js lokaal
    (de assets worden hier gebouwd, de server heeft geen Node).
    Gaat er op de server iets mis, dan gaat de site altijd weer online.
#>

$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot

$sshHost = 'portfolio'
$appDir  = '/var/www/portfolio'

function Step($text) { Write-Host "`n==> $text" -ForegroundColor Cyan }

# Stopt het script als het vorige externe commando (git, npm, ssh...) faalde.
function Assert-Success($what) {
    if ($LASTEXITCODE -ne 0) { throw "$what is mislukt (exitcode $LASTEXITCODE)." }
}

# 1. Alleen gecommitte code deployen
Step 'Git controleren'
if (git status --porcelain) {
    throw 'Er zijn nog ongecommitte wijzigingen. Commit of stash ze eerst.'
}
if ((git branch --show-current) -ne 'main') {
    throw 'Je zit niet op main. Deploy alleen vanaf main.'
}
git push origin main
Assert-Success 'git push'

# 2. Assets lokaal bouwen
Step 'Assets bouwen'
npm run build
Assert-Success 'npm run build'

# 3. Build inpakken en naar de server kopiëren
Step 'Build uploaden'
$archive = Join-Path $env:TEMP 'portfolio-build.tar.gz'
tar -czf $archive -C public build
Assert-Success 'tar'
scp -q $archive "${sshHost}:/tmp/portfolio-build.tar.gz"
Assert-Success 'scp'
Remove-Item $archive

# 4. Op de server: alles als www-data, zodat de bestandsrechten kloppen.
#    De trap zet de site weer online als een stap faalt.
Step 'Deployen op de server'
$remote = @"
set -euo pipefail
cd $appDir
A='sudo -u www-data'

trap 'echo "FOUT: deploy afgebroken, site gaat weer online." >&2; `$A php artisan up >/dev/null 2>&1 || true' ERR

`$A php artisan down --retry=15
`$A git pull --ff-only origin main
`$A env COMPOSER_MEMORY_LIMIT=-1 COMPOSER_HOME=/tmp/composer-www composer install --no-dev --optimize-autoloader --no-interaction

# Nieuwe build naast de oude uitpakken en dan omwisselen
`$A rm -rf public/build.new
`$A mkdir public/build.new
`$A tar -xzf /tmp/portfolio-build.tar.gz -C public/build.new --strip-components=1
`$A rm -rf public/build
`$A mv public/build.new public/build
rm -f /tmp/portfolio-build.tar.gz

`$A php artisan migrate --force
`$A php artisan config:cache
`$A php artisan route:cache
`$A php artisan view:cache
`$A php artisan event:cache
sudo systemctl reload php8.3-fpm

`$A php artisan up
trap - ERR
"@

# PowerShell stuurt Windows-regeleinden mee; die haalt tr eruit, anders snapt bash het script niet.
$remote | ssh $sshHost "tr -d '\r' | bash -s"
Assert-Success 'Deploy op de server'

Step 'Klaar: https://zakariaamazian.nl'
