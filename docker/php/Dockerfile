FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    bash \
    curl \
    zip \
    unzip \
    oniguruma-dev \
    libpng-dev

RUN docker-php-ext-install pdo_mysql mbstring

WORKDIR /var/www/html
