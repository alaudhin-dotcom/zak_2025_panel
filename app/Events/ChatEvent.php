<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $message;
    public $from;
    public $to;
    public $attachments;


    /**
     * Create a new event instance.
     */
    public function __construct($message, $from, $to, $attachments = [])
    {
        $this->message = $message;
        $this->from = $from;
        $this->to = $to;
        $this->attachments = $attachments;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(){
        return new PrivateChannel('chat.' . $this->to);
    }
    public function broadcastAs()
    {
        return 'message.sent';
    }

}
