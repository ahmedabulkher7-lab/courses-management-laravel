<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CreateStudent extends Notification
{
    use Queueable;
        private $userName;
        private $content;
    /**
     * Create a new notification instance.
     */
    public function __construct($userName,$content)
    {
      
        $this->userName=$userName;
        $this->content=$content;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
   
            'userName'=>$this->userName,
            'content'=>$this->content,
        ];
    }
}
