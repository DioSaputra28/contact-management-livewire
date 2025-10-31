FROM php:8.3-fpm-alpine3.21

# Install dependencies system yang dibutuhkan oleh PHP extensions dan tools
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip \
    oniguruma-dev \
    libzip-dev \
    icu-dev \
    postgresql-dev \
    # Dependencies untuk GD extension (image processing)
    freetype-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    # Node.js dan npm untuk build frontend assets (Vite/Livewire)
    nodejs \
    npm

# Configure dan install PHP extensions yang dibutuhkan Laravel
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_pgsql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache

# Copy Composer binary dari official image (multi-stage build pattern)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy composer files dulu untuk leverage Docker layer caching
# Jika composer.json tidak berubah, layer ini akan di-cache
COPY composer.json composer.lock ./

# Install PHP dependencies
# --no-scripts: Skip post-install scripts (akan dijalankan setelah semua file ter-copy)
# --no-autoloader: Skip autoload generation (akan di-generate belakangan)
RUN composer install --no-scripts --no-autoloader --no-dev --prefer-dist

# Copy package.json dan package-lock.json untuk install Node dependencies
COPY package*.json ./

# Install Node.js dependencies
RUN npm ci --only=production

# Copy semua source code
COPY . .

# Generate optimized autoloader dan run post-install scripts
RUN composer dump-autoload --optimize

# Build frontend assets (Vite)
RUN npm run build

# Copy custom PHP configuration
COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-custom.ini

# Set proper permissions untuk storage dan cache
# www-data adalah user default PHP-FPM
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Expose port 9000 untuk PHP-FPM
EXPOSE 9000

# Run PHP-FPM sebagai foreground process
CMD ["php-fpm"]