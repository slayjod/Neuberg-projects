# Use official PHP + Apache image
FROM php:7.4-apache

# Install mysqli extension for MySQL support
RUN docker-php-ext-install mysqli

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Disable deprecated warnings in PHP 7.4
RUN echo "error_reporting = E_ALL & ~E_DEPRECATED & ~E_NOTICE" > /usr/local/etc/php/conf.d/error-reporting.ini

# Copy your PHP app into the Apache root
COPY . /var/www/html/

# Fix permissions (optional)
RUN chown -R www-data:www-data /var/www/html

# Expose Apache's port
EXPOSE 80

