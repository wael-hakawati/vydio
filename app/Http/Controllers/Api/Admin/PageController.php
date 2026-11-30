<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'pages' => Page::query()->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, Page $page): JsonResponse
    {
        $validated = $request->validate([
            'is_published' => ['required', 'boolean'],
            'allow_ads' => ['required', 'boolean'],
            'title_en' => ['required', 'string', 'max:180'],
            'title_ar' => ['required', 'string', 'max:180'],
            'meta_title_en' => ['nullable', 'string', 'max:180'],
            'meta_title_ar' => ['nullable', 'string', 'max:180'],
            'meta_description_en' => ['nullable', 'string', 'max:320'],
            'meta_description_ar' => ['nullable', 'string', 'max:320'],
            'content_en' => ['required', 'string'],
            'content_ar' => ['required', 'string'],
        ]);

        // Never enable ads on DMCA/copyright complaint pages to stay compliant with publisher policies.
        if (in_array($page->slug, ['dmca', 'copyright-policy'], true)) {
            $validated['allow_ads'] = false;
        }

        $page->update([
            ...$validated,
            'updated_by' => $request->user()?->id,
        ]);

        return response()->json([
            'success' => true,
            'page' => $page->fresh(),
        ]);
    }
}
