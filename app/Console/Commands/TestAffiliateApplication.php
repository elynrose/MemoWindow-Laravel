<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\AffiliateApplication;
use Illuminate\Console\Command;

class TestAffiliateApplication extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'affiliate:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test affiliate application system by creating a sample application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::first();
        
        if (!$user) {
            $this->error('No users found. Please create a user first.');
            return 1;
        }
        
        $this->info("Testing affiliate application for user: {$user->name} ({$user->email})");
        
        // Check if user already has an application
        $existingApplication = AffiliateApplication::where('user_id', $user->id)->first();
        if ($existingApplication) {
            $this->info("User already has an application with status: {$existingApplication->status}");
            return 0;
        }
        
        // Create a test affiliate application
        $application = AffiliateApplication::create([
            'user_id' => $user->id,
            'business_name' => 'Test Business',
            'website_url' => 'https://example.com',
            'social_media_handle' => '@testbusiness',
            'marketing_plan' => 'I plan to promote through social media and email campaigns',
            'target_audience' => 'Tech-savvy individuals interested in audio memories',
            'previous_experience' => 'I have experience with affiliate marketing',
            'expected_monthly_referrals' => 50,
            'status' => 'pending',
            'admin_notes' => 'Test application created via command'
        ]);
        
        $this->info("✅ Affiliate application created successfully!");
        $this->info("Application ID: {$application->id}");
        $this->info("Status: {$application->status}");
        
        return 0;
    }
}
