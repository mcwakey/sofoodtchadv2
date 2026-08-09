php artisan migrate:fresh --seed --force
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

php artisan serve --host=127.0.0.1 --port=8011
