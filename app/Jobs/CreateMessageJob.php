<?php

namespace App\Jobs;

use App\Events\ChatMessageSent;
use App\Models\Message;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateMessageJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 10;

    public function __construct(
        public array $attributes,
        public string $requestId,
    )
    {
        $this->onQueue('chat');
    }

    public function handle(): void
    {
        $message = Message::create($this->attributes);

        ChatMessageSent::dispatch($message, $this->requestId);
    }
}
