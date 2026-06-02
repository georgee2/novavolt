#!/usr/bin/env bash
set -e

echo "▶ Caching configuration..."
php artisan config:cache

echo "▶ Caching routes..."
php artisan route:cache

echo "▶ Caching views..."
php artisan view:cache

echo "▶ Running database migrations..."
php artisan migrate --force

echo "▶ Creating storage symlink..."
php artisan storage:link || true

echo "▶ Seeding database (first deploy only)..."
# Only seed if the roles table is empty (i.e. fresh deploy)
php artisan tinker --execute="
if (\\Spatie\\Permission\\Models\\Role::count() === 0) {
    \Artisan::call('db:seed', ['--force' => true]);
    echo 'Seeded successfully.' . PHP_EOL;
} else {
    echo 'Database already seeded, skipping.' . PHP_EOL;
}
"

echo "✅ Render build complete."
