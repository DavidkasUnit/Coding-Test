FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    bash git unzip icu-dev libzip-dev oniguruma-dev \
  && docker-php-ext-install intl zip opcache pdo pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html/app

COPY entrypoint.sh /entrypoint.sh
RUN sed -i 's/\r$//' /entrypoint.sh && chmod +x /entrypoint.sh
CMD ["/entrypoint.sh"]

RUN addgroup -g 1000 app && adduser -G app -g app -s /bin/sh -D -u 1000 app \
  && chown -R app:app /var/www/html
USER app




