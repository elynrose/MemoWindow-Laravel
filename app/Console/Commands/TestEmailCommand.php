<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\EmailService;
use Illuminate\Console\Command;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {user_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email functionality by sending a welcome email to a user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->argument('user_id');
        
        $user = User::find($userId);
        
        if (!$user) {
            $this->error("User with ID {$userId} not found.");
            return 1;
        }
        
        $this->info("Testing email for user: {$user->name} ({$user->email})");
        
        $emailService = new EmailService();
        $result = $emailService->testEmail($user);
        
        if ($result) {
            $this->info("✅ Email sent successfully! Check the logs for details.");
            $this->info("📧 Email sent to: {$user->email}");
        } else {
            $this->error("❌ Failed to send email. Check the logs for errors.");
        }
        
        return 0;
    }
}
