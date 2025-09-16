<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Carbon\Carbon;

/**
 * Class User
 *
 * Represents a MemoWindow application user with Firebase authentication support.
 * Extends Laravel's default User model to include Firebase integration,
 * social authentication, and role-based permissions.
 *
 * @package App\Models
 * @author Taylor Otwell <taylor@laravel.com>
 * @version 1.0.0
 *
 * @property int $id
 * @property string|null $firebase_uid Firebase user identifier
 * @property string|null $google_id Google OAuth identifier
 * @property string $name Full name of the user
 * @property string $email Email address
 * @property Carbon|null $email_verified_at
 * @property string|null $avatar_url Profile picture URL
 * @property string $auth_provider Authentication provider (email, google, firebase)
 * @property bool $is_admin Admin user flag
 * @property Carbon|null $last_login_at Last login timestamp
 * @property array|null $preferences User preferences and settings
 * @property string $password Hashed password
 * @property string|null $remember_token
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|Memory[] $memories
 * @property-read \Illuminate\Database\Eloquent\Collection|Order[] $orders
 * @property-read Subscription|null $subscription
 * @property-read Affiliate|null $affiliate
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'firebase_uid',
        'google_id',
        'avatar_url',
        'auth_provider',
        'is_admin',
        'last_login_at',
        'preferences',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'firebase_uid', // Hide sensitive Firebase UID
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'last_login_at' => 'datetime',
            'preferences' => AsCollection::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get all memories created by this user.
     *
     * @return HasMany
     */
    public function memories(): HasMany
    {
        return $this->hasMany(Memory::class, 'firebase_uid', 'firebase_uid');
    }

    /**
     * Get all orders made by this user.
     *
     * @return HasMany
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'firebase_uid', 'firebase_uid');
    }

    /**
     * Get the user's subscription.
     *
     * @return HasOne
     */
    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class, 'firebase_uid', 'firebase_uid');
    }

    /**
     * Get the user's affiliate profile.
     *
     * @return HasOne
     */
    public function affiliate(): HasOne
    {
        return $this->hasOne(Affiliate::class, 'firebase_uid', 'firebase_uid');
    }

    /**
     * Scope a query to only include admin users.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAdmin($query)
    {
        return $query->where('is_admin', true);
    }

    /**
     * Scope a query to only include users with Firebase authentication.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFirebase($query)
    {
        return $query->whereNotNull('firebase_uid');
    }

    /**
     * Check if the user has an active subscription.
     *
     * @return bool
     */
    public function hasActiveSubscription(): bool
    {
        return $this->subscription && $this->subscription->status === 'active';
    }

    /**
     * Get the user's maximum audio length in seconds based on subscription.
     *
     * @return int
     */
    public function getMaxAudioLengthAttribute(): int
    {
        return $this->subscription?->max_audio_length_seconds ?? 100; // Default to basic plan
    }

    /**
     * Update the user's last login timestamp.
     *
     * @return bool
     */
    public function updateLastLogin(): bool
    {
        return $this->update(['last_login_at' => now()]);
    }

    /**
     * Find a user by their Firebase UID.
     *
     * @param string $firebaseUid
     * @return static|null
     */
    public static function findByFirebaseUid(string $firebaseUid): ?static
    {
        return static::where('firebase_uid', $firebaseUid)->first();
    }

    /**
     * Get the user's display name (fallback to email if name is not set).
     *
     * @return string
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: $this->email;
    }

    /**
     * Get the user's avatar URL or a default avatar.
     *
     * @return string
     */
    public function getAvatarAttribute(): string
    {
        return $this->avatar_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($this->display_name) . '&background=667eea&color=fff';
    }
}
