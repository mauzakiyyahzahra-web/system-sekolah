<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\AgendaKalender;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class KalenderController extends Controller
{
    private const CATEGORIES = [
        'academic' => 'Kegiatan Akademik',
        'exam' => 'Ujian & Penilaian',
        'holiday' => 'Hari Libur',
        'school' => 'Kegiatan Sekolah',
    ];

    private const MONTHS = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'category' => ['nullable', 'in:academic,exam,holiday,school'],
        ]);

        $year = (int) ($filters['year'] ?? now()->year);
        $category = $filters['category'] ?? '';
        $startOfYear = Carbon::createFromDate($year, 1, 1)->startOfDay();
        $endOfYear = $startOfYear->copy()->endOfYear();
        $selectedDate = isset($filters['date'])
            ? Carbon::createFromFormat('Y-m-d', $filters['date'])->startOfDay()
            : ($year === now()->year ? today() : $startOfYear->copy());

        if ($selectedDate->year !== $year) {
            $selectedDate = $startOfYear->copy();
        }

        $events = AgendaKalender::query()
            ->whereDate('starts_on', '<=', $endOfYear)
            ->where(function ($query) use ($startOfYear) {
                $query->whereDate('ends_on', '>=', $startOfYear)
                    ->orWhere(function ($query) use ($startOfYear) {
                        $query->whereNull('ends_on')->whereDate('starts_on', '>=', $startOfYear);
                    });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderBy('starts_on')
            ->get();

        $eventsByDate = [];
        foreach ($events as $event) {
            $eventStart = $event->starts_on->copy()->max($startOfYear);
            $eventEnd = ($event->ends_on ?? $event->starts_on)->copy()->min($endOfYear);

            for ($date = $eventStart->copy(); $date->lte($eventEnd); $date->addDay()) {
                $eventsByDate[$date->toDateString()][] = $event->category;
            }
        }

        $months = [];
        foreach (self::MONTHS as $monthIndex => $monthName) {
            $monthDate = Carbon::createFromDate($year, $monthIndex + 1, 1);
            $cells = array_fill(0, $monthDate->dayOfWeekIso - 1, null);

            for ($day = 1; $day <= $monthDate->daysInMonth; $day++) {
                $date = $monthDate->copy()->day($day);
                $cells[] = [
                    'day' => $day,
                    'date' => $date->toDateString(),
                    'weekend' => $date->isWeekend(),
                ];
            }

            while (count($cells) % 7 !== 0) {
                $cells[] = null;
            }

            $months[] = ['name' => $monthName, 'cells' => $cells];
        }

        $selectedEvents = $events->filter(fn (AgendaKalender $event): bool => $event->starts_on->lte($selectedDate)
            && ($event->ends_on ?? $event->starts_on)->gte($selectedDate))->values();

        $upcomingEvents = AgendaKalender::query()
            ->where(function ($query) {
                $query->whereDate('starts_on', '>=', today())
                    ->orWhereDate('ends_on', '>=', today());
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderBy('starts_on')
            ->limit(5)
            ->get();

        $schoolYear = $year.'/'.($year + 1);
        $previousYear = $year - 1;
        $nextYear = $year + 1;

        return view('guru.kalender.daftar', compact(
            'year',
            'category',
            'selectedDate',
            'eventsByDate',
            'selectedEvents',
            'upcomingEvents',
            'months',
            'schoolYear',
            'previousYear',
            'nextYear',
        ))->with(['categories' => self::CATEGORIES, 'monthNames' => self::MONTHS]);
    }
}
