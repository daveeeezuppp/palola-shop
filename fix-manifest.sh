#!/bin/bash

# Script to fix Vite manifest issue

echo "Fixing Vite manifest issue..."

# Build frontend assets
echo "Building frontend assets..."
npm run build

# Copy manifest file to correct location
echo "Copying manifest file to correct location..."
cp public/build/.vite/manifest.json public/build/manifest.json

echo "Vite manifest fixed successfully!"

echo ""
echo "Next steps:"
echo "1. Stop any running Laravel servers: pkill -f \"php artisan serve\""
echo "2. Start Laravel server: php artisan serve"