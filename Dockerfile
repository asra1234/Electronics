FROM php:8.3-fpm

# Install system dependencies and PHP extensions required by the app
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        build-essential \
        autoconf \
        pkg-config \
        g++ \
        make \
        libzip-dev \
        libzip-dev \
        libpng-dev \
        libonig-dev \
        libxml2-dev \
        zip \
        curl \
        pkg-config \
        libicu-dev \
        libfreetype6-dev \
        libjpeg-dev \
        zlib1g-dev \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Composer into the image so it's available in the container CLI
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

# Copy composer files first to leverage Docker cache
# Copy composer.json (composer.lock may not exist in repo)
COPY composer.json ./

# Install PHP dependencies (will be used when running composer inside container)
RUN composer install --no-interaction --prefer-dist --no-progress || true

# Copy the rest of the application
COPY . /var/www/html

# Ensure runtime permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache || true

EXPOSE 9000

CMD ["php-fpm"]
