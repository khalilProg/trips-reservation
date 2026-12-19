FROM php:8.2-apache
RUN docker-php-ext-install pdo_mysql mysqli && a2enmod rewrite
WORKDIR /var/www/html
COPY docker/apache.conf /etc/apache2/conf-enabled/basma.conf
COPY . .
