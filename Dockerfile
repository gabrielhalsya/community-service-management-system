FROM php:8.4-cli-alpine AS php-vendor
RUN apk add --no-cache git unzip libpq libzip oniguruma libxml2 icu-libs curl \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS postgresql-dev libzip-dev oniguruma-dev libxml2-dev icu-dev curl-dev \
    && docker-php-ext-install -j$(nproc) pdo_pgsql pdo_mysql mbstring zip dom xml bcmath intl curl \
    && apk del .build-deps
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN if [ -f composer.lock ]; then \
        composer install --no-interaction --prefer-dist --no-progress --no-dev --no-scripts --optimize-autoloader; \
    else \
        composer update --no-interaction --prefer-dist --no-progress --no-dev --no-scripts --optimize-autoloader; \
    fi

FROM node:22-alpine AS frontend-assets
WORKDIR /app
COPY . .
COPY --from=php-vendor /app/vendor ./vendor
RUN if [ -f package-lock.json ]; then npm ci --no-audit --no-fund; else npm install --no-audit --no-fund; fi \
    && npm run build

FROM php:8.4-fpm-alpine AS app
RUN apk add --no-cache libpq libzip oniguruma libxml2 icu-libs curl \
    && apk add --no-cache --virtual .build-deps postgresql-dev libzip-dev oniguruma-dev libxml2-dev icu-dev curl-dev \
    && docker-php-ext-install -j$(nproc) pdo_pgsql pdo_mysql mbstring zip opcache dom xml bcmath pcntl intl curl \
    && apk del .build-deps
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini
WORKDIR /var/www/html
COPY --from=php-vendor --chown=www-data:www-data /app /var/www/html
COPY --from=frontend-assets --chown=www-data:www-data /app/public/build /var/www/html/public/build
RUN mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && php artisan package:discover --ansi \
    && chown -R www-data:www-data storage bootstrap/cache
USER www-data
EXPOSE 9000
CMD ["php-fpm", "-F"]
