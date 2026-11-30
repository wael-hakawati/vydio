# Production Deployment Guide

## 1. Server Requirements

- Ubuntu 22.04/24.04 LTS (or equivalent Linux server)
- Nginx 1.22+
- PHP 8.2+ FPM (`php8.2-fpm`, `php8.2-mysql`, `php8.2-redis`, `php8.2-mbstring`, `php8.2-xml`, `php8.2-curl`, `php8.2-bcmath`)
- MySQL 8.0+ or MariaDB 10.6+
- Redis Server
- Supervisor (for Laravel Queue workers)
- TLS/SSL certificate (e.g., Let's Encrypt Certbot)

## 2. Database & Redis Setup

```sql
CREATE DATABASE vydio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'vydio_user'@'127.0.0.1' IDENTIFIED BY 'STRONG_PASSWORD';
GRANT ALL PRIVILEGES ON vydio.* TO 'vydio_user'@'127.0.0.1';
FLUSH PRIVILEGES;
```

## 3. Application Release Steps

```bash
cd /var/www/vydio
cp .env.example .env
# Edit .env with production APP_URL, DB_*, REDIS_*, VYDIO_ADMIN_* credentials

composer install --no-dev --optimize-autoloader
npm ci
npm run build

php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --force

php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Set directory permissions:
```bash
sudo chown -R www-data:www-data /var/www/vydio/storage /var/www/vydio/bootstrap/cache
sudo chmod -R 775 /var/www/vydio/storage /var/www/vydio/bootstrap/cache
```

## 4. Nginx Configuration

A complete production-ready Nginx site configuration is provided in `deploy/nginx.conf`. Copy it to `/etc/nginx/sites-available/vydio`, enable it, and reload Nginx:

```bash
sudo cp deploy/nginx.conf /etc/nginx/sites-available/vydio
sudo ln -s /etc/nginx/sites-available/vydio /etc/nginx/sites-enabled/vydio
sudo nginx -t && sudo systemctl reload nginx
```

## 5. Queue Worker (Supervisor) & Scheduler (Cron)

Create `/etc/supervisor/conf.d/vydio-worker.conf`:
```ini
[program:vydio-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/vydio/artisan queue:work redis --sleep=3 --tries=2 --timeout=45 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/vydio/storage/logs/worker.log
stopwaitsecs=60
```

Reload Supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start vydio-worker:*
```

Add the Laravel scheduler cron entry for `www-data` (runs `vydio:cleanup-temp` every 5 minutes):
```cron
* * * * * cd /var/www/vydio && php artisan schedule:run >> /dev/null 2>&1
```

## 6. Post-Deployment Verification

- Visit `https://your-domain.com/` (English LTR) and `https://your-domain.com/ar` (Arabic RTL)
- Verify `https://your-domain.com/robots.txt`, `https://your-domain.com/sitemap.xml`, and `https://your-domain.com/api/health`
- Sign in at `https://your-domain.com/admin` and rotate the default admin password
- Confirm `APP_DEBUG=false` and `ads_enabled=false` by default
