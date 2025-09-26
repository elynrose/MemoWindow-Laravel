<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Carbon\Carbon;

/**
 * Class Order
 *
 * Represents a print order for memory waveforms.
 * Integrates with Stripe for payments and Printful for fulfillment.
 *
 * @package App\Models
 * @author Taylor Otwell <taylor@laravel.com>
 * @version 1.0.0
 *
 * @property int $id
 * @property string $firebase_uid Firebase user identifier
 * @property int $memory_id Associated memory ID
 * @property string $stripe_payment_intent_id Stripe payment intent ID
 * @property string|null $stripe_session_id Stripe checkout session ID
 * @property string|null $printful_order_id Printful order ID
 * @property string $product_variant_id Product variant identifier
 * @property string $product_name Product name at time of order
 * @property string $product_size Product size
 * @property int $quantity Number of items ordered
 * @property int $unit_price Price per unit in cents
 * @property int $total_amount Total amount in cents
 * @property string $currency Currency code
 * @property string $status Order status
 * @property string $payment_status Payment status
 * @property string $customer_name Customer full name
 * @property string $customer_email Customer email address
 * @property array|null $shipping_address Shipping address details
 * @property array|null $billing_address Billing address details
 * @property array|null $printful_response Printful API responses
 * @property array|null $stripe_metadata Stripe payment metadata
 * @property string|null $tracking_number Shipping tracking number
 * @property string|null $tracking_url Tracking URL
 * @property Carbon|null $shipped_at When order was shipped
 * @property Carbon|null $delivered_at When order was delivered
 * @property string|null $notes Order notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 *
 * @property-read User $user
 * @property-read Memory $memory
 */
class Order extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'firebase_uid',
        'memory_id',
        'stripe_payment_intent_id',
        'stripe_session_id',
        'printful_order_id',
        'product_variant_id',
        'product_name',
        'product_size',
        'quantity',
        'unit_price',
        'total_amount',
        'currency',
        'status',
        'printful_status',
        'payment_status',
        'customer_name',
        'customer_email',
        'recipient_name',
        'recipient_email',
        'shipping_address',
        'billing_address',
        'printful_response',
        'stripe_metadata',
        'tracking_number',
        'tracking_url',
        'shipped_at',
        'delivered_at',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'integer',
        'total_amount' => 'integer',
        'shipping_address' => AsCollection::class,
        'billing_address' => AsCollection::class,
        'printful_response' => AsCollection::class,
        'stripe_metadata' => AsCollection::class,
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the user that owns the order.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'firebase_uid', 'firebase_uid');
    }

    /**
     * Get the memory that was ordered.
     *
     * @return BelongsTo
     */
    public function memory(): BelongsTo
    {
        return $this->belongsTo(Memory::class);
    }

    /**
     * Scope a query to only include orders with specific status.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include paid orders.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    /**
     * Get the formatted total amount.
     *
     * @return string
     */
    public function getFormattedTotalAttribute(): string
    {
        return '$' . number_format($this->total_amount / 100, 2);
    }

    /**
     * Check if the order is paid.
     *
     * @return bool
     */
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    /**
     * Check if the order is shipped.
     *
     * @return bool
     */
    public function isShipped(): bool
    {
        return in_array($this->status, ['shipped', 'delivered']);
    }

    /**
     * Mark the order as shipped.
     *
     * @param string|null $trackingNumber
     * @param string|null $trackingUrl
     * @return bool
     */
    public function markAsShipped(?string $trackingNumber = null, ?string $trackingUrl = null): bool
    {
        return $this->update([
            'status' => 'shipped',
            'tracking_number' => $trackingNumber,
            'tracking_url' => $trackingUrl,
            'shipped_at' => now(),
        ]);
    }
}
