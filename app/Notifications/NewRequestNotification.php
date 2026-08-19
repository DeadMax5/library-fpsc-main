<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NewRequestNotification extends Notification
{
    use Queueable;

    public $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function via($notifiable)
    {
        return ['database']; // Store in DB
    }

    public function toArray($notifiable)
    {
        return [
            'request_id' => $this->request->id,
            'book_title' => $this->request->book->title,
            'user_name' => $this->request->user->full_name,
            'type' => $this->request->type,
            'message' => "New {$this->request->type} request from {$this->request->user->full_name}",
        ];
    }
}
