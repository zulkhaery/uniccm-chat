<?php

namespace App\Jobs;

use App\Models\Room;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateRoomJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 10;

    public function __construct(public array $attributes)
    {
        $this->onQueue('chat');
    }

    public function handle(): void
    {
        Room::create($this->attributes);
    }
}
