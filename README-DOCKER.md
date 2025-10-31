# 🐳 Laravel Docker Setup Guide

Panduan lengkap untuk menjalankan Laravel project dengan Docker.

## ⚡ TL;DR (Quick Start)

**Development (Local):**
```bash
docker-compose up -d
# Akses: http://localhost:8000
```

**Production (VPS with NGINX):**
```bash
docker-compose -f docker-compose.prod.yml up -d
# Setup NGINX di host VPS (lihat Production Setup section)
```

---

## 📋 Prerequisites

- Docker & Docker Compose installed
- Git (optional, untuk clone project)

## 🔀 Dua Mode Setup

Project ini punya **2 konfigurasi Docker**:

| Feature | Development<br>`docker-compose.yml` | Production<br>`docker-compose.prod.yml` |
|---------|-------------------------------------|----------------------------------------|
| **Web Server** | PHP built-in server | NGINX + PHP-FPM |
| **Access URL** | `http://localhost:8000` | `http://your-domain.com` |
| **Port Exposed** | 8000 (HTTP)<br>5433 (PostgreSQL) | 80/443 (HTTP/S) |
| **Performance** | ⚠️ Single-threaded, slow | ✅ Multi-threaded, fast |
| **Use Case** | Local development | Production deployment |
| **Hot Reload** | ✅ Yes | ❌ Need rebuild |
| **Resource** | 🟢 Light (~200MB) | 🟡 Medium (~300MB) |
| **Command** | `docker-compose up -d` | `docker-compose -f docker-compose.prod.yml up -d` |

### 1. **Development Mode** (`docker-compose.yml`)
- ✅ Pakai PHP built-in server (`php artisan serve`)
- ✅ Akses: `http://localhost:8000`
- ✅ Ringan & simple (no NGINX)
- ✅ Hot-reload support
- ❌ **JANGAN pakai untuk production!** (slow, single-threaded)

### 2. **Production Mode** (`docker-compose.prod.yml`)
- ✅ Pakai NGINX + PHP-FPM
- ✅ Optimized untuk high traffic
- ✅ Multi-threaded, fast response
- ✅ Ready untuk production deployment
- ⚠️ Perlu setup NGINX di host VPS (atau pakai service NGINX di container)

---

## 🚀 Quick Start (Development)

### 1. Clone Project (jika belum)
```bash
git clone <repository-url>
cd livewire-1
```

### 2. Build & Run Containers
```bash
# Build image dan start containers (development mode)
docker-compose up -d --build

# Lihat logs (optional)
docker-compose logs -f
```

### 3. Initialize Laravel (First Time Only)
```bash
# Run migrations
docker exec contact-management-php php artisan migrate

# Cache configuration
docker exec contact-management-php php artisan config:cache
```

### 4. Akses Aplikasi
```
http://localhost:8000
```

**Selesai!** Aplikasi Laravel sudah running dengan PHP built-in server.

---

## 🔧 Docker Commands Cheatsheet

### Container Management
```bash
# Start containers
docker-compose up -d

# Stop containers
docker-compose down

# Restart containers
docker-compose restart

# View logs
docker-compose logs -f php
docker-compose logs -f pgsql

# Rebuild images
docker-compose up -d --build
```

### Masuk ke Container
```bash
# Masuk ke PHP container
docker exec -it contact-management-php sh

# Masuk ke PostgreSQL container
docker exec -it contact-management-pgsql psql -U admin -d contact_management_db
```

### Laravel Artisan Commands
```bash
# Via docker exec (dari host)
docker exec contact-management-php php artisan migrate
docker exec contact-management-php php artisan cache:clear

# Atau dari dalam container
docker exec -it contact-management-php sh
php artisan migrate
```

### Database Management
```bash
# Export database
docker exec contact-management-pgsql pg_dump -U admin contact_management_db > backup.sql

# Import database
cat backup.sql | docker exec -i contact-management-pgsql psql -U admin -d contact_management_db

# Connect via psql
docker exec -it contact-management-pgsql psql -U admin -d contact_management_db
```

---

## 🌐 Production Setup (VPS)

### Option A: NGINX di Host VPS (Recommended)

**Use case:** VPS dengan multiple apps, atau sudah punya NGINX

**Step 1: Run Production Containers**
```bash
# Di VPS, clone project
git clone <repo-url>
cd livewire-1

# Run dengan production compose file
docker-compose -f docker-compose.prod.yml up -d --build
```

**Step 2: Setup NGINX di Host**
```bash
# Copy config ke VPS
sudo cp docker/nginx/laravel.conf /etc/nginx/sites-available/laravel.conf

# Edit configuration
sudo nano /etc/nginx/sites-available/laravel.conf

# Update:
# - server_name: your-domain.com
# - root: /var/www/livewire-1/public (absolute path di VPS)

# Enable site
sudo ln -s /etc/nginx/sites-available/laravel.conf /etc/nginx/sites-enabled/

# Test & reload
sudo nginx -t
sudo systemctl reload nginx
```

**Step 3: Setup SSL (HTTPS)**
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Generate SSL certificate
sudo certbot --nginx -d your-domain.com -d www.your-domain.com

# Auto-renewal test
sudo certbot renew --dry-run
```

---

### Option B: Full Docker (NGINX dalam Container)

**Use case:** Isolated deployment, Kubernetes/Docker Swarm

**Sudah include di `docker-compose.prod.yml`!**

```bash
# Akses langsung via port 80
docker-compose -f docker-compose.prod.yml up -d

