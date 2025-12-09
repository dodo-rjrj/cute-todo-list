FROM php:8.2-apache

# Install mysqli extension
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy application files
COPY index.php /var/www/html/
COPY init.sql /docker-entrypoint-initdb.d/

EXPOSE 80