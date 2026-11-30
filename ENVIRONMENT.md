# Environment Variables Reference

All environment variables are declared in `.env.example` and consumed through `config/vydio.php` and standard Laravel config files.

## Core Application

| Variable | Required | Default | Description |
| --- | --- | --- | --- |
| `APP_NAME` | Yes | `Vydio` | Application name used in titles and branding |
| `APP_ENV` | Yes | `production` | Runtime environment (`local`, `staging`, `production`) |
| `APP_KEY` | Yes | — | 32-byte Laravel encryption key (`php artisan key:generate`) |
| `APP_DEBUG` | Yes | `false` | Must be `false` in production to prevent leaking stack traces |
| `APP_URL` | Yes | `https://vydio.example` | Canonical public URL |
| `VYDIO_DEFAULT_LOCALE` | No | `en` | Default locale (`en` or `ar`) |

## Database, Cache & Queue

| Variable | Required | Default | Description |
| --- | --- | --- | --- |
| `DB_CONNECTION` | Yes | `mysql` | `mysql` / `mariadb` in production (`sqlite` for local tests) |
| `DB_HOST` | Yes | `127.0.0.1` | Database host |
| `DB_PORT` | Yes | `3306` | Database port |
| `DB_DATABASE` | Yes | `vydio` | Database name |
| `DB_USERNAME` | Yes | — | Database user |
| `DB_PASSWORD` | Yes | — | Database password |
| `SESSION_DRIVER` | Yes | `redis` | Session storage (`redis` or `database`) |
| `CACHE_STORE` | Yes | `redis` | Cache store (`redis` or `database`) |
| `QUEUE_CONNECTION` | Yes | `redis` | Queue backend (`redis` or `database`) |
| `REDIS_HOST` | Prod | `127.0.0.1` | Redis server host |
| `REDIS_PASSWORD` | Prod | `null` | Redis password if configured |
| `REDIS_PORT` | Prod | `6379` | Redis port |

## Admin Bootstrap

| Variable | Required | Default | Description |
| --- | --- | --- | --- |
| `VYDIO_ADMIN_EMAIL` | Seed | `admin@vydio.example` | Initial admin email created by `AdminUserSeeder` |
| `VYDIO_ADMIN_PASSWORD` | Seed | — | Initial strong admin password |

## Security, Timeouts & Rate Limiting

| Variable | Required | Default | Description |
| --- | --- | --- | --- |
| `VYDIO_HTTP_TIMEOUT` | No | `8` | Outbound metadata HTTP timeout in seconds |
| `VYDIO_VERIFY_DNS` | No | `true` | Enforce DNS resolution & public IP checks (SSRF/DNS rebinding guard) |
| `VYDIO_TEMP_TTL_MINUTES` | No | `15` | Auto-cleanup TTL for temporary processing artifacts |
| `VYDIO_JOB_TIMEOUT` | No | `45` | Queue job execution timeout in seconds |
| `VYDIO_JOB_TRIES` | No | `2` | Maximum retry attempts for queued jobs |
| `VYDIO_RATE_LIMIT_INSPECT` | No | `30` | Default inspect requests per minute per IP |
| `VYDIO_RATE_LIMIT_DOWNLOAD` | No | `10` | Default download requests per minute per IP |
| `VYDIO_RATE_LIMIT_FORMS` | No | `5` | Default DMCA/contact/login submissions per minute per IP |

## Provider Authorization & Compliance

| Variable | Required | Default | Description |
| --- | --- | --- | --- |
| `VYDIO_YOUTUBE_OEMBED_ENABLED` | No | `true` | Enable official YouTube oEmbed metadata lookup |
| `VYDIO_YOUTUBE_AUTHORIZED_DOWNLOAD` | No | `false` | Must remain `false` unless an official authorized mechanism is available |
| `VYDIO_YOUTUBE_AUTHORIZED_ENDPOINT` | No | `null` | Official authorized YouTube API endpoint (if applicable) |
| `VYDIO_INSTAGRAM_GRAPH_TOKEN` | No | `null` | Official Meta/Instagram Graph API token |
| `VYDIO_INSTAGRAM_AUTHORIZED_DOWNLOAD` | No | `false` | Enable Instagram authorized downloads only with owner permission |
| `VYDIO_FACEBOOK_GRAPH_TOKEN` | No | `null` | Official Meta/Facebook Graph API token |
| `VYDIO_FACEBOOK_AUTHORIZED_DOWNLOAD` | No | `false` | Enable Facebook authorized downloads only with owner permission |
