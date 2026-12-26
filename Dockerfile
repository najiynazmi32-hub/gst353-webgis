FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

RUN printf "file_uploads = On\nupload_max_filesize = 8M\npost_max_size = 10M\n" \
    > /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html
COPY . /var/www/html/
RUN rm -f /var/www/html/config.local.php /var/www/html/*.sql

EXPOSE 80
CMD ["apache2-foreground"]