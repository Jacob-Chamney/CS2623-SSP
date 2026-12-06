FROM php:8.2-apache

# The stock image has PDO but not the MySQL driver
RUN docker-php-ext-install pdo_mysql
