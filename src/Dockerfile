FROM php:8.2-fpm
RUN apt-get update && \
    docker-php-ext-install mysqli pdo pdo_mysql
WORKDIR /var/www/html
CMD ["php-fpm"]