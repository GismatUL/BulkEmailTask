FROM php:8.3-fpm-alpine AS app

# System deps
RUN apk add --no-cache \
    bash git curl tzdata zip unzip icu-dev oniguruma-dev \
    libpng-dev libjpeg-turbo-dev freetype-dev libzip-dev \
    mariadb-connector-c-dev

# PHP extensions (common for Laravel + queues)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j$(nproc) \
    pdo_mysql bcmath intl gd mbstring zip exif pcntl \
 && pecl install redis \
 && docker-php-ext-enable redis

# Opcache (recommended)
RUN docker-php-ext-install opcache

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Allow container to run as non-root
RUN addgroup -g 1000 www && adduser -G www -g www -s /bin/sh -D www

# Copy only composer files first for build cache
COPY --chown=www:www composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-progress

# Copy the rest of the app
COPY --chown=www:www . .

# Ensure writable dirs
RUN mkdir -p storage bootstrap/cache \
 && chown -R www:www storage bootstrap/cache

USER www

# Default process (php-fpm; nginx runs in a separate container)
CMD ["php-fpm"]