# Aplikasi available di: http://server-ip
```

**Note:** Untuk SSL, mount certificate ke NGINX container atau pakai reverse proxy (Traefik/Caddy).

---

## 📂 Project Structure

```
livewire-1/
├── docker/
│   ├── nginx/
│   │   ├── laravel.conf        # NGINX config untuk VPS host
│   │   └── default.conf        # NGINX config untuk Docker container
│   ├── php/
│   │   ├── Dockerfile          # PHP-FPM image definition
│   │   └── php.ini             # PHP custom configuration
│   └── scripts/
│       ├── init.sh             # Initial setup script
│       └── deploy.sh           # Deployment script
├── docker-compose.yml          # Development setup (PHP built-in server)
├── docker-compose.prod.yml     # Production setup (NGINX + PHP-FPM)
├── .dockerignore               # Files to exclude from image
├── .env.docker                 # Environment variables untuk Docker
└── README-DOCKER.md            # This file
```

### 🔑 Key Files Explained:

**Docker Compose:**
- `docker-compose.yml` - Local development (port 8000, PHP serve)
- `docker-compose.prod.yml` - Production VPS (port 80/443, NGINX + PHP-FPM)

**NGINX Configs:**
- `docker/nginx/laravel.conf` - Untuk NGINX di **host VPS** (pointing ke `localhost:9000`)
- `docker/nginx/default.conf` - Untuk NGINX **dalam container** (pointing ke `php:9000`)

**Environment:**
- `.env.docker` - Config untuk **container** (DB_HOST=pgsql, DB_PORT=5432)
- `.env` - Config Laravel biasa (jika run di host langsung)

---

## 🔍 Troubleshooting

### "Cannot access http://localhost:8000" (Development)
```bash
# Check apakah container running
docker ps | grep contact-management-php

# Check logs
docker logs contact-management-php

# Pastikan pakai docker-compose.yml (bukan .prod.yml)
docker-compose down
docker-compose up -d
```

### "502 Bad Gateway" (Production dengan NGINX)
**Penyebab:** NGINX tidak bisa connect ke PHP-FPM

```bash
# Check PHP-FPM running
docker ps | grep contact-management-php

# Pastikan pakai docker-compose.prod.yml
docker-compose -f docker-compose.prod.yml ps

# Check NGINX config pointing ke php:9000 (bukan localhost:9000)
# Jika NGINX di container: fastcgi_pass php:9000;
# Jika NGINX di host: fastcgi_pass 127.0.0.1:9000;
```

### Port sudah terpakai (Address already in use)
```bash
# Development (port 8000)
# Check apa yang pakai port 8000
netstat -ano | findstr :8000  # Windows
lsof -i :8000                 # Linux/Mac

# Stop container dan ubah port di docker-compose.yml
# ports:
#   - "8001:8000"  # Ganti ke port lain
```

### Container tidak bisa start
```bash
# Check logs
docker-compose logs

# Rebuild images
docker-compose down
docker-compose up -d --build
```

### Database connection refused
```bash
# Check PostgreSQL health
docker exec contact-management-pgsql pg_isready -U admin

# Check network
docker network inspect livewire-1_laravel

# Restart containers
docker-compose restart
```

### Permission denied pada storage/
```bash
# Fix permissions dari dalam container
docker exec -it contact-management-php sh
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### NGINX 502 Bad Gateway
```bash
# Check PHP-FPM running
docker ps | grep contact-management-php

# Check PHP-FPM port exposed
docker port contact-management-php

# Check NGINX error log
sudo tail -f /var/log/nginx/laravel-error.log

# Test PHP-FPM connection
telnet localhost 9000
```

### Vite/NPM build errors
```bash
# Clear node_modules
rm -rf node_modules package-lock.json

# Reinstall
docker exec contact-management-php npm install
docker exec contact-management-php npm run build
```

---

## 📊 Performance Tips

### 1. Enable OPcache (sudah enabled di php.ini)
OPcache meng-cache compiled PHP bytecode, mengurangi overhead parsing.

### 2. Cache Laravel Configuration
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. Optimize Composer Autoload
```bash
composer dump-autoload --optimize
```

### 4. Use CDN untuk Static Assets
Serve CSS, JS, images dari CDN untuk mengurangi load server.

---

## 🔐 Security Checklist

- [ ] `APP_ENV=production` di .env.docker untuk production
- [ ] `APP_DEBUG=false` di production
- [ ] SSL/HTTPS enabled via Certbot
- [ ] Database password strong & secure
- [ ] `.env` file tidak ter-commit ke git
- [ ] CORS configuration di-review
- [ ] Firewall (UFW) enabled & configured
- [ ] Regular backup database
- [ ] Update dependencies regularly (`composer update`, `npm update`)

---

## 📚 Additional Resources

- [Docker Documentation](https://docs.docker.com/)
- [Laravel Deployment](https://laravel.com/docs/11.x/deployment)
- [NGINX Configuration](https://www.nginx.com/resources/wiki/start/)
- [Certbot SSL](https://certbot.eff.org/)

---

## 🆘 Need Help?

Jika ada masalah, cek:
1. Logs: `docker-compose logs -f`
2. NGINX error log: `/var/log/nginx/laravel-error.log`
3. Laravel log: `storage/logs/laravel.log`

Happy coding! 🚀
