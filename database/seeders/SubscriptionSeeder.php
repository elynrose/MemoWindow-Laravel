<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Subscription;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Class SubscriptionSeeder
 *
 * Seeds default subscriptions for existing users who don't have one.
 * Creates basic plan subscriptions for testing purposes.
 *
 * @package Database\Seeders
 * @author Taylor Otwell <taylor@laravel.com>
 * @version 1.0.0
 */
class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Create default subscriptions for users without one
        $usersWithoutSubscription = User::whereDoesntHave('subscription')->get();

        foreach ($usersWithoutSubscription as $user) {
            // Ensure user has a firebase_uid
            if (!$user->firebase_uid) {
                $user->update(['firebase_uid' => 'user_' . $user->id]);
            }

            // Create basic subscription
            Subscription::create([
                'firebase_uid' => $user->firebase_uid,
                'plan_type' => 'basic',
                'plan_name' => 'Basic Plan',
                'max_audio_length_seconds' => 100,
                'unlimited_memories' => false,
                'status' => 'active',
                'current_period_start' => now(),
                'current_period_end' => now()->addMonth(),
            ]);
        }

        $this->command->info('Created ' . $usersWithoutSubscription->count() . ' default subscriptions.');
    }
}
