<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\AgendaKalender;
use App\Models\PengajuanIzin;

class BerandaController extends Controller
{
    public function index()
    {
        $user = request()->user();

        return view('guru.beranda', [
            'attendanceThisMonth' => $user->attendanceRecords()->whereMonth('attendance_date', now()->month)->whereYear('attendance_date', now()->year)->count(),
            'upcomingEventCount' => AgendaKalender::whereDate('starts_on', '>=', today())->count(),
            'upcomingEvents' => AgendaKalender::whereDate('starts_on', '>=', today())->orderBy('starts_on')->limit(5)->get(),
            'pendingLeaveCount' => PengajuanIzin::whereBelongsTo($user)->where('status', 'pending')->count(),
        ]);
    }
}
