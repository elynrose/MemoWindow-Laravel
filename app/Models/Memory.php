<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Carbon\Carbon;

/**
 * Class Memory
 *
 * Represents a user's voice memory with waveform visualization.
 * This is the core model of the MemoWindow application, storing
 * audio recordings transformed into beautiful waveform art.
 *
 * Each memory consists of:
 * - An audio file stored in Firebase Storage
 * - A generated waveform composition image
 * - A QR code for easy sharing
 * - Metadata about the recording
 *
 * @package App\Models
 * @author Taylor Otwell <taylor@laravel.com>
 * @version 1.0.0
 *
 * @property int $id
 * @property string $firebase_uid Firebase user identifier
 * @property string $title Memory title (e.g., "Mom's Laughter")
 * @property string|null $original_name Original audio filename
 * @property string $image_url Firebase Storage URL for waveform image
 * @property string|null $audio_url Firebase Storage URL for audio file
 * @property string|null $qr_url QR code image URL
 * @property string|null $play_url Public URL for playing the memory
 * @property string $unique_id Unique identifier for public sharing
 * @property array|null $metadata Additional metadata (duration, format, etc.)
 * @property bool $is_public Whether memory can be publicly accessed
 * @property int $play_count Number of times memory has been played
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 *
 * @property-read User $user
 * @property-read \Illuminate\Database\Eloquent\Collection|Order[] $orders
 */
class Memory extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'memories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'firebase_uid',
        'title',
        'description',
        'original_name',
        'image_url',
        'audio_url',
        'qr_url',
        'play_url',
        'unique_id',
        'custom_url',
        'metadata',
        'is_public',
        'play_count',
        'waveform_color',
        'background_color',
        'text_color',
        'font_family',
        'font_weight',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<string>
     */
    protected $hidden = [
        'firebase_uid', // Hide sensitive Firebase UID
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'metadata' => AsCollection::class,
        'is_public' => 'boolean',
        'play_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the user that owns the memory.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'firebase_uid', 'firebase_uid');
    }

    /**
     * Get all orders for this memory.
     *
     * @return HasMany
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope a query to only include public memories.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope a query to only include memories for a specific user.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $firebaseUid
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForUser($query, string $firebaseUid)
    {
        return $query->where('firebase_uid', $firebaseUid);
    }

    /**
     * Get the duration of the audio in seconds from metadata.
     *
     * @return float|null
     */
    public function getDurationAttribute(): ?float
    {
        return $this->metadata['duration'] ?? null;
    }

    /**
     * Get a formatted duration string (e.g., "2m 30s").
     *
     * @return string|null
     */
    public function getFormattedDurationAttribute(): ?string
    {
        $duration = $this->getDurationAttribute();
        if (!$duration) {
            return null;
        }

        $minutes = intval($duration / 60);
        $seconds = intval($duration % 60);

        if ($minutes > 0) {
            return "{$minutes}m {$seconds}s";
        }

        return "{$seconds}s";
    }

    /**
     * Increment the play count for this memory.
     *
     * @return bool
     */
    public function incrementPlayCount(): bool
    {
        return $this->increment('play_count');
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName(): string
    {
        return 'unique_id';
    }

    /**
     * Generate a unique identifier for public sharing.
     *
     * @return string
     */
    public static function generateUniqueId(): string
    {
        do {
            $uniqueId = 'mw_' . time() . '_' . \Illuminate\Support\Str::random(9);
        } while (static::where('unique_id', $uniqueId)->exists());

        return $uniqueId;
    }
}
