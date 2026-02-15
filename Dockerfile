FROM php:8.4-fpm-alpine

# System deps
RUN apk add --no-cache \
    bash git unzip icu-dev libzip-dev oniguruma-dev postgresql-dev \
    && docker-php-ext-install intl zip opcache pdo pdo_pgsql \

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

RUN wget -qO- https://get.symfony.com/cli/installer | bash \
    && mv /root/.symfony5/bin/symfony /usr/local/bin/symfony