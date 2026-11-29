FROM php:8.4-apache

RUN apt-get update \
    && apt-get upgrade -y \
    && apt-get install -y --no-install-recommends \
    git \
    unzip \
    zip \
    curl \
    libzip-dev \
    libicu-dev \
    && docker-php-ext-install \
    pdo_mysql \
    zip \
    intl \
    bcmath \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN a2enmod rewrite headers

RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|g' \
    /etc/apache2/sites-available/000-default.conf

COPY conf/apache/aplicacao.conf /etc/apache2/conf-available/aplicacao.conf

RUN a2enconf aplicacao

RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

COPY conf/apache/security.conf /etc/apache2/conf-available/zz-portal-security.conf

RUN a2disconf security && a2enconf zz-portal-security

COPY conf/php/security.ini /usr/local/etc/php/conf.d/99-security.ini

WORKDIR /var/www/html

EXPOSE 80
