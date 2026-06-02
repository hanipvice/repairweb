# Menggunakan base image PHP 7.3 dengan Apache
FROM php:7.3-apache

# Install dependensi sistem dan ekstensi PHP untuk Laravel & MySQL
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql zip

# Aktifkan mod_rewrite Apache (wajib untuk routing Laravel)
RUN a2enmod rewrite

# Ubah DocumentRoot Apache ke folder /public milik Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Sesuaikan port Apache agar membaca environment variable $PORT dari Cloud Run
RUN sed -i "s/80/\${PORT}/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Copy seluruh file project ke dalam direktori Apache
COPY . /var/www/html/

# Install Composer (Versi .2 adalah versi stabil terbaik untuk PHP 7.x)
COPY --from=composer:2.2 /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader

# Atur hak akses untuk fold
