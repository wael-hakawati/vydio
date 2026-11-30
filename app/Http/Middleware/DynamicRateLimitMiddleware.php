<?php

namespace App\Http\Middleware;

use App\Services\SettingsService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class DynamicRateLimitMiddleware
{
    public function __construct(
        private readonly SettingsService $settings,
    ) {}

    public function handle(Request $request, Closure $next, string $bucket = 'inspect'): Response
    {
        $maxAttempts = match ($bucket) {
            'download' => max(1, (int) $this->settings->get('rate_limit_download_per_minute', 10)),
            'forms' => max(1, (int) $this->settings->get('rate_limit_forms_per_minute', 5)),
            default => max(1, (int) $this->settings->get('rate_limit_inspect_per_minute', 30)),
        };

        $key = sprintf('vydio:rl:%s:%s', $bucket, sha1((string) $request->ip()));

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $retryAfter = RateLimiter::availableIn($key);

            return response()->json([
                'success' => false,
                'error_code' => 'RATE_LIMITED',
                'message' => 'Too many requests. Please wait a moment before trying again.',
                'retry_after' => $retryAfter,
            ], 429)->withHeaders([
                'Retry-After' => (string) $retryAfter,
                'X-RateLimit-Limit' => (string) $maxAttempts,
                'X-RateLimit-Remaining' => '0',
            ]);
        }

        RateLimiter::hit($key, 60);

        /** @var Response $response */
        $response = $next($request);
        $remaining = max(0, $maxAttempts - RateLimiter::attempts($key));

        $response->headers->set('X-RateLimit-Limit', (string) $maxAttempts);
        $response->headers->set('X-RateLimit-Remaining', (string) $remaining);

        return $response;
    }
}
