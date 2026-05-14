#!/usr/bin/env bash
# LADYS AI — priorité 1 : base SQLite + migrations + seeders (Linux/macOS)
# Exécuter depuis le dossier backend :  bash scripts/init-dev-sqlite.sh

set -euo pipefail
cd "$(dirname "$0")/.."

mkdir -p database
touch database/database.sqlite

if [[ ! -f .env ]]; then
  cp .env.example .env
  php artisan key:generate --force
fi

php artisan migrate:fresh --seed --force
echo "OK — base SQLite prête (database/database.sqlite)."
