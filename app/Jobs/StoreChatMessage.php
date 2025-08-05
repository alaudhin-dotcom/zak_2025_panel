<?php

namespace App\Jobs;

use App\Models\ChatMessage;
use App\Models\Attachment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class StoreChatMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $sender_id;
    protected $receiver_id;
    protected $message;
    protected $attachments;

    /**
     * Create a new job instance.
     */
    public function __construct($sender_id, $receiver_id, $message, $attachments = [])
    {
        $this->sender_id = $sender_id;
        $this->receiver_id = $receiver_id;
        $this->message = $message;
        $this->attachments = $attachments;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $chatMessage = ChatMessage::create([
            'sender_id' => $this->sender_id,
            'receiver_id' => $this->receiver_id,
            'message' => $this->message,
        ]);

        foreach ($this->attachments as $attachment) {
            Attachment::create([
                'message_id' => $chatMessage->id,
                'file_name' => $attachment['file_name'],
                'file_path' => $attachment['file_path'],
                'file_type' => $attachment['file_type']
            ]);
        }
    }
}
