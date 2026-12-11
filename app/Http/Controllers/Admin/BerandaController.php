<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgendaKalender;
use App\Models\CatatanAbsensi;
use App\Models\JadwalPelajaran;
use App\Models\PengajuanIzin;
use App\Models\User;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $today = today();
        $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $todayName = $dayNames[$today->dayOfWeekIso];
        $todayLabel = $today->format('d').' '.$monthNames[$today->month].' '.$today->year;
        $now = now();

        $guruCount = User::query()->where('role', 'guru')->where('is_active', true)->count();
        $todayAttendance = CatatanAbsensi::query()->whereHas('user', fn ($query) => $query->where('role', 'guru')->where('is_active', true))
            ->whereDate('attendance_date', today())->count();
        $attendanceRate = $guruCount > 0 ? round($todayAttendance / $guruCount * 100, 1) : 0;
        $weekStart = $today->copy()->subDays(6);
        $weekEnd = $today->copy();
        $dailyAttendance = CatatanAbsensi::query()->whereHas('user', fn ($query) => $query->where('role', 'guru')->where('is_active', true))
            ->whereBetween('attendance_date', [$weekStart, $weekEnd])->get()->groupBy(fn ($record) => $record->attendance_date->toDateString());
        $weekDays = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];
        $weeklyChart = collect(range(0, 6))->map(function (int $day) use ($weekStart, $dailyAttendance, $guruCount, $weekDays): array {
            $date = $weekStart->copy()->addDays($day);
            $count = $dailyAttendance->get($date->toDateString(), collect())->count();

            return ['label' => $weekDays[$date->dayOfWeekIso], 'count' => $count, 'height' => $guruCount > 0 ? max(4, (int) round($count / $guruCount * 100)) : 4];
        });
        $todaySchedules = JadwalPelajaran::query()
            ->with(['kelas:id,tingkat,rombel', 'guru:id,name'])
            ->where('hari', $todayName)
            ->where(function ($query) use ($today): void {
                $query->whereNull('tanggal')->orWhereDate('tanggal', $today);
            })
            ->orderBy('jam_mulai')
            ->get()
            ->map(function (JadwalPelajaran $schedule) use ($today, $now): array {
                $startsAt = $today->copy()->setTimeFromTimeString($schedule->jam_mulai);
                $endsAt = $today->copy()->setTimeFromTimeString($schedule->jam_selesai);
                $status = $now->lt($startsAt) ? 'Berikutnya' : ($now->lt($endsAt) ? 'Berlangsung' : 'Selesai');

                return ['schedule' => $schedule, 'status' => $status];
            });
        $greeting = match ($now->hour) {
            4, 5, 6, 7, 8, 9, 10 => 'Selamat pagi',
            11, 12, 13, 14 => 'Selamat siang',
            15, 16, 17, 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        return view('admin.beranda', [
            'guruCount' => $guruCount,
            'todayAttendance' => $todayAttendance,
            'attendanceRate' => $attendanceRate,
            'pendingLeaveCount' => PengajuanIzin::where('status', 'pending')->count(),
            'upcomingEventCount' => AgendaKalender::query()->where(function ($query) use ($today): void {
                $query->whereDate('starts_on', '>=', $today)
                    ->orWhereDate('ends_on', '>=', $today);
            })->count(),
            'weeklyChart' => $weeklyChart,
            'today' => $today,
            'todayName' => $todayName,
            'todayLabel' => $todayLabel,
            'todaySchedules' => $todaySchedules,
            'greeting' => $greeting,
        ]);
    }
}
