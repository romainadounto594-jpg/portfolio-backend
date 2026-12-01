#!/bin/sh
set -eu

port="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${port}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${port}>/" /etc/apache2/sites-available/000-default.conf

if [ "${PUBLIC_FILESYSTEM_DRIVER:-local}" = "local" ]; then
    storage_path="${PUBLIC_STORAGE_PATH:-/var/www/html/storage/app/public}"
    mkdir -p "$storage_path"
    chown -R www-data:www-data "$storage_path"
    php artisan storage:link --force
fi

php artisan migrate --force

exec "$@"
