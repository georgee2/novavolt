#!/bin/bash
set -e

echo "Starting deployment for NovaVolt..."

# 1. Pull latest changes
echo "Pulling latest code..."
git pull origin main

# 2. Install dependencies
echo "Installing Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

# 3. Cache configuration
echo "Caching configuration and routes..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 4. Run migrations
echo "Running database migrations..."
php artisan migrate --force

# 5. Build assets (Requires Node.js on server)
echo "Building frontend assets..."
npm ci
npm run build

# 6. Restart queue workers (if any)
# echo "Restarting queue workers..."
# php artisan queue:restart

# 7. Reload PHP-FPM
echo "Reloading PHP-FPM..."
sudo systemctl reload php8.4-fpm

echo "Deployment completed successfully!"
