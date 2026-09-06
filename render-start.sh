#!/bin/bash

echo "=== PHP VERSION ==="
php -v

echo "=== LARAVEL VERSION ==="
php artisan --version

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

echo "=== START APACHE ==="
apache2-foreground
