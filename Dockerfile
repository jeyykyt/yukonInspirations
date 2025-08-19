# Dockerfile
# ──────────────────────────────────────────────────────────────────────────
# 1. Use PHP 8.2 FPM instead of 8.1
FROM php:8.2-fpm

# 2. Install system deps & PHP extensions (including zip support)
RUN apt-get update \
 && apt-get install -y \
      libonig-dev \
      libzip-dev \
      pkg-config \
      zip unzip git \
 && docker-php-ext-install pdo_mysql mbstring zip

# 3. Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

# 4. Set working directory
WORKDIR /var/www/html

# 5. Copy in application code
COPY . .

# 6. Install PHP dependencies (now OK on PHP 8.2+)
RUN composer install --no-dev --optimize-autoloader

# 7. Expose Laravel's built-in server port
EXPOSE 8000

# 8. Start the app with artisan serve
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
