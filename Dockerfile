FROM php:8.4-apache

RUN docker-php-ext-install mysqli

WORKDIR /var/www/html

COPY . /var/www/html
COPY apache-security.conf /etc/apache2/conf-enabled/block-sensitive-files.conf

EXPOSE 80
