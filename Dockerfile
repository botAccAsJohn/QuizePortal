# --- Stage 1: Backend Dependencies ---
FROM php:8.2-fpm-alpine AS backend-builder

WORKDIR /var/www

# Install system dependencies for PHP extensions
RUN apk add --no-cache \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip \
    oniguruma-dev \
    freetype-dev \
    libjpeg-turbo-dev

# Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy only composer files to leverage Docker cache
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# --- Stage 2: Frontend Assets ---
FROM node:20-alpine AS frontend-builder

WORKDIR /var/www
COPY package.json package-lock.json ./
RUN npm install

COPY . .
RUN npm run build

# --- Stage 3: Final Production Image ---
FROM php:8.2-fpm-alpine

WORKDIR /var/www

# Install production-only system dependencies
RUN apk add --no-cache \
    libpng \
    libxml2 \
    oniguruma \
    freetype \
    libjpeg-turbo

# Copy PHP extensions and config from backend-builder
# Note: In Alpine, we need to be careful with extension paths
COPY --from=backend-builder /usr/local/lib/php/extensions /usr/local/lib/php/extensions
COPY --from=backend-builder /usr/local/etc/php/conf.d /usr/local/etc/php/conf.d

# Copy application code
COPY . .

# Copy vendor from backend-builder and assets from frontend-builder
COPY --from=backend-builder /var/www/vendor ./vendor
COPY --from=frontend-builder /var/www/public/build ./public/build

# Finalize Composer (autoloader and scripts)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer dump-autoload --optimize --no-dev

# Set permissions
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

USER www-data

EXPOSE 9000
CMD ["php-fpm"]
