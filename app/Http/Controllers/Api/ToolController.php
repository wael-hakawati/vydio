<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\Providers\ProviderManager;
use App\Services\SettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function __construct(
        private readonly ProviderManager $providerManager,
        private readonly SettingsService $settings,
    ) {}

    public function bootstrap(Request $request): JsonResponse
    {
        $locale = $this->resolveLocale($request);

        $pages = Page::query()
            ->where('is_published', true)
            ->orderBy('id')
            ->get()
            ->map(fn (Page $page) => [
                'slug' => $page->slug,
                'page_type' => $page->page_type,
                'title' => $locale === 'ar' ? $page->title_ar : $page->title_en,
                'allow_ads' => $page->allow_ads,
            ])
            ->values();

        return response()->json([
            'locale' => $locale,
            'dir' => $locale === 'ar' ? 'rtl' : 'ltr',
            'settings' => $this->settings->publicConfig(),
            'providers' => $this->providerManager->publicProviders($locale),
            'pages' => $pages,
        ]);
    }

    public function inspect(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
            'locale' => ['nullable', 'string', 'in:en,ar'],
        ]);

        $locale = $validated['locale'] ?? $this->resolveLocale($request);

        $result = $this->providerManager->inspect(
            $validated['url'],
            (string) $request->ip(),
            $locale
        );

        $httpStatus = match ($result->status) {
            'blocked' => 403,
            'failed' => 422,
            default => 200,
        };

        return response()->json($result->toArray(), $httpStatus);
    }

    public function download(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'string', 'max:2048'],
            'format_id' => ['required', 'string', 'max:64'],
            'locale' => ['nullable', 'string', 'in:en,ar'],
        ]);

        $locale = $validated['locale'] ?? $this->resolveLocale($request);

        $result = $this->providerManager->requestDownload(
            $validated['url'],
            $validated['format_id'],
            (string) $request->ip(),
            $locale
        );

        $httpStatus = match ($result->status) {
            'blocked' => 403,
            'failed' => 422,
            'unsupported' => 403,
            default => 200,
        };

        return response()->json($result->toArray(), $httpStatus);
    }

    public function page(Request $request, string $slug): JsonResponse
    {
        $locale = $this->resolveLocale($request);

        $page = Page::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if (! $page) {
            return response()->json([
                'success' => false,
                'error_code' => 'PAGE_NOT_FOUND',
                'message' => $locale === 'ar' ? 'الصفحة المطلوبة غير موجودة.' : 'The requested page could not be found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'page' => $page->localized($locale),
        ]);
    }

    private function resolveLocale(Request $request): string
    {
        $lang = $request->query('lang', $request->header('X-Locale', 'en'));

        return in_array($lang, ['en', 'ar'], true) ? $lang : 'en';
    }
}
