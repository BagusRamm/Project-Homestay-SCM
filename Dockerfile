FROM php:8.4-apache

# Install system dependencies & PHP extensions for Laravel + MySQL
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libzip-dev \
    && docker-php-ext-install pdo_mysql zip \
    && a2enmod rewrite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Configure Apache DocumentRoot to Laravel public/
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy application source
COPY . .

# Install PHP dependencies (production)
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Ensure writable directories for Laravel storage & cache
RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/app/public/rooms storage/app/private/payments bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080

# Bind Apache to Railway's dynamic $PORT, link storage, migrate & seed, then start Apache
CMD ["sh", "-c", "PORT=${PORT:-8080}; sed -ri \"s/Listen [0-9]+/Listen ${PORT}/g\" /etc/apache2/ports.conf; sed -ri \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf; php artisan storage:link --force || true; (php artisan migrate --force && php artisan db:seed --force) || echo 'WARNING: migrate/seed skipped - check DB env vars'; php artisan config:clear; php artisan route:cache || true; php artisan view:cache || true; exec apache2-foreground"]
