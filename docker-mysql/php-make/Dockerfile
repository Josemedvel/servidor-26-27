FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
        libpng-dev \
        libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath curl gd intl mbstring mysqli opcache pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

COPY apache-security.conf /etc/apache2/conf-available/development-security.conf
RUN a2enconf development-security
