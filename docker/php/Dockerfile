
FROM php:8.3-apache

# Instalasi library sistem
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Konfigurasi dan instalasi ekstensi PHP
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg

RUN docker-php-ext-install -j$(nproc) \
    intl \
    mysqli \
    pdo_mysql \
    mbstring \
    gd \
    zip

# Mengaktifkan modul Apache
RUN a2enmod rewrite headers

# Mengatur direktori kerja
WORKDIR /var/www/html

# Zona waktu
RUN echo "date.timezone=Asia/Jakarta" \
    > /usr/local/etc/php/conf.d/timezone.ini

# Konfigurasi PHP
RUN echo "upload_max_filesize=20M" \
    > /usr/local/etc/php/conf.d/uploads.ini \
    && echo "post_max_size=25M" \
    >> /usr/local/etc/php/conf.d/uploads.ini

EXPOSE 80
