FROM php:7.4.14-fpm

RUN usermod -u 1000 www-data

RUN apt-get update \
    && apt-get install -y libmemcached-dev libz-dev libicu-dev mariadb-client libzip-dev \
    && pecl install xdebug-3.0.2
RUN docker-php-ext-install pdo pdo_mysql intl zip \
    && docker-php-ext-enable xdebug

RUN curl https://getcomposer.org/composer-stable.phar --output /usr/bin/composer
RUN chmod +x /usr/bin/composer

ENV COMPOSER_HOME=/tmp/composer
