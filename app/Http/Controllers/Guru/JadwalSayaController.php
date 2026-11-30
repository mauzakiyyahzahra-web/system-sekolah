<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class JadwalSayaController extends Controller
{
    private const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function index(Request $request): View
    {
        $schedules = JadwalPelajaran::query()
            ->where('guru_id', $request->user()->id)
            ->with('kelas:id,tingkat,rombel,ruang')
            ->get()
            ->sortBy(fn (JadwalPelajaran $schedule): string => sprintf(
                '%02d-%s',
                array_search($schedule->hari, self::DAYS, true),
                $schedule->jam_mulai,
            ));

        $weekStart = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(4);
        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $weekLabel = $weekStart->format('j').'–'.$weekEnd->format('j').' '.$monthNames[$weekEnd->month - 1].' '.$weekEnd->year;
        $todayName = self::DAYS[Carbon::now()->dayOfWeekIso - 1];

        return view('guru.jadwal-saya.daftar', compact('schedules', 'weekLabel', 'todayName'));
    }
}
