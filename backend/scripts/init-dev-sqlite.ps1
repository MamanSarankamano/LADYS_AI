# LADYS AI — priorité 1 : base SQLite + migrations + seeders (Windows)
# Exécuter depuis le dossier backend :  .\scripts\init-dev-sqlite.ps1

$ErrorActionPreference = "Stop"
Set-Location (Join-Path $PSScriptRoot "..")

if (-not (Test-Path "database")) {
    New-Item -ItemType Directory -Path "database" | Out-Null
}
if (-not (Test-Path "database\database.sqlite")) {
    New-Item -ItemType File -Path "database\database.sqlite" | Out-Null
}

if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
    php artisan key:generate --force
}

php artisan migrate:fresh --seed --force
Write-Host "OK — base SQLite prête (database/database.sqlite)."
