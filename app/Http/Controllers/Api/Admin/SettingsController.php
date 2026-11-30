<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SettingsService $settings,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'settings' => $this->settings->all(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            // General & Maintenance
            'site_name' => ['sometimes', 'string', 'min:2', 'max:80'],
            'tagline_en' => ['sometimes', 'string', 'max:200'],
            'tagline_ar' => ['sometimes', 'string', 'max:200'],
            'organization_name' => ['sometimes', 'string', 'max:120'],
            'support_email' => ['sometimes', 'email', 'max:180'],
            'default_locale' => ['sometimes', 'in:en,ar'],
            'canonical_base_url' => ['sometimes', 'url', 'max:255'],
            'maintenance_mode' => ['sometimes', 'boolean'],
            'maintenance_message_en' => ['sometimes', 'string', 'max:500'],
            'maintenance_message_ar' => ['sometimes', 'string', 'max:500'],

            // SEO
            'seo_home_title_en' => ['sometimes', 'string', 'max:180'],
            'seo_home_title_ar' => ['sometimes', 'string', 'max:180'],
            'seo_home_description_en' => ['sometimes', 'string', 'max:320'],
            'seo_home_description_ar' => ['sometimes', 'string', 'max:320'],
            'seo_og_image_url' => ['sometimes', 'nullable', 'url', 'max:500'],
            'seo_twitter_handle' => ['sometimes', 'nullable', 'string', 'max:60'],

            // Advertising (AdSense + Custom Code)
            'ads_enabled' => ['sometimes', 'boolean'],
            'adsense_publisher_id' => ['sometimes', 'nullable', 'regex:/^(ca-pub-\d{10,20})?$/'],
            'ads_header_enabled' => ['sometimes', 'boolean'],
            'ads_header_desktop_slot' => ['sometimes', 'nullable', 'string', 'max:64'],
            'ads_header_mobile_slot' => ['sometimes', 'nullable', 'string', 'max:64'],
            'ads_header_custom_code' => ['sometimes', 'nullable', 'string', 'max:4000'],
            'ads_homepage_enabled' => ['sometimes', 'boolean'],
            'ads_homepage_desktop_slot' => ['sometimes', 'nullable', 'string', 'max:64'],
            'ads_homepage_mobile_slot' => ['sometimes', 'nullable', 'string', 'max:64'],
            'ads_homepage_custom_code' => ['sometimes', 'nullable', 'string', 'max:4000'],
            'ads_footer_enabled' => ['sometimes', 'boolean'],
            'ads_footer_desktop_slot' => ['sometimes', 'nullable', 'string', 'max:64'],
            'ads_footer_mobile_slot' => ['sometimes', 'nullable', 'string', 'max:64'],
            'ads_footer_custom_code' => ['sometimes', 'nullable', 'string', 'max:4000'],

            // Rate Limiting
            'rate_limit_inspect_per_minute' => ['sometimes', 'integer', 'min:1', 'max:300'],
            'rate_limit_download_per_minute' => ['sometimes', 'integer', 'min:1', 'max:120'],
            'rate_limit_forms_per_minute' => ['sometimes', 'integer', 'min:1', 'max:60'],
        ]);

        $groups = [
            'general' => ['site_name', 'tagline_en', 'tagline_ar', 'organization_name', 'support_email', 'default_locale', 'canonical_base_url'],
            'maintenance' => ['maintenance_mode', 'maintenance_message_en', 'maintenance_message_ar'],
            'seo' => ['seo_home_title_en', 'seo_home_title_ar', 'seo_home_description_en', 'seo_home_description_ar', 'seo_og_image_url', 'seo_twitter_handle'],
            'ads' => [
                'ads_enabled', 'adsense_publisher_id',
                'ads_header_enabled', 'ads_header_desktop_slot', 'ads_header_mobile_slot', 'ads_header_custom_code',
                'ads_homepage_enabled', 'ads_homepage_desktop_slot', 'ads_homepage_mobile_slot', 'ads_homepage_custom_code',
                'ads_footer_enabled', 'ads_footer_desktop_slot', 'ads_footer_mobile_slot', 'ads_footer_custom_code',
            ],
            'rate_limit' => ['rate_limit_inspect_per_minute', 'rate_limit_download_per_minute', 'rate_limit_forms_per_minute'],
        ];

        foreach ($groups as $group => $keys) {
            $subset = array_intersect_key($validated, array_flip($keys));
            if ($subset !== []) {
                $this->settings->setMany($subset, $group);
            }
        }

        return response()->json([
            'success' => true,
            'settings' => $this->settings->all(),
        ]);
    }
}
