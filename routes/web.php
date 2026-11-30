<?php

use App\Http\Controllers\Api\Admin\AdminAuthController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\LogController;
use App\Http\Controllers\Api\Admin\PageController;
use App\Http\Controllers\Api\Admin\ProviderController;
use App\Http\Controllers\Api\Admin\SettingsController;
use App\Http\Controllers\Api\ComplianceController;
use App\Http\Controllers\Api\ToolController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// SEO system routes
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');

// Session + CSRF-protected SPA API endpoints
Route::prefix('api')->group(function (): void {
    Route::get('/bootstrap', [ToolController::class, 'bootstrap']);
    Route::get('/pages/{slug}', [ToolController::class, 'page']);

    Route::post('/tools/inspect', [ToolController::class, 'inspect'])
        ->middleware('vydio.throttle:inspect');

    Route::post('/tools/download', [ToolController::class, 'download'])
        ->middleware('vydio.throttle:download');

    Route::post('/dmca/complaints', [ComplianceController::class, 'submitDmca'])
        ->middleware('vydio.throttle:forms');

    Route::post('/contact', [ComplianceController::class, 'submitContact'])
        ->middleware('vydio.throttle:forms');

    // Admin authentication & dashboard API
    Route::prefix('admin')->group(function (): void {
        Route::post('/login', [AdminAuthController::class, 'login'])
            ->middleware('vydio.throttle:forms');
        Route::post('/logout', [AdminAuthController::class, 'logout']);
        Route::get('/me', [AdminAuthController::class, 'me']);

        Route::middleware(['auth', 'role:admin,editor'])->group(function (): void {
            Route::get('/overview', [DashboardController::class, 'overview']);
            Route::get('/logs', [LogController::class, 'requests']);
            Route::get('/pages', [PageController::class, 'index']);
            Route::put('/pages/{page}', [PageController::class, 'update']);
            Route::get('/complaints', [LogController::class, 'complaints']);
            Route::put('/complaints/{complaint}', [LogController::class, 'updateComplaint']);
            Route::get('/messages', [LogController::class, 'messages']);
            Route::put('/messages/{message}', [LogController::class, 'updateMessage']);
        });

        Route::middleware(['auth', 'role:admin'])->group(function (): void {
            Route::get('/providers', [ProviderController::class, 'index']);
            Route::put('/providers/{provider}', [ProviderController::class, 'update']);
            Route::get('/settings', [SettingsController::class, 'index']);
            Route::put('/settings', [SettingsController::class, 'update']);
        });
    });
});

// Admin SPA routes
Route::get('/admin/{any?}', [AppController::class, 'show'])
    ->where('any', '.*')
    ->name('admin.app');

// Arabic (RTL) public routes
Route::get('/ar', fn (\Illuminate\Http\Request $request) => app(AppController::class)->show($request, 'ar', null))
    ->name('home.ar');
Route::get('/ar/{slug}', fn (\Illuminate\Http\Request $request, string $slug) => app(AppController::class)->show($request, 'ar', $slug))
    ->where('slug', '[a-z0-9-]+')
    ->name('page.ar');

// English (default) public routes
Route::get('/', fn (\Illuminate\Http\Request $request) => app(AppController::class)->show($request, 'en', null))
    ->name('home.en');
Route::get('/{slug}', fn (\Illuminate\Http\Request $request, string $slug) => app(AppController::class)->show($request, 'en', $slug))
    ->where('slug', '[a-z0-9-]+')
    ->name('page.en');
