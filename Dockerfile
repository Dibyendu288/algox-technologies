FROM php:8.3-apache
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install mysqli pdo pdo_mysql pdo_pgsql \
    && docker-php-ext-enable mysqli pdo_mysql pdo_pgsql
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html
EXPOSE 80
