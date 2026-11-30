# Installation Guide

## Prerequisites

- **PHP** 8.2+ with extensions: `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `curl`, `xml`, `bcmath`, `ctype`, `fileinfo`, `tokenizer`, `redis` (recommended for production)
- **Composer** 2.x
- **Node.js** 18.20+ (or 20+/22+) and **npm** 10+
- **MySQL 8.0+ / MariaDB 10.6+** (or SQLite for local development)
- **Redis** 6+ (recommended for cache, sessions, and queues in production)

## Local Setup

1. **Install PHP dependencies**:
   ```bash
   composer install
   ```

2. **Install frontend dependencies**:
   ```bash
   npm install
   ```

3. **Configure environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   For quick local development with SQLite, set `DB_CONNECTION=sqlite`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, and run `touch database/database.sqlite`.

4. **Run migrations and seeders**:
   ```bash
   php artisan migrate --seed
   ```
   This seeds:
   - Default admin user (`VYDIO_ADMIN_EMAIL` / `VYDIO_ADMIN_PASSWORD`)
   - Providers (`youtube`, `instagram`, `facebook`) with downloads disabled by default
   - All 7 bilingual legal pages and 3 bilingual SEO platform landing pages

5. **Build frontend assets**:
   ```bash
   npm run build
   ```
   Or for hot-reloading during development:
   ```bash
   npm run dev
   ```

6. **Start local development server**:
   ```bash
   php artisan serve
   ```

7. **Run verification tests**:
   ```bash
   php artisan test
   ```
