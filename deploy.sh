#!/bin/bash

# PalolaShop Deployment Script

echo "Starting deployment process..."

# 1. Install PHP dependencies
echo "Installing PHP dependencies..."
composer install --optimize-autoloader --no-dev

# 2. Install Node dependencies
echo "Installing Node dependencies..."
npm install

# 3. Build frontend assets
echo "Building frontend assets..."
npm run build

# 4. Generate application key if not exists
echo "Generating application key..."
php artisan key:generate --force

# 5. Cache configuration
echo "Caching configuration..."
php artisan config:cache

# 6. Cache routes
echo "Caching routes..."
php artisan route:cache

# 7. Cache views
echo "Caching views..."
php artisan view:cache

# 8. Cache events
echo "Caching events..."
php artisan event:cache

# 9. Run migrations
echo "Running migrations..."
php artisan migrate --force

# 10. Clear caches
echo "Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "Deployment completed successfully!"
echo "Remember to:"
echo "1. Update your .env file with production values"
echo "2. Set proper file permissions"
echo "3. Configure your web server"
echo "4. Set up cron jobs if needed"