<?php

namespace App\Events;

use App\Http\Resources\MessageResource;
use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * Dibroadcast lewat Reverb ke channel privat `chat.{customerId}` setiap ada
 * pesan baru — didengarkan oleh aplikasi mobile pelanggan itu sendiri dan
 * oleh dashboard admin yang sedang membuka thread pelanggan tersebut.
 * `ShouldBroadcastNow` (bukan `ShouldBroadcast`) supaya terkirim langsung
 * tanpa bergantung pada queue worker yang menyala.
 */
class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public Message $message) {}

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('chat.'.$this->message->customer_id);
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return (new MessageResource($this->message->loadMissing('sender')))->resolve();
    }
}
