#!/bin/bash

# PalolaShop Optimization Script for Production

echo "Optimizing PalolaShop for production..."

# Clear all caches
echo "Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan event:clear

# Optimize autoloader
echo "Optimizing autoloader..."
composer dump-autoload --optimize

# Cache configuration
echo "Caching configuration..."
php artisan config:cache

# Cache routes
echo "Caching routes..."
php artisan route:cache

# Cache views
echo "Caching views..."
php artisan view:cache

# Cache events
echo "Caching events..."
php artisan event:cache

# Clear and cache compiled services
echo "Optimizing service container..."
php artisan clear-compiled
php artisan optimize

echo "Optimization completed successfully!"

echo ""
echo "Next steps:"
echo "1. Make sure your .env file is configured for production"
echo "2. Run migrations if needed: php artisan migrate --force"
echo "3. Set proper file permissions"
echo "4. Restart your web server"