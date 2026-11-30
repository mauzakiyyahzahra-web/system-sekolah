<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgendaKalender;
use App\Models\CatatanAbsensi;
use App\Models\PengajuanIzin;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanAbsensiController extends Controller
{
    private function records(Request $request): Builder
    {
        return CatatanAbsensi::query()
            ->with('user')
            ->when($request->filled('from'), fn ($query) => $query->whereDate('attendance_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('attendance_date', '<=', $request->date('to')))
            ->orderByDesc('attendance_date');
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m', 'before_or_equal:'.now()->format('Y-m')],
            'months' => ['nullable', 'integer', 'in:3,6,12'],
        ]);

        $selectedMonth = isset($filters['month'])
            ? Carbon::createFromFormat('Y-m', $filters['month'])->startOfMonth()
            : now()->startOfMonth();
        $monthCount = (int) ($filters['months'] ?? 6);
        $rangeStart = $selectedMonth->copy()->subMonths($monthCount - 1)->startOfMonth();
        $rangeEnd = $selectedMonth->copy()->endOfMonth();
        $holidayRanges = AgendaKalender::query()
            ->where('category', 'holiday')
            ->whereDate('starts_on', '<=', $rangeEnd)
            ->get(['starts_on', 'ends_on'])
            ->filter(fn (AgendaKalender $event): bool => ($event->ends_on ?? $event->starts_on)->gte($rangeStart));
        $effectiveDaysByMonth = [];

        for ($month = $rangeStart->copy(); $month->lte($rangeEnd); $month->addMonth()) {
            $effectiveDaysByMonth[$month->format('Y-m')] = $this->effectiveDays($month, $holidayRanges);
        }

        $attendanceByMonth = CatatanAbsensi::query()
            ->whereBetween('attendance_date', [$rangeStart->toDateString(), $rangeEnd->toDateString()])
            ->get(['attendance_date', 'status'])
            ->groupBy(fn (CatatanAbsensi $record): string => $record->attendance_date->format('Y-m'));
        $approvedLeavesByMonth = PengajuanIzin::query()
            ->where('status', 'approved')
            ->whereBetween('starts_on', [$rangeStart->toDateString(), $rangeEnd->toDateString()])
            ->get(['starts_on'])
            ->groupBy(fn (PengajuanIzin $leave): string => $leave->starts_on->format('Y-m'));
        $activeTeacherCount = User::query()->where('role', 'guru')->where('is_active', true)->count();
        $chartMonths = [];

        foreach ($effectiveDaysByMonth as $monthKey => $effectiveDays) {
            $monthRecords = $attendanceByMonth->get($monthKey, collect());
            $presentCount = $monthRecords->whereIn('status', ['hadir', 'terlambat'])->count();
            $lateCount = $monthRecords->where('status', 'terlambat')->count();
            $leaveCount = $approvedLeavesByMonth->get($monthKey, collect())->count();
            $possibleAttendance = max(1, $activeTeacherCount * $effectiveDays);
            $monthDate = Carbon::createFromFormat('Y-m', $monthKey);

            $chartMonths[] = [
                'label' => $monthDate->locale('id')->translatedFormat('M'),
                'full_label' => $monthDate->locale('id')->translatedFormat('F Y'),
                'hadir' => $presentCount,
                'izin' => $leaveCount,
                'hadir_percent' => round(($presentCount / $possibleAttendance) * 100),
                'izin_percent' => round(($leaveCount / $possibleAttendance) * 100),
                'late' => $lateCount,
            ];
        }

        $monthKey = $selectedMonth->format('Y-m');
        $effectiveDays = $effectiveDaysByMonth[$monthKey] ?? 0;
        $teachers = User::query()
            ->where('role', 'guru')
            ->where('is_active', true)
            ->withCount([
                'attendanceRecords as present_count' => fn ($query) => $query
                    ->whereBetween('attendance_date', [$selectedMonth->toDateString(), $selectedMonth->copy()->endOfMonth()->toDateString()])
                    ->whereIn('status', ['hadir', 'terlambat']),
                'attendanceRecords as late_count' => fn ($query) => $query
                    ->whereBetween('attendance_date', [$selectedMonth->toDateString(), $selectedMonth->copy()->endOfMonth()->toDateString()])
                    ->where('status', 'terlambat'),
                'leaveRequests as leave_count' => fn ($query) => $query
                    ->whereBetween('starts_on', [$selectedMonth->toDateString(), $selectedMonth->copy()->endOfMonth()->toDateString()])
                    ->where('status', 'approved'),
            ])
            ->orderBy('name')
            ->get();
        $totalTeachers = $teachers->count();
        $presentTotal = $teachers->sum('present_count');
        $lateTotal = $teachers->sum('late_count');
        $totalLeaveRequests = PengajuanIzin::query()
            ->whereBetween('starts_on', [$selectedMonth->toDateString(), $selectedMonth->copy()->endOfMonth()->toDateString()])
            ->count();
        $averageAttendance = $totalTeachers > 0 && $effectiveDays > 0
            ? round(($presentTotal / ($totalTeachers * $effectiveDays)) * 100, 1)
            : 0;
        $previousMonth = $selectedMonth->copy()->subMonth();
        $previousEffectiveDays = $this->effectiveDays($previousMonth, $holidayRanges);
        $previousPresentTotal = CatatanAbsensi::query()
            ->whereBetween('attendance_date', [$previousMonth->toDateString(), $previousMonth->copy()->endOfMonth()->toDateString()])
            ->whereIn('status', ['hadir', 'terlambat'])
            ->count();
        $previousPossibleAttendance = $totalTeachers * $previousEffectiveDays;
        $previousAverage = $previousPossibleAttendance > 0
            ? round(($previousPresentTotal / $previousPossibleAttendance) * 100, 1)
            : 0;
        $attendanceChange = round($averageAttendance - $previousAverage, 1);
        $selectedMonthLabel = $selectedMonth->locale('id')->translatedFormat('F Y');
        $records = $this->records($request)->paginate(25)->withQueryString();

        return view('admin.laporan.absensi.daftar', compact(
            'records',
            'teachers',
            'chartMonths',
            'monthCount',
            'selectedMonth',
            'selectedMonthLabel',
            'effectiveDays',
            'averageAttendance',
            'lateTotal',
            'totalLeaveRequests',
            'attendanceChange',
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);

        return response()->streamDownload(function () use ($request): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Nama Guru', 'Email', 'Tanggal', 'Waktu Masuk', 'Status']);
            $this->records($request)->chunk(500, function ($records) use ($output): void {
                foreach ($records as $record) {
                    fputcsv($output, [$record->user?->name, $record->user?->email, $record->attendance_date->format('Y-m-d'), $record->checked_in_at->format('H:i:s'), $record->status]);
                }
            });
            fclose($output);
        }, 'laporan-absensi.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @param Collection<int, AgendaKalender> $holidayRanges */
    private function effectiveDays(Carbon $month, Collection $holidayRanges): int
    {
        $effectiveDays = 0;
        $date = $month->copy()->startOfMonth();
        $monthEnd = $month->copy()->endOfMonth();

        while ($date->lte($monthEnd)) {
            if ($date->isWeekday() && ! $holidayRanges->contains(fn (AgendaKalender $event): bool => $event->starts_on->lte($date)
                && ($event->ends_on ?? $event->starts_on)->gte($date))) {
                $effectiveDays++;
            }

            $date->addDay();
        }

        return $effectiveDays;
    }
}
