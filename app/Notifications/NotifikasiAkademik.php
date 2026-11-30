<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NotifikasiAkademik extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public string $route,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array{title: string, message: string, route: string} */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'route' => $this->route,
        ];
    }
}
