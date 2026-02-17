<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $connection = 'data';
    protected $table = 'payments';

    protected $casts = [
        'amount' => 'integer',
        'subtotal' => 'integer',
        'discount' => 'integer',
        'grand_total' => 'integer',
        'raw_request' => 'array',
        'raw_response' => 'array',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    protected $guarded = ['id'];

    const STATUSES = [
        'PENDING' => 'Pending',
        'PAID' => 'Paid',
        'EXPIRED' => 'Expired',
        'FAILED' => 'Failed',
        'CANCELLED' => 'Cancelled',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'user_id', 'id');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match (strtoupper($this->status)) {
            'PAID' => 'badge-success',
            'PENDING' => 'badge-warning',
            'EXPIRED' => 'badge-secondary',
            'FAILED', 'CANCELLED' => 'badge-danger',
            default => 'badge-info',
        };
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->grand_total ?? $this->amount, 0, ',', '.');
    }
}
