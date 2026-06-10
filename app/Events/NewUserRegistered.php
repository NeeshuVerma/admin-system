<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewUserRegistered implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public string $name
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('users'),
        ];
    }
}
