# 🚀 Docker Quick Reference

Cheatsheet singkat untuk development & deployment.

---

## 📍 Development (Local)

### Start Development Server
```bash
docker-compose up -d
```

### Access
```
http://localhost:8000
```

### Useful Commands
```bash
# Stop containers
docker-compose down

# View logs
docker-compose logs -f

# Restart
docker-compose restart

# Run artisan commands
docker exec contact-management-php php artisan migrate
docker exec contact-management-php php artisan cache:clear

# Enter container
docker exec -it contact-management-php sh
```

---

## 🌐 Production (VPS)

### Deploy ke VPS
```bash
# Clone project
git clone <repo-url>
cd livewire-1

# Run production containers
docker-compose -f docker-compose.prod.yml up -d --build
```

### Setup NGINX di Host VPS
```bash
# Copy & edit config
sudo cp docker/nginx/laravel.conf /etc/nginx/sites-available/laravel.conf
sudo nano /etc/nginx/sites-available/laravel.conf
# Update: server_name dan root path

# Enable & reload
sudo ln -s /etc/nginx/sites-available/laravel.conf /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### SSL Certificate
```bash
sudo certbot --nginx -d your-domain.com
```

---

## 🔄 Common Scenarios

### Update Code (Production)
```bash
git pull origin main
docker-compose -f docker-compose.prod.yml down
docker-compose -f docker-compose.prod.yml up -d --build
docker exec contact-management-php php artisan migrate --force
docker exec contact-management-php php artisan config:cache
```

### Database Backup
```bash
# Export
docker exec contact-management-pgsql pg_dump -U admin contact_management_db > backup.sql

# Import
cat backup.sql | docker exec -i contact-management-pgsql psql -U admin -d contact_management_db
```

### View Database
```bash
# Via psql
docker exec -it contact-management-pgsql psql -U admin -d contact_management_db

# Via GUI (TablePlus, DBeaver)
Host: localhost
Port: 5433
Database: contact_management_db
User: admin
Password: admin123
```

---

## ⚠️ Important Notes

**Development:**
- ✅ Port `8000` (PHP built-in server)
- ✅ Hot-reload works
- ❌ DO NOT use for production!

**Production:**
- ✅ Use `docker-compose.prod.yml`
- ✅ NGINX + PHP-FPM
- ✅ Port `80/443`
- ⚠️ Need NGINX setup di host VPS

**Database Ports:**
- Internal (container-to-container): `5432`
- External (host access): `5433`

---

## 🆘 Quick Troubleshooting

| Problem | Solution |
|---------|----------|
| Can't access localhost:8000 | `docker logs contact-management-php` |
| Port already in use | Change port in `docker-compose.yml` |
| Database connection refused | Check `DB_PORT=5432` in `.env.docker` |
| NGINX 502 Bad Gateway | Check PHP container running: `docker ps` |
| Changes not reflected | Restart: `docker-compose restart` |

---

**Full docs:** [README-DOCKER.md](README-DOCKER.md)
