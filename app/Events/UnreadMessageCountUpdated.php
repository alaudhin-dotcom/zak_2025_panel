<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Models\UserUnreadCount;

class UnreadMessageCountUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public $userId;
    public $senderId;
    public $unreadCount;

    public function __construct($senderId, $userId)
    {
        $this->userId = (int)$userId;
        $this->senderId = (int)$senderId; // Sender
        $this->unreadCount = UserUnreadCount::where('receiver_id', $userId)
        ->where('sender_id', $senderId)
        ->value('unread_count') ?? 0;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return new PrivateChannel('unread-messages.' . $this->userId);
    }

    public function broadcastAs()
    {
        return "UnreadMessageCountUpdated";
    }

}