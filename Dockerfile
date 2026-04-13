FROM php:8.2-apache

# Instalar extensiones de MySQL y herramientas
RUN apt-get update && apt-get install -y \
    libpq-dev libzip-dev zip unzip git \
    && docker-php-ext-install pdo pdo_mysql

# Habilitar el módulo de reescritura para Laravel
RUN a2enmod rewrite

# Copiar todo el contenido de tu carpeta actual al servidor de la nube
COPY . /var/www/html

# Instalar Composer para gestionar tus paquetes de Laravel
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader

# Permisos para que Laravel pueda escribir logs y archivos
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

ENV PORT=80
EXPOSE 80

# El comando que enciende el servidor
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=80"]