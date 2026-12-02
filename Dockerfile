FROM php:8.4-apache

RUN docker-php-ext-install pdo_mysql \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY app/ /var/www/html/app/
COPY bin/ /var/www/html/bin/
COPY public/ /var/www/html/public/
