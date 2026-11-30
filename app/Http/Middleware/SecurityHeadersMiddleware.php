<?php

namespace App\Http\Middleware;

use App\Services\SettingsService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    public function __construct(
        private readonly SettingsService $settings,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $adsEnabled = (bool) $this->settings->get('ads_enabled', false);

        $scriptSrc = ["'self'", "'unsafe-inline'"];
        $frameSrc = ["'self'"];
        $imgSrc = ["'self'", 'data:', 'https:'];

        if (app()->environment('local')) {
            $scriptSrc[] = 'http://localhost:5173';
            $scriptSrc[] = 'http://127.0.0.1:5173';
        }

        if ($adsEnabled) {
            $scriptSrc[] = 'https://pagead2.googlesyndication.com';
            $scriptSrc[] = 'https://googleads.g.doubleclick.net';
            $frameSrc[] = 'https://googleads.g.doubleclick.net';
            $frameSrc[] = 'https://tpc.googlesyndication.com';
        }

        $csp = implode('; ', [
            "default-src 'self'",
            'script-src '.implode(' ', $scriptSrc),
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' data: https://fonts.gstatic.com",
            'img-src '.implode(' ', $imgSrc),
            "connect-src 'self'".(app()->environment('local') ? ' ws://localhost:5173 http://localhost:5173' : ''),
            'frame-src '.implode(' ', $frameSrc),
            "object-src 'none'",
            "base-uri 'self'",
            "frame-ancestors 'self'",
        ]);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
        $response->headers->set('X-XSS-Protection', '0');
        $response->headers->set('Content-Security-Policy', $csp);

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
