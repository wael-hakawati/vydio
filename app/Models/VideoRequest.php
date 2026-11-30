<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoRequest extends Model
{
    protected $fillable = [
        'uuid',
        'provider_slug',
        'normalized_url',
        'url_hash',
        'action_type',
        'status',
        'error_code',
        'error_message',
        'response_time_ms',
        'ip_hash',
        'locale',
        'metadata_summary',
    ];

    protected function casts(): array
    {
        return [
            'response_time_ms' => 'integer',
            'metadata_summary' => 'array',
        ];
    }
}
