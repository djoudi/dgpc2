#!/usr/bin/env bash
set -euo pipefail
base=$(cd "$(dirname "$0")" && pwd)
target=${1:-gestock-app}
[[ ! -e "$target" ]] || { echo 'Destination existante'; exit 1; }
composer create-project laravel/laravel "$target" '^13.0' --no-interaction
cp -R "$base/overlay/." "$target/"
echo 'Configurer .env avec PostgreSQL puis php artisan migrate --seed et php artisan serve.'
