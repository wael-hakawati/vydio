<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Services\Providers\ProviderManager;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppController extends Controller
{
    public function __construct(
        private readonly SettingsService $settings,
        private readonly ProviderManager $providerManager,
    ) {}

    public function show(Request $request, ?string $locale = null, ?string $slug = null): View
    {
        $resolvedLocale = in_array($locale, ['en', 'ar'], true) ? $locale : 'en';
        $publicSettings = $this->settings->publicConfig();
        $baseUrl = rtrim($publicSettings['canonical_base_url'] ?: url('/'), '/');
        $isAdmin = str_starts_with(ltrim($request->path(), '/'), 'admin');

        $page = null;
        if (! $isAdmin && $slug) {
            $page = Page::query()->where('slug', $slug)->where('is_published', true)->first();
        }

        $siteName = $publicSettings['site_name'];
        $title = $page
            ? $page->localized($resolvedLocale)['meta_title']
            : ($resolvedLocale === 'ar'
                ? $publicSettings['seo']['home_title_ar']
                : $publicSettings['seo']['home_title_en']);

        if ($isAdmin) {
            $title = "Admin Dashboard — {$siteName}";
        }

        $description = $page
            ? $page->localized($resolvedLocale)['meta_description']
            : ($resolvedLocale === 'ar'
                ? $publicSettings['seo']['home_description_ar']
                : $publicSettings['seo']['home_description_en']);

        $cleanSlug = $slug ? '/'.$slug : '';
        $enCanonical = $baseUrl.($cleanSlug === '' ? '/' : $cleanSlug);
        $arCanonical = $baseUrl.'/ar'.$cleanSlug;
        $canonicalUrl = $resolvedLocale === 'ar' ? $arCanonical : $enCanonical;

        $structuredData = $this->buildStructuredData(
            $siteName,
            $publicSettings['organization_name'],
            $baseUrl,
            $canonicalUrl,
            $resolvedLocale,
            $page
        );

        $pagesList = Page::query()
            ->where('is_published', true)
            ->orderBy('id')
            ->get()
            ->map(fn (Page $p) => [
                'slug' => $p->slug,
                'page_type' => $p->page_type,
                'title' => $resolvedLocale === 'ar' ? $p->title_ar : $p->title_en,
                'allow_ads' => $p->allow_ads,
            ])
            ->values();

        return view('app', [
            'locale' => $resolvedLocale,
            'dir' => $resolvedLocale === 'ar' ? 'rtl' : 'ltr',
            'isAdmin' => $isAdmin,
            'seo' => [
                'title' => $title,
                'description' => $description,
                'canonical' => $canonicalUrl,
                'en_url' => $enCanonical,
                'ar_url' => $arCanonical,
                'og_image' => $publicSettings['seo']['og_image_url'],
                'twitter_handle' => $publicSettings['seo']['twitter_handle'],
                'robots' => $isAdmin ? 'noindex, nofollow' : 'index, follow',
            ],
            'structuredData' => $structuredData,
            'adsensePublisherId' => ($publicSettings['ads']['enabled'] && ! $isAdmin && ! empty($publicSettings['ads']['adsense_publisher_id']))
                ? $publicSettings['ads']['adsense_publisher_id']
                : null,
            'initialData' => [
                'locale' => $resolvedLocale,
                'dir' => $resolvedLocale === 'ar' ? 'rtl' : 'ltr',
                'settings' => $publicSettings,
                'providers' => $this->providerManager->publicProviders($resolvedLocale),
                'pages' => $pagesList,
                'currentPage' => $page ? $page->localized($resolvedLocale) : null,
            ],
        ]);
    }

    private function buildStructuredData(
        string $siteName,
        string $orgName,
        string $baseUrl,
        string $canonicalUrl,
        string $locale,
        ?Page $page
    ): array {
        $graph = [
            [
                '@type' => 'Organization',
                'name' => $orgName,
                'url' => $baseUrl.'/',
            ],
            [
                '@type' => 'WebSite',
                'name' => $siteName,
                'url' => $baseUrl.'/',
                'inLanguage' => ['en', 'ar'],
            ],
        ];

        if ($page) {
            $localized = $page->localized($locale);
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => $locale === 'ar' ? 'الرئيسية' : 'Home',
                        'item' => $locale === 'ar' ? $baseUrl.'/ar' : $baseUrl.'/',
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => $localized['title'],
                        'item' => $canonicalUrl,
                    ],
                ],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }
}
