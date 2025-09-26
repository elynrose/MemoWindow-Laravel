<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            // Welcome Template
            [
                'name' => 'welcome_new_user',
                'subject' => 'Welcome to {{site_name}}! 🎉',
                'body_html' => '<h1>Welcome {{user_name}}!</h1><p>Thank you for joining {{site_name}}.</p>',
                'body_text' => 'Welcome {{user_name}}! Thank you for joining {{site_name}}.',
                'variables' => ['user_name', 'site_name', 'site_url'],
                'category' => 'welcome',
                'is_active' => true,
            ],
            
            // Memory Template
            [
                'name' => 'memory_created',
                'subject' => 'Your memory "{{memory_title}}" has been created! 🎵',
                'body_html' => '<h1>Memory Created!</h1><p>Your memory "{{memory_title}}" is ready.</p>',
                'body_text' => 'Memory Created! Your memory "{{memory_title}}" is ready.',
                'variables' => ['user_name', 'memory_title', 'memory_url'],
                'category' => 'memory',
                'is_active' => true,
            ],
            
            // Subscription Template
            [
                'name' => 'subscription_activated',
                'subject' => 'Your {{site_name}} subscription is now active! 🎉',
                'body_html' => '<h1>Subscription Activated!</h1><p>Your {{plan_name}} subscription is now active.</p>',
                'body_text' => 'Subscription Activated! Your {{plan_name}} subscription is now active.',
                'variables' => ['user_name', 'plan_name', 'site_name'],
                'category' => 'subscription',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::updateOrCreate(
                ['name' => $template['name']],
                $template
            );
        }

        $this->command->info('Email templates seeded successfully!');
    }
}