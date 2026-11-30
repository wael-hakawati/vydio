<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CopyrightComplaint extends Model
{
    protected $fillable = [
        'reference_code',
        'claimant_name',
        'claimant_email',
        'organization',
        'target_url',
        'copyrighted_work_description',
        'good_faith_statement',
        'accuracy_statement',
        'signature',
        'status',
        'admin_notes',
        'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'good_faith_statement' => 'boolean',
            'accuracy_statement' => 'boolean',
        ];
    }
}
