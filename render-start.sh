#!/usr/bin/env bash
set -e

echo "Optimizando la aplicación..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Ejecutando migraciones..."
php artisan migrate --force

echo "Iniciando servidor Apache..."
apache2-foreground
