<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Knowledge extends Model
{
    protected $connection = 'data';
    protected $table = 'knowledges';

    protected $fillable = [
        'title',
        'type',
        'file_path',
        'description',
        'is_active',
        'sync_status',
        'synced_at',
        'sync_error',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'synced_at' => 'datetime',
    ];

    protected $guarded = ['id'];

    const TYPES = [
        'pdf' => 'PDF',
        'document' => 'Document',
        'video' => 'Video',
        'other' => 'Other',
    ];

    const SYNC_STATUSES = [
        'pending' => 'Pending',
        'processing' => 'Processing',
        'synced' => 'Synced',
        'failed' => 'Failed',
    ];

    public function getSyncStatusBadgeClassAttribute(): string
    {
        return match ($this->sync_status) {
            'pending' => 'badge-warning',
            'processing' => 'badge-info',
            'synced' => 'badge-success',
            'failed' => 'badge-danger',
            default => 'badge-secondary',
        };
    }
}

