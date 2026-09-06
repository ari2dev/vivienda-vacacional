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

# Permisos esenciales para storage y bootstrap
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# 1. Instalar dependencias de PHP primero (con el orden correcto y prefer-dist)
RUN composer config --global process-timeout 2000 \
    && composer install --no-dev --optimize-autoloader --ignore-platform-reqs --no-scripts --prefer-dist

# 2. Ahora que ya existe la carpeta vendor, ejecutamos artisan de forma segura
RUN php artisan package:discover --ansi || true

# 3. Compilar assets con Node
RUN npm install && npm run build

# Copiar el script de inicio de Render
COPY render-start.sh /usr/local/bin/render-start.sh
RUN chmod +x /usr/local/bin/render-start.sh

CMD ["/usr/local/bin/render-start.sh"]
