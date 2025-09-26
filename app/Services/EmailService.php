<?php

namespace App\Services;

use App\Models\EmailTemplate;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailService
{
    /**
     * Send email using template.
     */
    public function sendTemplateEmail(string $templateName, User $user, array $variables = []): bool
    {
        try {
            $template = EmailTemplate::getByName($templateName);
            
            if (!$template) {
                Log::error("Email template not found: {$templateName}");
                return false;
            }

            // Merge default variables with provided variables
            $defaultVariables = $this->getDefaultVariables($user);
            $allVariables = array_merge($defaultVariables, $variables);

            // Render template
            $rendered = $template->render($allVariables);

            // Send email
            Mail::html($rendered['body_html'], function ($message) use ($user, $rendered) {
                $message->to($user->email, $user->name)
                        ->subject($rendered['subject']);
            });

            Log::info("Email sent successfully", [
                'template' => $templateName,
                'user_id' => $user->id,
                'user_email' => $user->email
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Failed to send email", [
                'template' => $templateName,
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            
            return false;
        }
    }

    /**
     * Send welcome email to new user.
     */
    public function sendWelcomeEmail(User $user): bool
    {
        return $this->sendTemplateEmail('welcome_new_user', $user);
    }

    /**
     * Send memory created email.
     */
    public function sendMemoryCreatedEmail(User $user, array $memoryData): bool
    {
        return $this->sendTemplateEmail('memory_created', $user, $memoryData);
    }

    /**
     * Send subscription activated email.
     */
    public function sendSubscriptionActivatedEmail(User $user, array $subscriptionData): bool
    {
        return $this->sendTemplateEmail('subscription_activated', $user, $subscriptionData);
    }

    /**
     * Send order confirmation email.
     */
    public function sendOrderConfirmationEmail(User $user, array $orderData): bool
    {
        return $this->sendTemplateEmail('order_confirmation', $user, $orderData);
    }

    /**
     * Send admin notification email.
     */
    public function sendAdminNotificationEmail(string $adminEmail, array $notificationData): bool
    {
        try {
            $template = EmailTemplate::getByName('admin_notification');
            
            if (!$template) {
                Log::error("Admin notification template not found");
                return false;
            }

            // Add default variables
            $defaultVariables = [
                'site_name' => config('app.name'),
                'site_url' => config('app.url'),
                'current_year' => date('Y'),
            ];
            
            $allVariables = array_merge($defaultVariables, $notificationData);

            // Render template
            $rendered = $template->render($allVariables);

            // Send email
            Mail::html($rendered['body_html'], function ($message) use ($adminEmail, $rendered) {
                $message->to($adminEmail)
                        ->subject($rendered['subject']);
            });

            Log::info("Admin notification email sent successfully", [
                'admin_email' => $adminEmail,
                'notification_type' => $notificationData['notification_type'] ?? 'unknown'
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Failed to send admin notification email", [
                'admin_email' => $adminEmail,
                'error' => $e->getMessage()
            ]);
            
            return false;
        }
    }

    /**
     * Get default variables for email templates.
     */
    private function getDefaultVariables(User $user): array
    {
        return [
            'user_name' => $user->name,
            'user_email' => $user->email,
            'site_name' => config('app.name'),
            'site_url' => config('app.url'),
            'current_year' => date('Y'),
        ];
    }

    /**
     * Test email functionality.
     */
    public function testEmail(User $user): bool
    {
        return $this->sendTemplateEmail('welcome_new_user', $user, [
            'test_mode' => true
        ]);
    }
}
