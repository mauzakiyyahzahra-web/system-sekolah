<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class JadwalPerkelasController extends Controller
{
    private const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'kelas' => ['nullable', 'integer', 'exists:kelas,id'],
        ]);

        $classes = Kelas::query()
            ->orderBy('tingkat')
            ->orderBy('rombel')
            ->get();
        $selectedClass = $classes->firstWhere('id', (int) ($filters['kelas'] ?? $classes->first()?->id));
        $schedules = $selectedClass
            ? JadwalPelajaran::query()
                ->where('kelas_id', $selectedClass->id)
                ->with('kelas:id,tingkat,rombel,ruang')
                ->get()
                ->sortBy(fn (JadwalPelajaran $schedule): string => sprintf('%02d-%s', array_search($schedule->hari, self::DAYS, true), $schedule->jam_mulai))
            : collect();

        $weekStart = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(4);
        $weekLabel = $weekStart->format('j').'–'.$weekEnd->format('j').' '.$this->indonesianMonth($weekEnd->month).' '.$weekEnd->year;

        return view('guru.jadwal-perkelas.daftar', compact('classes', 'selectedClass', 'schedules', 'weekLabel'));
    }

    private function indonesianMonth(int $month): string
    {
        return ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][$month - 1];
    }
}
