
#!/bin/sh

set -eu

# Use Render's assigned port
export PORT="${PORT:-10000}"

cd /var/www/html

echo "Configuring Nginx..."

envsubst '${PORT}' \
    < /etc/nginx/templates/default.conf.template \
    > /etc/nginx/conf.d/default.conf

echo "Preparing Laravel..."

php artisan config:clear

php artisan package:discover --ansi

php artisan config:cache

php artisan route:cache

php artisan view:cache

echo "Starting PHP-FPM and Nginx..."

exec /usr/bin/supervisord -n \
    -c /etc/supervisor/supervisord.conf
