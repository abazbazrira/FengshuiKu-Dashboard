<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $connection = 'data';
    protected $table = 'users';

    const STATUS_ACTIVE = 'ACTIVE';
    const STATUS_EXPIRED = 'EXPIRED';
    const STATUS_TRIAL = 'TRIAL';

    const DISCOUNT_TYPE = [
        'PERCENT' => 'PERCENT',
        'FIXED' => 'FIXED',
    ];

    const STATUSES = [
        self::STATUS_ACTIVE => 'Active',
        self::STATUS_EXPIRED => 'Expired',
        self::STATUS_TRIAL => 'Trial',
    ];

    protected $fillable = [];
    protected $guarded = ['id'];
    protected $hidden = ['created_at', 'updated_at'];

    /**
     * Get all subscriptions for this member.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(UserSubscription::class, 'user_id', 'id');
    }

    /**
     * Get the latest subscription.
     */
    public function latestSubscription(): HasOne
    {
        return $this->hasOne(UserSubscription::class, 'user_id', 'id')
            ->latest('created_at');
    }

    /**
     * Get the subscription status based on user_subscriptions table.
     */
    public function getSubscriptionStatusAttribute(): string
    {
        $subscription = $this->latestSubscription;

        if (!$subscription) {
            return self::STATUS_TRIAL;
        }

        // Check if subscription has ended
        if ($subscription->end_at && $subscription->end_at->isPast()) {
            return self::STATUS_EXPIRED;
        }

        // Check if subscription is active
        if ($subscription->status === 'ACTIVE') {
            return self::STATUS_ACTIVE;
        }

        return self::STATUS_EXPIRED;
    }

    /**
     * Get badge class for subscription status.
     */
    public function getSubscriptionBadgeClassAttribute(): string
    {
        return match ($this->subscription_status) {
            self::STATUS_ACTIVE => 'badge-success',
            self::STATUS_EXPIRED => 'badge-secondary',
            self::STATUS_TRIAL => 'badge-warning',
            default => 'badge-info',
        };
    }

    /**
     * Scope to filter by subscription status.
     */
    public function scopeSubscriptionStatus($query, string $status)
    {
        if ($status === self::STATUS_ACTIVE) {
            // Active = Has a subscription that is active and not expired
            return $query->whereHas('subscriptions', function ($q) {
                $q->where('status', 'ACTIVE')
                  ->where(function ($q2) {
                      $q2->whereNull('end_at')
                         ->orWhere('end_at', '>', now());
                  });
            });
        }

        if ($status === self::STATUS_EXPIRED) {
            // Expired = Has subscriptions, but none are active
            return $query->whereHas('subscriptions')
                ->whereDoesntHave('subscriptions', function ($q) {
                    $q->where('status', 'ACTIVE')
                      ->where(function ($q2) {
                          $q2->whereNull('end_at')
                             ->orWhere('end_at', '>', now());
                      });
                });
        }

        if ($status === self::STATUS_TRIAL) {
            // Trial = Never had a subscription
            return $query->whereDoesntHave('subscriptions');
        }

        return $query;
    }
}
