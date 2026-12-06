FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git curl unzip \
    libpq-dev libzip-dev libicu-dev \
    libbrotli-dev \
    && docker-php-ext-install \
    pdo_pgsql pgsql zip intl opcache bcmath pcntl \
    && pecl install swoole \
    && docker-php-ext-enable swoole \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
