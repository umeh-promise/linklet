#!/bin/sh
set -eu

port="${PORT:-10000}"

sed -i "s/^Listen 80$/Listen ${port}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf

if [ -n "${DATABASE_URL:-}" ]; then
    export DB_CONNECTION="${DB_CONNECTION:-pgsql}"
    export DB_URL="${DB_URL:-$DATABASE_URL}"
fi

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    database_file="${DB_DATABASE:-/var/lib/url-shortener/database.sqlite}"
    mkdir -p "$(dirname "$database_file")"
    touch "$database_file"
fi

php artisan config:clear
php artisan migrate --force
php artisan config:cache

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    chown www-data:www-data "$database_file"
fi

exec apache2-foreground
