<?php

namespace App\Notifications;

use App\Models\PengajuanIzin;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NotifikasiPengajuanIzin extends Notification
{
    use Queueable;

    public function __construct(public PengajuanIzin $pengajuanIzin, public string $title, public string $message) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array{title: string, message: string, leave_request_id: int, route: string} */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'leave_request_id' => $this->pengajuanIzin->id,
            'route' => $notifiable->isAdmin() ? 'admin.izin.daftar' : 'guru.izin.daftar',
        ];
    }
}
