@extends('layout.aplikasi')

@section('content')
<section id="attendanceReport" class="flex-1 overflow-y-auto bg-[#f3f7f5] p-4 text-sm sm:p-6 lg:p-7">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-4">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#304538]">Grafik &amp; Laporan Kehadiran</h1>
                <p class="mt-1 text-xs text-[#829187]">Tinjau tren absensi guru dan ekspor laporan siap cetak.</p>
            </div>
            <div class="report-actions flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.laporan.absensi.ekspor', ['from' => $selectedMonth->toDateString(), 'to' => $selectedMonth->copy()->endOfMonth()->toDateString()]) }}" class="inline-flex h-10 items-center gap-2 rounded-xl border border-[#dfe8e2] bg-white px-4 text-xs font-semibold text-[#526258] hover:bg-[#f9fbfa]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3"/></svg>Export CSV</a>
                <button type="button" onclick="window.print()" class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#4B7D5C] px-4 text-xs font-semibold text-white shadow-[0_5px_12px_rgba(75,125,92,0.18)] hover:bg-[#3f6d4f]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M7 14h10v7H7z"/></svg>Export PDF</button>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-[minmax(0,1.7fr)_minmax(250px,0.8fr)]">
            <section class="overflow-hidden rounded-2xl border border-[#e5ece7] bg-white shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
                <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-5">
                    <div><h2 class="text-xs font-bold text-[#304538]">Kehadiran Bulanan</h2><p class="mt-1 text-[9px] text-[#91a097]">{{ $chartMonths[0]['full_label'] ?? $selectedMonthLabel }} – {{ $selectedMonthLabel }}</p></div>
                    <form method="GET" action="{{ route('admin.laporan.absensi.daftar') }}" class="flex items-center gap-2">
                        <label class="sr-only" for="reportMonth">Bulan rekap</label>
                        <input id="reportMonth" type="month" name="month" value="{{ $selectedMonth->format('Y-m') }}" max="{{ now()->format('Y-m') }}" onchange="this.form.submit()" class="h-9 rounded-lg border border-[#e5ece7] bg-white px-2 text-[10px] text-[#526258]">
                        <label class="sr-only" for="reportMonths">Rentang grafik</label>
                        <select id="reportMonths" name="months" onchange="this.form.submit()" class="h-9 rounded-lg border border-[#e5ece7] bg-white px-2 text-[10px] text-[#526258]">
                            @foreach ([3, 6, 12] as $option)
                                <option value="{{ $option }}" @selected($monthCount === $option)>{{ $option }} bulan</option>
                            @endforeach
                        </select>
                        <button type="submit" class="sr-only">Terapkan periode</button>
                    </form>
                </div>
                <div class="px-4 pb-3 sm:px-5">
                    <div class="grid h-48 items-end gap-2 border-b border-[#edf1ee] px-1 sm:gap-4" style="grid-template-columns: repeat({{ max(1, count($chartMonths)) }}, minmax(0, 1fr))">
                        @foreach ($chartMonths as $month)
                            <div class="flex h-full min-w-0 flex-col items-center justify-end">
                                <div class="flex h-[88%] w-full max-w-12 items-end justify-center gap-1">
                                    <div class="relative flex h-full w-1/2 items-end justify-center rounded-t-md bg-[#f1f5f2]" title="Hadir {{ $month['hadir_percent'] }}%">
                                        <div class="flex w-full items-start justify-center rounded-t-md bg-[#5d8d6c] pt-1 text-[7px] font-semibold text-white" style="height: {{ max(5, min(100, $month['hadir_percent'])) }}%">{{ $month['hadir_percent'] }}%</div>
                                    </div>
                                    <div class="relative flex h-full w-1/2 items-end justify-center rounded-t-md bg-[#f8f4eb]" title="Izin {{ $month['izin_percent'] }}%">
                                        <div class="flex w-full items-start justify-center rounded-t-md bg-[#e7a638] pt-1 text-[7px] font-semibold text-white" style="height: {{ max(5, min(100, $month['izin_percent'])) }}%">{{ $month['izin_percent'] }}%</div>
                                    </div>
                                </div>
                                <span class="mt-2 pb-2 text-[8px] text-[#718077]">{{ $month['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-center gap-4 py-3 text-[8px] text-[#718077]"><span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-[#5d8d6c]"></span>Hadir</span><span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-[#e7a638]"></span>Izin / Tidak Hadir</span></div>
                </div>
            </section>

            <aside class="rounded-2xl border border-[#e5ece7] bg-white p-4 shadow-[0_8px_28px_rgba(36,59,47,0.04)] sm:p-5">
                <div><h2 class="text-xs font-bold text-[#304538]">Ringkasan {{ $selectedMonth->locale('id')->translatedFormat('F') }}</h2><p class="mt-1 text-[9px] text-[#91a097]">Rekap hingga {{ now()->locale('id')->translatedFormat('d F Y') }}</p></div>
                <dl class="mt-4 grid gap-2">
                    <div class="flex items-center justify-between rounded-xl bg-[#f3f7f5] px-3 py-3"><dt class="text-[9px] text-[#829187]">Total Hari Efektif</dt><dd class="text-[10px] font-bold text-[#304538]">{{ $effectiveDays }} hari</dd></div>
                    <div class="flex items-center justify-between rounded-xl bg-[#f3f7f5] px-3 py-3"><dt class="text-[9px] text-[#829187]">Rata-rata Kehadiran</dt><dd class="text-[10px] font-bold text-[#4B7D5C]">{{ number_format($averageAttendance, 1, ',', '.') }}%</dd></div>
                    <div class="flex items-center justify-between rounded-xl bg-[#f3f7f5] px-3 py-3"><dt class="text-[9px] text-[#829187]">Terlambat</dt><dd class="text-[10px] font-bold text-[#304538]">{{ $lateTotal }} kali</dd></div>
                    <div class="flex items-center justify-between rounded-xl bg-[#f3f7f5] px-3 py-3"><dt class="text-[9px] text-[#829187]">Izin Mengajar</dt><dd class="text-[10px] font-bold text-[#304538]">{{ $totalLeaveRequests }} pengajuan</dd></div>
                </dl>
                <div @class(['mt-3 rounded-xl border px-3 py-3 text-[9px] leading-relaxed', 'border-[#dcebe0] bg-[#f6faf7] text-[#52715e]' => $attendanceChange >= 0, 'border-[#f1dfbd] bg-[#fffaf1] text-[#8f6c32]' => $attendanceChange < 0])>
                    Kehadiran {{ $attendanceChange >= 0 ? 'meningkat' : 'menurun' }} {{ number_format(abs($attendanceChange), 1, ',', '.') }}% dibandingkan periode bulan lalu.
                </div>
            </aside>
        </div>

        <section class="overflow-hidden rounded-2xl border border-[#e5ece7] bg-white shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
            <div class="flex items-center justify-between border-b border-[#edf1ee] px-4 py-4 sm:px-5">
                <div><h2 class="text-xs font-bold text-[#304538]">Rekap Kehadiran Guru</h2><p class="mt-1 text-[9px] text-[#91a097]">Periode {{ $selectedMonthLabel }}</p></div>
                <button type="button" onclick="window.print()" aria-label="Cetak rekap" class="report-actions flex h-9 w-9 items-center justify-center rounded-lg border border-[#e5ece7] text-[#718077] hover:bg-[#f8faf9]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M7 14h10v7H7z"/></svg></button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <thead class="bg-[#f8faf9] text-[8px] uppercase tracking-wider text-[#849188]"><tr><th class="px-4 py-3 font-semibold">Nama Guru</th><th class="px-3 py-3 font-semibold">Hari Efektif</th><th class="px-3 py-3 font-semibold">Hadir</th><th class="px-3 py-3 font-semibold">Izin</th><th class="px-3 py-3 font-semibold">Terlambat</th><th class="px-3 py-3 font-semibold">Persentase</th><th class="px-4 py-3 font-semibold">Keterangan</th></tr></thead>
                    <tbody class="divide-y divide-[#edf1ee]">
                        @forelse ($teachers as $teacher)
                            @php($attendancePercent = $effectiveDays > 0 ? min(100, round(($teacher->present_count / $effectiveDays) * 100)) : 0)
                            <tr class="text-[9px] text-[#526258]">
                                <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-[#304538]">{{ $teacher->name }}</td>
                                <td class="px-3 py-3.5">{{ $effectiveDays }}</td>
                                <td class="px-3 py-3.5">{{ $teacher->present_count }}</td>
                                <td class="px-3 py-3.5">{{ $teacher->leave_count }}</td>
                                <td class="px-3 py-3.5">{{ $teacher->late_count }}</td>
                                <td class="px-3 py-3.5"><div class="flex min-w-24 items-center gap-2"><span class="h-1.5 flex-1 overflow-hidden rounded-full bg-[#e8eeea]"><span class="block h-full rounded-full bg-[#5d8d6c]" style="width: {{ $attendancePercent }}%"></span></span><span class="text-[8px] font-semibold">{{ $attendancePercent }}%</span></div></td>
                                <td class="px-4 py-3.5"><span @class(['inline-flex rounded-full px-2 py-1 text-[8px] font-semibold', 'bg-[#e8f2eb] text-[#39764d]' => $attendancePercent >= 90, 'bg-[#fff2d9] text-[#a96e18]' => $attendancePercent >= 80 && $attendancePercent < 90, 'bg-[#fcebea] text-[#a84e47]' => $attendancePercent < 80])><span class="mr-1">?</span>{{ $attendancePercent >= 90 ? 'Sangat Baik' : ($attendancePercent >= 80 ? 'Baik' : 'Perlu Perhatian') }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-10 text-center text-xs text-[#829187]">Belum ada data guru aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <details class="report-details rounded-xl border border-[#e5ece7] bg-white">
            <summary class="cursor-pointer px-4 py-3 text-xs font-semibold text-[#526258]">Detail catatan absensi</summary>
            <form method="GET" action="{{ route('admin.laporan.absensi.daftar') }}" class="flex flex-wrap items-end gap-3 border-y border-[#edf1ee] p-4">
                <input type="hidden" name="month" value="{{ $selectedMonth->format('Y-m') }}"><input type="hidden" name="months" value="{{ $monthCount }}">
                <label class="text-[10px] text-[#526258]">Dari<input type="date" name="from" value="{{ request('from') }}" class="mt-1 block h-9 rounded-lg border border-[#dfe8e2] px-2"></label>
                <label class="text-[10px] text-[#526258]">Sampai<input type="date" name="to" value="{{ request('to') }}" class="mt-1 block h-9 rounded-lg border border-[#dfe8e2] px-2"></label>
                <button class="h-9 rounded-lg border border-[#dfe8e2] px-4 text-[10px] font-semibold text-[#526258] hover:bg-[#f8faf9]">Terapkan</button>
            </form>
            <div class="overflow-x-auto"><table class="w-full min-w-[620px] text-left text-xs"><thead class="bg-[#f8faf9] text-[9px] uppercase tracking-wide text-[#849188]"><tr><th class="px-4 py-3">Guru</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Status</th></tr></thead><tbody class="divide-y divide-[#edf1ee]">
                @forelse ($records as $record)
                    <tr><td class="px-4 py-3 font-medium text-[#304538]">{{ $record->user?->name ?? 'Akun dihapus' }}</td><td class="px-4 py-3 text-[#718077]">{{ $record->user?->email ?? '—' }}</td><td class="px-4 py-3">{{ $record->attendance_date->format('d/m/Y') }}</td><td class="px-4 py-3">{{ $record->checked_in_at->format('H:i') }}</td><td class="px-4 py-3">{{ ucfirst($record->status) }}</td></tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-[#829187]">Belum ada catatan absensi pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody></table></div>
            @if ($records->hasPages())<div class="border-t border-[#edf1ee] px-4 py-3">{{ $records->links() }}</div>@endif
        </details>
    </div>
</section>

<style>
    @media print {
        body { background: #fff !important; padding: 0 !important; }
        #sidebar, main > header, .report-actions, .report-details { display: none !important; }
        .dashboard-layout { display: block !important; min-height: 0 !important; }
        #attendanceReport { overflow: visible !important; padding: 0 !important; background: #fff !important; }
        #attendanceReport section, #attendanceReport aside { break-inside: avoid; box-shadow: none !important; }
    }
</style>
@endsection


