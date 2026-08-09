param(
    [string]$Viewports = '390,768,1024,1280,1440',
    [string]$Pages = '',
    [ValidateSet('fr', 'en', 'ar')]
    [string]$Locale = 'fr'
)

$applicationRoot = (Get-Location).Path
$designSystemRoot = (Resolve-Path (Join-Path $applicationRoot '..\SoFood Tchad Design System')).Path
$productionServer = Start-Process -FilePath php -ArgumentList @('artisan', 'serve', '--host=127.0.0.1', '--port=8012') -WorkingDirectory $applicationRoot -WindowStyle Hidden -PassThru
$quotedDesignSystemRoot = '"' + $designSystemRoot + '"'
$prototypeServer = Start-Process -FilePath php -ArgumentList @('-S', '127.0.0.1:8013', '-t', $quotedDesignSystemRoot) -WorkingDirectory $designSystemRoot -WindowStyle Hidden -PassThru
Start-Sleep -Seconds 2

try {
    $env:SF_VIEWPORTS = $Viewports
    $env:SF_PAGES = $Pages
    $env:SF_LOCALE = $Locale
    node scripts/capture-fidelity.mjs
    exit $LASTEXITCODE
} finally {
    Remove-Item Env:SF_VIEWPORTS -ErrorAction SilentlyContinue
    Remove-Item Env:SF_PAGES -ErrorAction SilentlyContinue
    Remove-Item Env:SF_LOCALE -ErrorAction SilentlyContinue
    Stop-Process -Id $productionServer.Id -ErrorAction SilentlyContinue
    Stop-Process -Id $prototypeServer.Id -ErrorAction SilentlyContinue
}
