#!/bin/sh
set -e

cd /var/www/html/app

if [ ! -d "vendor" ]; then
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

php -r '
$dsn=getenv("DATABASE_URL");
$ok=false;
for ($i=0;$i<60;$i++){
  try { new PDO(str_replace("mysql://","mysql:host=", $dsn)); $ok=true; break; }
  catch (Throwable $e) { sleep(1); }
}
if(!$ok){ fwrite(STDERR,"DB not ready\n"); exit(1); }
' || true

php bin/console doctrine:migrations:migrate --no-interaction || true

php bin/console cache:clear --env=prod || true

exec php-fpm -F
