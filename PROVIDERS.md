# Provider Architecture & Extension Guide

Vydio uses a clean, decoupled provider architecture so new video platforms can be added or disabled without modifying core controllers or frontend logic.

## Core Components

- `App\Services\Providers\Contracts\VideoProviderInterface`: Contract implemented by every provider.
- `App\Services\Providers\AbstractVideoProvider`: Shared strict domain matching and `UrlSecurityService` SSRF integration.
- `App\Services\Providers\ProviderManager`: Central registry that runs SSRF/DNS checks, resolves providers, enforces database enablement flags, and records privacy-preserving telemetry in `video_requests`.
- Built-in providers:
  - `App\Services\Providers\YouTubeProvider`
  - `App\Services\Providers\InstagramProvider`
  - `App\Services\Providers\FacebookProvider`

## Adding a New Provider

1. **Create a provider class** implementing `VideoProviderInterface` (or extending `AbstractVideoProvider`):
   - Define `slug()`, `name()`, and `allowedDomains()`.
   - Implement `validateUrl()` using `$this->guardUrl($url)` to enforce strict domain allowlists and SSRF protection.
   - Implement `checkCapabilities()` to evaluate database toggles, official API credentials, and legal compliance rules.
   - Implement `fetchMetadata()`, `availableFormats()`, and `processDownload()` (returning standardized `ProviderResult` DTOs).

2. **Register the class** in `config/vydio.php`:
   ```php
   'providers' => [
       \App\Services\Providers\YouTubeProvider::class,
       \App\Services\Providers\InstagramProvider::class,
       \App\Services\Providers\FacebookProvider::class,
       \App\Services\Providers\YourNewProvider::class,
   ],
   ```

3. **Seed a database record** in `providers` (via `ProviderSeeder` or a migration) with `downloads_enabled = false` by default and localized `compliance_notice_en` / `compliance_notice_ar`.

4. **Compliance Rules for All Providers**:
   - Never bypass DRM, paywalls, or authentication walls.
   - Never use unofficial scraping or signature-deciphering workarounds.
   - Never permanently store video files on the application server.
   - Always return clear user-facing explanations when downloading is unsupported.
