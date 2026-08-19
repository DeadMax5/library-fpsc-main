<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RequestStatusNotification extends Notification
{
    use Queueable;

    public $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $status = ucfirst(strtolower($this->request->status));
        return [
            'request_id' => $this->request->id,
            'book_title' => $this->request->book->title,
            'status' => $this->request->status,
            'message' => "Your request for '{$this->request->book->title}' has been {$status}.",
            'admin_note' => $this->request->admin_note,
        ];
    }
}
