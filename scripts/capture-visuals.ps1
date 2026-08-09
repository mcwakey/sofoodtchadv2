$visualDirectory = Join-Path (Get-Location) 'storage\app\visual'
New-Item -ItemType Directory -Force $visualDirectory | Out-Null

$server = Start-Process -FilePath php -ArgumentList @('artisan', 'serve', '--host=127.0.0.1', '--port=8012') -WorkingDirectory (Get-Location) -WindowStyle Hidden -PassThru
Start-Sleep -Seconds 2

try {
    npx playwright screenshot --browser chromium --full-page --viewport-size="1440,1000" "http://127.0.0.1:8012/?lang=fr" "storage/app/visual/home-desktop.png"
    npx playwright screenshot --browser chromium --full-page --viewport-size="390,844" "http://127.0.0.1:8012/?lang=fr" "storage/app/visual/home-mobile.png"
    npx playwright screenshot --browser chromium --full-page --viewport-size="390,844" "http://127.0.0.1:8012/?lang=ar" "storage/app/visual/home-ar-mobile.png"
} finally {
    Stop-Process -Id $server.Id -ErrorAction SilentlyContinue
}
