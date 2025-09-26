<?php

namespace App\Events;

use App\Models\Memory;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MemoryCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Memory $memory;
    public User $user;

    /**
     * Create a new event instance.
     */
    public function __construct(Memory $memory, User $user)
    {
        $this->memory = $memory;
        $this->user = $user;
    }
}
