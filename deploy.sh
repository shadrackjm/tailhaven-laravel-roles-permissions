#!/usr/bin/env bash
# What Tailhaven runs on the server after every deploy (paste it into your host's
# "deploy script" box, for example Laravel Forge or Laravel Cloud).
set -e

composer install --no-dev --optimize-autoloader
npm ci && npm run build

php artisan migrate --force
php artisan rampart:sync      # the permissions in config/rampart.php, on every server

php artisan optimize
