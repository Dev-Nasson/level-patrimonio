FROM php:8.3-fpm AS php_base

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    unzip \
    zip \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring exif pcntl bcmath gd zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

FROM php_base AS vendor

WORKDIR /app
COPY patrimonio/composer.json patrimonio/composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-progress --no-cache --no-scripts

FROM php_base

WORKDIR /var/www/html

COPY --from=vendor /app/vendor /var/www/html/vendor

COPY docker/php/uploads.ini /usr/local/etc/php/conf.d/uploads.ini

COPY docker/php/entrypoint.sh /usr/local/bin/patrimonio-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/patrimonio-entrypoint \
    && chmod +x /usr/local/bin/patrimonio-entrypoint

CMD ["/usr/local/bin/patrimonio-entrypoint"]
