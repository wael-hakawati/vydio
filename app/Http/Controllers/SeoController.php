<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Services\SettingsService;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function __construct(
        private readonly SettingsService $settings,
    ) {}

    public function robots(): Response
    {
        $baseUrl = rtrim((string) $this->settings->get('canonical_base_url', config('app.url')), '/');

        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /api/',
            '',
            "Sitemap: {$baseUrl}/sitemap.xml",
            '',
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $baseUrl = rtrim((string) $this->settings->get('canonical_base_url', config('app.url')), '/');
        $pages = Page::query()->where('is_published', true)->orderBy('id')->get();

        $urls = [
            [
                'path' => '',
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
        ];

        foreach ($pages as $page) {
            $urls[] = [
                'path' => '/'.$page->slug,
                'lastmod' => ($page->updated_at ?? now())->toAtomString(),
                'changefreq' => $page->page_type === 'landing' ? 'weekly' : 'monthly',
                'priority' => $page->page_type === 'landing' ? '0.8' : '0.5',
            ];
        }

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';

        foreach ($urls as $item) {
            $enUrl = $baseUrl.($item['path'] === '' ? '/' : $item['path']);
            $arUrl = $baseUrl.'/ar'.$item['path'];

            foreach ([$enUrl, $arUrl] as $loc) {
                $xml[] = '  <url>';
                $xml[] = '    <loc>'.e($loc).'</loc>';
                $xml[] = '    <xhtml:link rel="alternate" hreflang="en" href="'.e($enUrl).'"/>';
                $xml[] = '    <xhtml:link rel="alternate" hreflang="ar" href="'.e($arUrl).'"/>';
                $xml[] = '    <xhtml:link rel="alternate" hreflang="x-default" href="'.e($enUrl).'"/>';
                $xml[] = '    <lastmod>'.$item['lastmod'].'</lastmod>';
                $xml[] = '    <changefreq>'.$item['changefreq'].'</changefreq>';
                $xml[] = '    <priority>'.$item['priority'].'</priority>';
                $xml[] = '  </url>';
            }
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
