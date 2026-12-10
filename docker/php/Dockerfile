FROM php:8.3-fpm

# 1. Paket sistem + ekstensi PHP yang dibutuhkan Laravel & MySQL
RUN apt-get update && apt-get install -y git unzip libzip-dev \
    && docker-php-ext-install pdo_mysql zip bcmath \
    && rm -rf /var/lib/apt/lists/*

# 2. Ambil Composer dari image resminya
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 3. Samakan UID www-data dengan user di laptop (supaya file tidak jadi milik root)
ARG UID=1000
ARG GID=1000
RUN usermod -u ${UID} www-data && groupmod -g ${GID} www-data

# 4. Folder kerja & cache composer
WORKDIR /var/www
ENV COMPOSER_HOME=/tmp/composer

# 5. Jalankan sebagai www-data
USER www-data