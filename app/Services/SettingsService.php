<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SettingsService
{
    private const CACHE_KEY = 'vydio:site_settings:all';

    public function all(): array
    {
        if (! Schema::hasTable('site_settings')) {
            return $this->defaults();
        }

        return Cache::remember(self::CACHE_KEY, 300, function (): array {
            $stored = SiteSetting::query()->get()->mapWithKeys(
                fn (SiteSetting $setting) => [$setting->key => $setting->typedValue()]
            )->all();

            return array_merge($this->defaults(), $stored);
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        return $all[$key] ?? $default;
    }

    public function setMany(array $values, string $group = 'general'): void
    {
        foreach ($values as $key => $value) {
            $type = $this->inferType($value);
            $serialized = match ($type) {
                'boolean' => $value ? '1' : '0',
                'integer' => (string) ((int) $value),
                'json' => json_encode($value, JSON_UNESCAPED_UNICODE),
                default => $value === null ? null : (string) $value,
            };

            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'group' => $group,
                    'value' => $serialized,
                    'type' => $type,
                ]
            );
        }

        $this->flushCache();
    }

    public function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function publicConfig(): array
    {
        $all = $this->all();

        return [
            'site_name' => $all['site_name'],
            'tagline_en' => $all['tagline_en'],
            'tagline_ar' => $all['tagline_ar'],
            'organization_name' => $all['organization_name'],
            'support_email' => $all['support_email'],
            'default_locale' => $all['default_locale'],
            'canonical_base_url' => rtrim((string) $all['canonical_base_url'], '/'),
            'maintenance_mode' => (bool) $all['maintenance_mode'],
            'maintenance_message_en' => $all['maintenance_message_en'],
            'maintenance_message_ar' => $all['maintenance_message_ar'],
            'seo' => [
                'home_title_en' => $all['seo_home_title_en'],
                'home_title_ar' => $all['seo_home_title_ar'],
                'home_description_en' => $all['seo_home_description_en'],
                'home_description_ar' => $all['seo_home_description_ar'],
                'og_image_url' => $all['seo_og_image_url'],
                'twitter_handle' => $all['seo_twitter_handle'],
            ],
            'ads' => [
                'enabled' => (bool) $all['ads_enabled'],
                'adsense_publisher_id' => $all['adsense_publisher_id'],
                'slots' => [
                    'header' => [
                        'enabled' => (bool) $all['ads_header_enabled'],
                        'desktop_slot' => $all['ads_header_desktop_slot'],
                        'mobile_slot' => $all['ads_header_mobile_slot'],
                        'custom_code' => $all['ads_header_custom_code'],
                    ],
                    'homepage_content' => [
                        'enabled' => (bool) $all['ads_homepage_enabled'],
                        'desktop_slot' => $all['ads_homepage_desktop_slot'],
                        'mobile_slot' => $all['ads_homepage_mobile_slot'],
                        'custom_code' => $all['ads_homepage_custom_code'],
                    ],
                    'footer' => [
                        'enabled' => (bool) $all['ads_footer_enabled'],
                        'desktop_slot' => $all['ads_footer_desktop_slot'],
                        'mobile_slot' => $all['ads_footer_mobile_slot'],
                        'custom_code' => $all['ads_footer_custom_code'],
                    ],
                ],
            ],
        ];
    }

    public function defaults(): array
    {
        return [
            'site_name' => 'Vydio',
            'tagline_en' => 'Professional Video URL Inspection & Authorized Media Tools',
            'tagline_ar' => 'منصة احترافية لفحص روابط الفيديو وأدوات الوسائط المصرح بها',
            'organization_name' => 'Vydio Platform',
            'support_email' => 'support@vydio.example',
            'default_locale' => 'en',
            'canonical_base_url' => config('app.url', 'http://localhost'),
            'maintenance_mode' => false,
            'maintenance_message_en' => 'Vydio is currently undergoing scheduled maintenance. Please check back shortly.',
            'maintenance_message_ar' => 'تخضع منصة فيديو حالياً لصيانة مجدولة. يرجى العودة قريباً.',

            // SEO defaults
            'seo_home_title_en' => 'Vydio — Professional Video Tools & Compliant Media Inspector',
            'seo_home_title_ar' => 'فيدو (Vydio) — أدوات الفيديو الاحترافية وفحص الروابط المتوافق مع السياسات',
            'seo_home_description_en' => 'Inspect video URLs, verify platform permissions, view authorized metadata, and check supported media formats for YouTube, Instagram, and Facebook.',
            'seo_home_description_ar' => 'افحص روابط الفيديو وتحقق من صلاحيات المنصات واستعرض البيانات الوصفية المصرح بها لصيغ يوتيوب وإنستغرام وفيسبوك بأمان وسرعة.',
            'seo_og_image_url' => '',
            'seo_twitter_handle' => '@vydioapp',

            // Advertising (STRICTLY DISABLED BY DEFAULT)
            'ads_enabled' => false,
            'adsense_publisher_id' => '',
            'ads_header_enabled' => false,
            'ads_header_desktop_slot' => '',
            'ads_header_mobile_slot' => '',
            'ads_header_custom_code' => '',
            'ads_homepage_enabled' => false,
            'ads_homepage_desktop_slot' => '',
            'ads_homepage_mobile_slot' => '',
            'ads_homepage_custom_code' => '',
            'ads_footer_enabled' => false,
            'ads_footer_desktop_slot' => '',
            'ads_footer_mobile_slot' => '',
            'ads_footer_custom_code' => '',

            // Rate limits
            'rate_limit_inspect_per_minute' => 30,
            'rate_limit_download_per_minute' => 10,
            'rate_limit_forms_per_minute' => 5,
        ];
    }

    private function inferType(mixed $value): string
    {
        return match (true) {
            is_bool($value) => 'boolean',
            is_int($value) => 'integer',
            is_array($value) => 'json',
            default => 'string',
        };
    }
}
