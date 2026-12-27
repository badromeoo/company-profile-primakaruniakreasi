FROM composer:2 AS composer_vendor

WORKDIR /app

COPY composer.json composer.lock ./

RUN composer install \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --no-interaction \
        --no-progress \
        --ignore-platform-reqs

FROM node:24-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json .npmrc ./

RUN npm ci --no-audit --no-fund

COPY resources ./resources
COPY vite.config.js postcss.config.js tailwind.config.js ./
COPY --from=composer_vendor /app/vendor ./vendor

RUN npm run build

FROM composer:2 AS composer_binary

FROM php:8.4-cli-alpine

# Install system dependencies
RUN apk add --no-cache \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    icu-dev \
    libxml2-dev \
    sqlite-dev \
    tidyhtml-dev \
    libwebp-dev

# Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        gd \
        exif \
        pdo_sqlite \
        zip \
        intl \
        tidy \
        bcmath

# Install Composer
COPY --from=composer_binary /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .
COPY --from=frontend /app/public/build ./public/build
COPY docker-entrypoint.sh /usr/local/bin/company-profile-entrypoint

RUN composer install --no-interaction --no-progress \
    && mkdir -p \
        storage/app/public \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/testing \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && php artisan storage:link --no-interaction \
    && chmod +x /usr/local/bin/company-profile-entrypoint

ENTRYPOINT ["company-profile-entrypoint"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000", "--no-reload"]
