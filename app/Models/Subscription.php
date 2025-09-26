<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Carbon\Carbon;

class Subscription extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'firebase_uid',
        'stripe_subscription_id',
        'stripe_customer_id',
        'plan_type',
        'plan_name',
        'price_monthly',
        'price_yearly',
        'billing_cycle',
        'max_audio_length_seconds',
        'max_memories_per_month',
        'unlimited_memories',
        'features',
        'status',
        'current_period_start',
        'current_period_end',
        'cancelled_at',
        'expires_at',
        'stripe_metadata',
    ];

    protected $casts = [
        'features' => AsCollection::class,
        'stripe_metadata' => AsCollection::class,
        'unlimited_memories' => 'boolean',
        'current_period_start' => 'datetime',
        'current_period_end' => 'datetime',
        'cancelled_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the user that owns the subscription.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'firebase_uid', 'firebase_uid');
    }

    /**
     * Check if subscription is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && 
               ($this->expires_at === null || $this->expires_at->isFuture());
    }

    /**
     * Check if subscription is expired.
     */
    public function isExpired(): bool
    {
        return $this->status === 'expired' || 
               ($this->expires_at !== null && $this->expires_at->isPast());
    }

    /**
     * Get the current price based on billing cycle.
     */
    public function getCurrentPriceAttribute(): int
    {
        return $this->billing_cycle === 'yearly' ? $this->price_yearly : $this->price_monthly;
    }

    /**
     * Get formatted price.
     */
    public function getFormattedPriceAttribute(): string
    {
        $price = $this->current_price;
        return '$' . number_format($price / 100, 2);
    }

    /**
     * Check if user can create more memories this month.
     */
    public function canCreateMemory(): bool
    {
        if ($this->unlimited_memories) {
            return true;
        }

        if (!$this->max_memories_per_month) {
            return true;
        }

        // Count memories created this month
        $memoriesThisMonth = Memory::where('firebase_uid', $this->firebase_uid)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return $memoriesThisMonth < $this->max_memories_per_month;
    }

    /**
     * Get remaining memories for this month.
     */
    public function getRemainingMemoriesAttribute(): int
    {
        if ($this->unlimited_memories) {
            return -1; // Unlimited
        }

        if (!$this->max_memories_per_month) {
            return -1; // No limit
        }

        $memoriesThisMonth = Memory::where('firebase_uid', $this->firebase_uid)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return max(0, $this->max_memories_per_month - $memoriesThisMonth);
    }

    /**
     * Scope for active subscriptions.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                    ->where(function($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
    }

    /**
     * Scope for expired subscriptions.
     */
    public function scopeExpired($query)
    {
        return $query->where('status', 'expired')
                    ->orWhere('expires_at', '<', now());
    }
}
