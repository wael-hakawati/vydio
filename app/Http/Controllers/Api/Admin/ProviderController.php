<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'providers' => Provider::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Provider $provider): JsonResponse
    {
        $validated = $request->validate([
            'is_enabled' => ['required', 'boolean'],
            'downloads_enabled' => ['required', 'boolean'],
            'compliance_notice_en' => ['nullable', 'string', 'max:2000'],
            'compliance_notice_ar' => ['nullable', 'string', 'max:2000'],
        ]);

        // Strict compliance safeguard for YouTube.
        if (
            $provider->slug === 'youtube'
            && $validated['downloads_enabled']
            && (! config('vydio.youtube.authorized_download_enabled') || empty(config('vydio.youtube.authorized_api_endpoint')))
        ) {
            return response()->json([
                'success' => false,
                'error_code' => 'COMPLIANCE_RESTRICTION',
                'message' => 'YouTube downloads cannot be enabled until an authorized download mechanism and official API endpoint are configured in server environment settings.',
            ], 422);
        }

        $provider->update([
            'is_enabled' => $validated['is_enabled'],
            'downloads_enabled' => $validated['downloads_enabled'],
            'compliance_notice_en' => $validated['compliance_notice_en'] ?? $provider->compliance_notice_en,
            'compliance_notice_ar' => $validated['compliance_notice_ar'] ?? $provider->compliance_notice_ar,
        ]);

        return response()->json([
            'success' => true,
            'provider' => $provider->fresh(),
        ]);
    }
}
