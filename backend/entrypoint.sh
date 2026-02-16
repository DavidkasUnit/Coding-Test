#!/bin/sh
set -e

cd /var/www/html/app

if [ ! -d "vendor" ]; then
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

php bin/console cache:clear --env=prod || true

exec php-fpm -F
