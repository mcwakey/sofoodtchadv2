$e2eDatabase = Join-Path (Get-Location) 'database\e2e.sqlite'

# Playwright must never rebuild the developer's configured database. These
# environment variables are inherited by the Laravel server started below.
$env:APP_ENV = 'testing'
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = $e2eDatabase
$env:CACHE_STORE = 'array'
$env:SESSION_DRIVER = 'file'
$env:QUEUE_CONNECTION = 'sync'
$env:MAIL_MAILER = 'array'
$env:ADMIN_NAME = 'Control Room E2E Administrator'
$env:ADMIN_EMAIL = 'control-room-e2e@sofood.test'
$env:ADMIN_PASSWORD = 'SoFood-E2E-Only!2026'

if (Test-Path -LiteralPath $e2eDatabase) {
    Remove-Item -LiteralPath $e2eDatabase -Force
}
New-Item -ItemType File -Path $e2eDatabase -Force | Out-Null

php artisan config:clear
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

php artisan migrate:fresh --seed --force
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

php artisan serve --host=127.0.0.1 --port=8011
