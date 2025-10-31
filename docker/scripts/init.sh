#!/bin/bash

# ============================================
# Laravel Docker Initialization Script
# ============================================
# Script ini akan dijalankan setelah container pertama kali up
# untuk setup Laravel environment

set -e  # Exit jika ada command yang gagal

echo "🚀 Starting Laravel initialization..."

# ============================================
# 1. Wait for Database to be ready
# ============================================
echo "⏳ Waiting for PostgreSQL to be ready..."
# Coba koneksi ke database dengan PHP PDO check
# Loop maksimal 30 kali (60 detik total)
RETRY_COUNT=0
MAX_RETRIES=30

until php -r "new PDO('pgsql:host=pgsql;port=5432;dbname=contact_management_db', 'admin', 'admin123');" 2>/dev/null; do
  RETRY_COUNT=$((RETRY_COUNT+1))

  if [ $RETRY_COUNT -ge $MAX_RETRIES ]; then
    echo "❌ PostgreSQL is not ready after $MAX_RETRIES attempts (60 seconds)"
    echo "   Please check if PostgreSQL container is running:"
    echo "   docker-compose logs pgsql"
    exit 1
  fi

  echo "   PostgreSQL is unavailable - sleeping (attempt $RETRY_COUNT/$MAX_RETRIES)"
  sleep 2
done
echo "✅ PostgreSQL is ready!"

# ============================================
# 2. Install/Update Composer dependencies
# ============================================
echo "📦 Installing Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader

# ============================================
# 3. Install/Update NPM dependencies
# ============================================
echo "📦 Installing NPM dependencies..."
npm install

# ============================================
# 4. Generate APP_KEY jika belum ada
# ============================================
if grep -q "APP_KEY=$" .env || [ ! -f .env ]; then
    echo "🔑 Generating APP_KEY..."
    php artisan key:generate --force
else
    echo "✅ APP_KEY already exists"
fi

# ============================================
# 5. Set proper permissions untuk storage & cache
# ============================================
echo "🔐 Setting proper permissions..."
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# ============================================
# 6. Clear & Cache Laravel configuration
# ============================================
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

echo "📝 Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# ============================================
# 7. Run Database Migrations
# ============================================
echo "🗄️  Running database migrations..."
php artisan migrate --force

# ============================================
# 8. Seed Database (optional, uncomment jika perlu)
# ============================================
# echo "🌱 Seeding database..."
# php artisan db:seed --force

# ============================================
# 9. Build frontend assets
# ============================================
echo "🎨 Building frontend assets..."
npm run build

# ============================================
# 10. Create symbolic link untuk storage
# ============================================
echo "🔗 Creating storage symlink..."
php artisan storage:link

echo ""
echo "✨ ============================================ ✨"
echo "   Laravel Docker initialization completed!"
echo "   Your application is ready to use 🎉"
echo "✨ ============================================ ✨"
echo ""
echo "📌 Next steps:"
echo "   1. Copy docker/nginx/laravel.conf to VPS NGINX: /etc/nginx/sites-available/"
echo "   2. Edit domain dan path di config NGINX"
echo "   3. Create symlink: sudo ln -s /etc/nginx/sites-available/laravel.conf /etc/nginx/sites-enabled/"
echo "   4. Test config: sudo nginx -t"
echo "   5. Reload NGINX: sudo systemctl reload nginx"
echo ""
