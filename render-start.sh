#!/bin/bash

set -e

echo "=== CLEAR CONFIG ==="
php artisan config:clear

echo "=== CACHE CONFIG ==="
php artisan config:cache

echo "=== CACHE ROUTES ==="
php artisan route:cache

echo "=== CACHE VIEWS ==="
php artisan view:cache

echo "=== MIGRATIONS ==="
php artisan migrate --force

echo "=== DEBUG: public/images contents ==="
ls -la /var/www/html/public/images 2>&1 || echo "LA CARPETA NO EXISTE"
echo "=== DEBUG: total archivos ==="
find /var/www/html/public/images -type f 2>&1 | wc -l
echo "=== DEBUG: permisos de la carpeta public ==="
ls -la /var/www/html/public | grep images

echo "=== START APACHE ==="
apache2-foreground &

echo "=== URL TEST ==="
php artisan tinker --execute="echo url('/');"

wait
