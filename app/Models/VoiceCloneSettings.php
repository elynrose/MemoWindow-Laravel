<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoiceCloneSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'voice_clone_enabled',
        'voice_clone_monthly_limit',
        'voice_clone_requires_subscription',
        'voice_clone_price',
        'voice_clone_description',
    ];

    protected $casts = [
        'voice_clone_enabled' => 'boolean',
        'voice_clone_requires_subscription' => 'boolean',
        'voice_clone_price' => 'decimal:2',
    ];

    /**
     * Get the current voice clone settings (singleton pattern).
     */
    public static function getCurrent(): self
    {
        $settings = self::first();
        
        if (!$settings) {
            $settings = self::create([
                'voice_clone_enabled' => false,
                'voice_clone_monthly_limit' => 5,
                'voice_clone_requires_subscription' => true,
                'voice_clone_price' => null,
                'voice_clone_description' => 'Create AI voice clones from your audio recordings',
            ]);
        }
        
        return $settings;
    }

    /**
     * Update voice clone settings.
     */
    public static function updateSettings(array $data): self
    {
        $settings = self::getCurrent();
        $settings->update($data);
        return $settings;
    }
}