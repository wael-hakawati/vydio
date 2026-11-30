<?php

use Illuminate\Support\Facades\Route;

// Health probe for external monitoring / Nginx upstream checks
Route::get('/health', fn () => response()->json([
    'status' => 'ok',
    'app' => config('vydio.name', 'Vydio'),
    'timestamp' => now()->toIso8601String(),
]));
