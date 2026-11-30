<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    private const DESTINATIONS = [
        'admin.izin.daftar' => '/admin/izin',
        'admin.jadwal.daftar' => '/admin/jadwal-pelajaran',
        'guru.izin.daftar' => '/guru/izin',
        'guru.jadwal-saya.daftar' => '/guru/jadwal-saya',
        'guru.kalender.daftar' => '/guru/kalender',
    ];

    public function open(Request $request, string $notification): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($notification);
        $notification->markAsRead();
        $destination = self::DESTINATIONS[$notification->data['route'] ?? ''] ?? '/beranda';

        return redirect($destination);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    }
}
