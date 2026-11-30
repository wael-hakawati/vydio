<?php

return [
    'name' => env('APP_NAME', 'Vydio'),

    'locales' => ['en', 'ar'],
    'default_locale' => env('VYDIO_DEFAULT_LOCALE', 'en'),

    'providers' => [
        \App\Services\Providers\YouTubeProvider::class,
        \App\Services\Providers\InstagramProvider::class,
        \App\Services\Providers\FacebookProvider::class,
    ],

    'security' => [
        'http_timeout_seconds' => (int) env('VYDIO_HTTP_TIMEOUT', 8),
        'max_url_length' => 2048,
        'verify_dns_in_tests' => env('VYDIO_VERIFY_DNS', true),
        'temp_download_ttl_minutes' => (int) env('VYDIO_TEMP_TTL_MINUTES', 15),
    ],

    'rate_limits' => [
        'inspect_per_minute' => (int) env('VYDIO_RATE_LIMIT_INSPECT', 30),
        'download_per_minute' => (int) env('VYDIO_RATE_LIMIT_DOWNLOAD', 10),
        'forms_per_minute' => (int) env('VYDIO_RATE_LIMIT_FORMS', 5),
    ],

    'queue' => [
        'connection' => env('QUEUE_CONNECTION', 'database'),
        'job_timeout' => (int) env('VYDIO_JOB_TIMEOUT', 45),
        'job_tries' => (int) env('VYDIO_JOB_TRIES', 2),
    ],

    'youtube' => [
        'oembed_enabled' => (bool) env('VYDIO_YOUTUBE_OEMBED_ENABLED', true),
        // YouTube downloads MUST remain disabled unless an authorized download mechanism is configured.
        'authorized_download_enabled' => (bool) env('VYDIO_YOUTUBE_AUTHORIZED_DOWNLOAD', false),
        'authorized_api_endpoint' => env('VYDIO_YOUTUBE_AUTHORIZED_ENDPOINT'),
    ],

    'instagram' => [
        'graph_api_token' => env('VYDIO_INSTAGRAM_GRAPH_TOKEN'),
        'authorized_download_enabled' => (bool) env('VYDIO_INSTAGRAM_AUTHORIZED_DOWNLOAD', false),
    ],

    'facebook' => [
        'graph_api_token' => env('VYDIO_FACEBOOK_GRAPH_TOKEN'),
        'authorized_download_enabled' => (bool) env('VYDIO_FACEBOOK_AUTHORIZED_DOWNLOAD', false),
    ],
];
