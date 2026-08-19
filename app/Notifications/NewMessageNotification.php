<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification
{
    use Queueable;

    public $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'request_id' => $this->message->book_request_id,
            'sender_name' => $this->message->sender->full_name,
            'message' => 'New message: ' . \Illuminate\Support\Str::limit($this->message->message, 50),
            'type' => 'CHAT',
        ];
    }
}
