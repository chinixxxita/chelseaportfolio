FROM php:8.2-apache

# Install MySQLi and CA certificates
RUN apt-get update && apt-get install -y ca-certificates \
    && docker-php-ext-install mysqli \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Copy portfolio files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
