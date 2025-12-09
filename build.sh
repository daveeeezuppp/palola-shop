#!/usr/bin/env bash
# Build script for Render deployment

echo "Starting build process..."

# Install PHP dependencies
echo "Installing PHP dependencies..."
composer install --optimize-autoloader --no-dev

# Install Node dependencies
echo "Installing Node dependencies..."
npm install

# Build frontend assets
echo "Building frontend assets..."
npm run build

# Generate application key if not exists
echo "Generating application key..."
php artisan key:generate

# Cache configurations
echo "Caching configurations..."
php artisan config:cache

# Cache routes
echo "Caching routes..."
php artisan route:cache

# Cache views
echo "Caching views..."
php artisan view:cache

echo "Build process completed!"