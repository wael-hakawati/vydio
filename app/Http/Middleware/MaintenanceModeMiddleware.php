<?php

namespace App\Http\Middleware;

use App\Services\SettingsService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceModeMiddleware
{
    public function __construct(
        private readonly SettingsService $settings,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! (bool) $this->settings->get('maintenance_mode', false)) {
            return $next($request);
        }

        // Always allow admin routes, auth routes, health checks, and authenticated admins.
        if (
            $request->is('admin', 'admin/*', 'api/admin/*', 'up', 'robots.txt')
            || ($request->user() && $request->user()->isAdmin())
        ) {
            return $next($request);
        }

        $locale = str_starts_with($request->path(), 'ar') ? 'ar' : 'en';
        $message = $locale === 'ar'
            ? (string) $this->settings->get('maintenance_message_ar')
            : (string) $this->settings->get('maintenance_message_en');

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'error_code' => 'MAINTENANCE_MODE',
                'message' => $message,
            ], 503);
        }

        return response()->view('maintenance', [
            'locale' => $locale,
            'siteName' => (string) $this->settings->get('site_name', 'Vydio'),
            'message' => $message,
        ], 503);
    }
}
