<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'is_enabled',
        'downloads_enabled',
        'requires_authorization',
        'allowed_domains',
        'compliance_notice_en',
        'compliance_notice_ar',
        'config',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'downloads_enabled' => 'boolean',
            'requires_authorization' => 'boolean',
            'allowed_domains' => 'array',
            'config' => 'array',
            'sort_order' => 'integer',
        ];
    }

    public function complianceNotice(string $locale = 'en'): string
    {
        if ($locale === 'ar' && ! empty($this->compliance_notice_ar)) {
            return $this->compliance_notice_ar;
        }

        return (string) ($this->compliance_notice_en ?? '');
    }
}
