#!/bin/bash

set -e

php artisan config:cache
php artisan route:cache
php artisan view:cache

# Los comandos anteriores se ejecutan como root; Apache necesita escribir en storage.
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
