<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSubscription extends Model
{
    protected $connection = 'data';
    protected $table = 'user_subscriptions';

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'cancel_at' => 'datetime',
    ];

    protected $guarded = ['id'];

    /**
     * Get the user that owns the subscription.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'user_id', 'id');
    }

    /**
     * Get the subscription plan.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id', 'id');
    }
}
