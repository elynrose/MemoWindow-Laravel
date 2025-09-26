<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'subject',
        'body_html',
        'body_text',
        'variables',
        'category',
        'is_active',
    ];

    protected $casts = [
        'variables' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get template by name.
     */
    public static function getByName(string $name): ?self
    {
        return self::where('name', $name)->where('is_active', true)->first();
    }

    /**
     * Render template with variables.
     */
    public function render(array $variables = []): array
    {
        $subject = $this->subject;
        $bodyHtml = $this->body_html;
        $bodyText = $this->body_text;

        // Replace variables in subject and body
        foreach ($variables as $key => $value) {
            $placeholder = "{{$key}}";
            $subject = str_replace($placeholder, $value, $subject);
            $bodyHtml = str_replace($placeholder, $value, $bodyHtml);
            if ($bodyText) {
                $bodyText = str_replace($placeholder, $value, $bodyText);
            }
        }

        return [
            'subject' => $subject,
            'body_html' => $bodyHtml,
            'body_text' => $bodyText,
        ];
    }

    /**
     * Get available template categories.
     */
    public static function getCategories(): array
    {
        return [
            'general' => 'General',
            'welcome' => 'Welcome',
            'order' => 'Order',
            'subscription' => 'Subscription',
            'memory' => 'Memory',
            'affiliate' => 'Affiliate',
            'admin' => 'Admin',
        ];
    }

    /**
     * Get default variables for template.
     */
    public function getDefaultVariables(): array
    {
        return [
            'user_name' => 'User Name',
            'user_email' => 'User Email',
            'site_name' => 'Site Name',
            'site_url' => 'Site URL',
            'current_year' => 'Current Year',
        ];
    }
}