# Script para copiar archivos PHP de la carpeta api a Apache XAMPP

$scriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path
$projectApiPath = Join-Path $scriptDir 'api'
$apachePath = 'C:\xampp\htdocs\escuela_api'

if (-not (Test-Path $projectApiPath)) {
    Write-Error "No se encontro la carpeta de la API en: $projectApiPath"
    exit 1
}

if (-not (Test-Path $apachePath)) {
    Write-Host "Creando carpeta de despliegue: $apachePath" -ForegroundColor Yellow
    New-Item -ItemType Directory -Path $apachePath -Force | Out-Null
}

Write-Host "Copiando archivos API desde $projectApiPath a $apachePath..." -ForegroundColor Green
Get-ChildItem -Path $projectApiPath -Filter '*.php' -File | ForEach-Object {
    Copy-Item -Path $_.FullName -Destination $apachePath -Force
    Write-Host "Archivo $_.Name copiado" -ForegroundColor Green
}

Write-Host "" 
Write-Host "Verificando sintaxis PHP de los archivos copiados..." -ForegroundColor Cyan
Get-ChildItem -Path $apachePath -Filter '*.php' -File | ForEach-Object {
    php -l $_.FullName
}

Write-Host "" 
Write-Host "==========================================" -ForegroundColor Green
Write-Host "Archivos desplegados en XAMPP correctamente." -ForegroundColor Green
Write-Host "Asegurate de que Apache este iniciado en XAMPP." -ForegroundColor Green
Write-Host "==========================================" -ForegroundColor Green
