FROM php:8.2-apache

# Instalar dependencias del sistema y extensiones necesarias
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    curl \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd

# Instalar Node.js
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar Apache para Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/conf-available/*.conf
RUN a2enmod rewrite

# Copiar el proyecto completo al contenedor
COPY . /var/www/html
WORKDIR /var/www/html

# Dar permisos totales de escritura a storage y bootstrap/cache para el servidor web
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Instalar dependencias desactivando scripts automáticos que fallen por la versión
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs --no-scripts

# Ejecutar scripts de artisan manualmente de forma segura
RUN php artisan package:discover --ansi || true

# Compilar assets con Node
RUN npm install && npm run build

# Copiar el script de inicio
COPY render-start.sh /usr/local/bin/render-start.sh
RUN chmod +x /usr/local/bin/render-start.sh

# Indicar que el contenedor debe arrancar ejecutando este script
CMD ["/usr/local/bin/render-start.sh"]
