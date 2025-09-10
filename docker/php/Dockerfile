FROM php:8.2-fpm

# Installer extensions utiles pour Symfony
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libicu-dev \
    libpq-dev \
    && docker-php-ext-install \
       intl \
       pdo \
       pdo_mysql \
       opcache

# Installer Composer depuis l’image officielle
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
