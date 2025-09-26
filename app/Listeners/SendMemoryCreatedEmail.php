<?php

namespace App\Listeners;

use App\Events\MemoryCreated;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendMemoryCreatedEmail implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(MemoryCreated $event): void
    {
        $emailService = new EmailService();
        
        $memoryData = [
            'memory_title' => $event->memory->title,
            'memory_url' => config('app.url') . '/memories/' . $event->memory->id,
            'memory_share_url' => $event->memory->play_url,
            'memory_created_at' => $event->memory->created_at->format('M j, Y \a\t g:i A'),
            'memory_duration' => $event->memory->metadata['duration'] ?? 'Unknown',
            'memory_status' => 'Ready'
        ];
        
        $emailService->sendMemoryCreatedEmail($event->user, $memoryData);
    }
}
