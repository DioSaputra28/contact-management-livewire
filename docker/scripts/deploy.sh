#!/bin/bash

# ============================================
# Laravel Docker Deployment Script
# ============================================
# Script untuk deploy update code di production

set -e

echo "🚀 Starting deployment..."

# ============================================
# 1. Pull latest code (jika menggunakan git)
# ============================================
# echo "📥 Pulling latest code..."
# git pull origin main

# ============================================
# 2. Enter maintenance mode
# ============================================
echo "🚧 Enabling maintenance mode..."
php artisan down --retry=60

# ============================================
# 3. Update Composer dependencies
# ============================================
echo "📦 Updating Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

# ============================================
# 4. Update NPM dependencies dan build assets
# ============================================
echo "📦 Updating NPM dependencies..."
npm ci --only=production

echo "🎨 Building frontend assets..."
npm run build

# ============================================
# 5. Clear all caches
# ============================================
echo "🧹 Clearing all caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan event:clear

# ============================================
# 6. Cache configuration untuk production
# ============================================
echo "📝 Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# ============================================
# 7. Run database migrations
# ============================================
echo "🗄️  Running database migrations..."
php artisan migrate --force

# ============================================
# 8. Set proper permissions
# ============================================
echo "🔐 Setting proper permissions..."
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# ============================================
# 9. Restart PHP-FPM (untuk reload OPcache)
# ============================================
echo "🔄 Restarting services..."
# Jika di dalam container, restart via docker-compose
# docker-compose restart php

# ============================================
# 10. Exit maintenance mode
# ============================================
echo "✅ Disabling maintenance mode..."
php artisan up

echo ""
echo "✨ ============================================ ✨"
echo "   Deployment completed successfully! 🎉"
echo "✨ ============================================ ✨"
echo ""
