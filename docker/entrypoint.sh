#!/bin/sh
set -e

echo "==> Linking storage..."
[ -L /app/public/storage ] || php artisan storage:link

echo "==> Running migrations..."
php artisan migrate --force

echo "==> Caching config, routes, views..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Après les migrations et le cache (exécutés en root) pour que www-data
# puisse lire les fichiers qu'ils créent.
echo "==> Fixing permissions..."
chown -R www-data:www-data /app/storage /app/bootstrap/cache 2>/dev/null || true
chmod -R 775 /app/storage /app/bootstrap/cache 2>/dev/null || true

echo "==> Starting services..."
exec /usr/bin/supervisord -c /etc/supervisord.conf
