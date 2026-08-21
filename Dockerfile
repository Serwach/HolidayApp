FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libonig-dev \
    libpq-dev \
    zip \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd --with-jpeg --with-freetype

RUN docker-php-ext-install \
    pdo_pgsql \
    pgsql \
    mbstring \
    bcmath \
    exif \
    pcntl \
    gd \
    zip

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions redis

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

RUN install-php-extensions xdebug
RUN { \
    echo 'xdebug.mode=debug,develop'; \
    echo 'xdebug.start_with_request=trigger'; \
    echo 'xdebug.client_host=host.docker.internal'; \
    echo 'xdebug.client_port=9003'; \
    echo 'xdebug.idekey=VSCODE'; \
} > /usr/local/etc/php/conf.d/xdebug.ini

ARG WWWUSER=1000
ARG WWWGROUP=1000
RUN usermod -u ${WWWUSER} www-data && groupmod -g ${WWWGROUP} www-data

RUN mkdir -p /var/www/.config/psysh && chown -R www-data:www-data /var/www/.config

WORKDIR /var/www/html

USER www-data
