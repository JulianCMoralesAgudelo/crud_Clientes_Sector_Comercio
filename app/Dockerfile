FROM php:8.1-apache

# Extensiones necesarias
RUN docker-php-ext-install mysqli

# Copiar código
COPY . /var/www/html/

# Config Apache (opcional: permitir .htaccess)
RUN a2enmod rewrite

EXPOSE 80
CMD ["apache2-foreground"]
