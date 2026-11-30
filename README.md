# Vydio — Professional Video Tools Platform

**Vydio** is a lightweight, modular, security-first web platform built with **Laravel 12**, **React 18**, **Vite**, and **Tailwind CSS**. It provides compliant video URL validation, authorized metadata inspection, capability transparency, bilingual SEO (English + Arabic RTL), advertising management, and a role-based Admin Dashboard.

## Core Compliance Principles

- **No DRM or Access-Control Bypass**: Vydio never bypasses DRM, login walls, paywalls, or platform security mechanisms.
- **No Unofficial Extraction**: Vydio does not scrape authenticated endpoints or assume publicly visible videos are downloadable.
- **YouTube Safeguard**: YouTube downloads are disabled by default (both in code and via admin API validation) unless an official, content-owner-authorized download mechanism is configured.
- **No Permanent Video Storage**: Vydio never permanently stores video files on application servers. Temporary processing artifacts auto-expire via `php artisan vydio:cleanup-temp`.

## Key Features

- **Modular Provider Architecture**: `VideoProviderInterface`, `YouTubeProvider`, `InstagramProvider`, `FacebookProvider`, and `ProviderManager`.
- **Security Hardening**: SSRF protection, private/reserved IP blocking, DNS rebinding checks, strict domain allowlists, CSRF protection, dynamic rate limiting, and hardened HTTP security headers.
- **Multilingual & RTL SEO**: Clean English (`/`) and Arabic RTL (`/ar`) URLs, server-rendered meta tags, canonical URLs, `hreflang` alternates, Open Graph, Twitter Cards, JSON-LD (`Organization`, `WebSite`, `BreadcrumbList`), dynamic `/sitemap.xml`, and `/robots.txt`.
- **Admin Dashboard (`/admin`)**: Role-based access (`admin`, `editor`), daily & monthly analytics, provider toggles, editable SEO & legal pages, policy-compliant AdSense/custom ad management (disabled by default), maintenance mode, rate-limit controls, request logs, and DMCA/contact inbox.
- **Legal & Compliance Suite**: Editable Privacy Policy, Terms of Service, Copyright Policy, DMCA Removal Requests (with submission form + tracking reference code), Contact Us (with form), About Us, and Acceptable Use Policy.

## Documentation

- [Installation Guide](INSTALLATION.md)
- [Production Deployment Guide](DEPLOYMENT.md)
- [Environment Variables Reference](ENVIRONMENT.md)
- [Provider Architecture & Extension Guide](PROVIDERS.md)
