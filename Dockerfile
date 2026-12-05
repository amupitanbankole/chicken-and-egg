FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite headers

WORKDIR /var/www/html
COPY . /var/www/html/

# Railway supplies PORT; Apache must listen on that port and stay in the foreground.
CMD PORT=${PORT:-8080}; \
    sed -i "s|^Listen 80$|Listen ${PORT}|" /etc/apache2/ports.conf; \
    sed -i "s|<VirtualHost [*]:80>|<VirtualHost *:${PORT}>|" /etc/apache2/sites-available/000-default.conf; \
    exec apache2-foreground
