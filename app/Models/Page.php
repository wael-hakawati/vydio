<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'page_type',
        'is_published',
        'allow_ads',
        'title_en',
        'title_ar',
        'meta_title_en',
        'meta_title_ar',
        'meta_description_en',
        'meta_description_ar',
        'content_en',
        'content_ar',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'allow_ads' => 'boolean',
        ];
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function localized(string $locale = 'en'): array
    {
        $isAr = $locale === 'ar';

        return [
            'slug' => $this->slug,
            'page_type' => $this->page_type,
            'allow_ads' => $this->allow_ads,
            'title' => $isAr ? $this->title_ar : $this->title_en,
            'meta_title' => $isAr
                ? ($this->meta_title_ar ?: $this->title_ar)
                : ($this->meta_title_en ?: $this->title_en),
            'meta_description' => $isAr
                ? ($this->meta_description_ar ?: '')
                : ($this->meta_description_en ?: ''),
            'content' => $isAr ? $this->content_ar : $this->content_en,
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
