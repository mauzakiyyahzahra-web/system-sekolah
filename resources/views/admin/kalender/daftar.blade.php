@extends('layout.aplikasi')

@section('content')
<section id="academicCalendar" class="flex-1 overflow-y-auto bg-[#f3f7f5] p-4 text-sm sm:p-6 lg:p-7">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-4">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#4B7D5C]">Tahun Pelajaran {{ $schoolYear }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#304538]">Kalender Akademik</h1>
                <p class="mt-1 text-xs text-[#829187]">Pantau jadwal kegiatan, ujian, dan hari libur sekolah dalam satu tampilan.</p>
            </div>
            <div class="calendar-controls flex flex-wrap gap-2">
                <button type="button" data-toggle-agenda-form class="inline-flex h-9 items-center gap-2 rounded-lg bg-[#4B7D5C] px-3 text-xs font-semibold text-white hover:bg-[#3f6d4f]">+ Tambah Kegiatan</button>
                <button type="button" onclick="window.print()" class="inline-flex h-9 items-center gap-2 rounded-lg border border-[#dfe8e2] bg-white px-3 text-xs font-semibold text-[#526258] hover:bg-[#f9fbfa]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M7 14h10v7H7zM17 11h.01"/></svg>
                    Cetak Kalender
                </button>
                <button type="button" data-reading-mode class="inline-flex h-9 items-center gap-2 rounded-lg border border-[#dfe8e2] bg-white px-3 text-xs font-semibold text-[#526258] hover:bg-[#f9fbfa]">Mode baca</button>
            </div>
        </div>

        @if (session('status'))<p role="status" class="rounded-xl bg-green-50 p-3 text-xs text-green-800">{{ session('status') }}</p>@endif
        <form id="agendaForm" method="POST" action="{{ route('admin.kalender.simpan') }}" class="{{ $errors->any() ? '' : 'hidden' }} rounded-2xl border border-[#e5ece7] bg-white p-4 shadow-[0_8px_28px_rgba(36,59,47,0.04)] sm:p-5">
            @csrf
            <div class="grid gap-3 sm:grid-cols-2">
                <label class="text-xs font-semibold text-[#526258] sm:col-span-2">Nama kegiatan<input name="title" value="{{ old('title') }}" required class="mt-1.5 w-full rounded-lg border border-[#dfe8e2] p-2.5 font-normal">@error('title')<span class="mt-1 block text-red-600">{{ $message }}</span>@enderror</label>
                <label class="text-xs font-semibold text-[#526258]">Kategori<select name="category" required class="mt-1.5 w-full rounded-lg border border-[#dfe8e2] bg-white p-2.5 font-normal"><option value="academic" @selected(old('category', 'academic') === 'academic')>Kegiatan Akademik</option><option value="exam" @selected(old('category') === 'exam')>Ujian &amp; Penilaian</option><option value="holiday" @selected(old('category') === 'holiday')>Hari Libur</option><option value="school" @selected(old('category') === 'school')>Kegiatan Sekolah</option></select>@error('category')<span class="mt-1 block text-red-600">{{ $message }}</span>@enderror</label>
                <label class="text-xs font-semibold text-[#526258]">Tanggal mulai<input type="date" name="starts_on" value="{{ old('starts_on') }}" required class="mt-1.5 w-full rounded-lg border border-[#dfe8e2] p-2.5 font-normal">@error('starts_on')<span class="mt-1 block text-red-600">{{ $message }}</span>@enderror</label>
                <label class="text-xs font-semibold text-[#526258]">Tanggal selesai (opsional)<input type="date" name="ends_on" value="{{ old('ends_on') }}" class="mt-1.5 w-full rounded-lg border border-[#dfe8e2] p-2.5 font-normal">@error('ends_on')<span class="mt-1 block text-red-600">{{ $message }}</span>@enderror</label>
                <label class="text-xs font-semibold text-[#526258] sm:col-span-2">Keterangan<textarea name="description" rows="2" class="mt-1.5 w-full rounded-lg border border-[#dfe8e2] p-2.5 font-normal">{{ old('description') }}</textarea>@error('description')<span class="mt-1 block text-red-600">{{ $message }}</span>@enderror</label>
            </div>
            <button class="mt-3 rounded-lg bg-[#4B7D5C] px-4 py-2 text-xs font-semibold text-white hover:bg-[#3f6d4f]">Simpan Kegiatan</button>
        </form>

        <div class="flex items-start gap-3 rounded-xl border border-[#dcebe0] bg-[#edf5ef] px-4 py-3 text-xs text-[#597061]">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white text-[#4B7D5C]">i</span>
            <div><p class="font-semibold text-[#315d43]">Kalender ditampilkan dalam mode tahunan</p><p class="mt-0.5 text-[11px] text-[#74877a]">Pilih tanggal untuk melihat agenda yang berlangsung pada hari tersebut.</p></div>
        </div>

        <div class="calendar-controls flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#e5ece7] bg-white px-3 py-2.5">
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.kalender.daftar', array_filter(['year' => $previousYear, 'category' => $category])) }}" aria-label="Tahun sebelumnya" class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#e5ece7] text-[#65766a] hover:bg-[#f3f7f5]">&lsaquo;</a>
                <span class="min-w-16 text-center text-sm font-bold text-[#304538]">{{ $year }}</span>
                <a href="{{ route('admin.kalender.daftar', array_filter(['year' => $nextYear, 'category' => $category])) }}" aria-label="Tahun berikutnya" class="flex h-8 w-8 items-center justify-center rounded-lg border border-[#e5ece7] text-[#65766a] hover:bg-[#f3f7f5]">&rsaquo;</a>
                <a href="{{ route('admin.kalender.daftar', ['year' => now()->year, 'date' => today()->toDateString(), 'category' => $category ?: null]) }}" class="rounded-lg bg-[#edf5ef] px-3 py-2 text-[10px] font-semibold text-[#477456]">Tahun ini</a>
            </div>
            <nav aria-label="Filter kategori agenda" class="flex flex-wrap gap-1">
                <a href="{{ route('admin.kalender.daftar', ['year' => $year, 'date' => $selectedDate->toDateString()]) }}" @class(['rounded-full px-3 py-1.5 text-[10px] font-semibold', 'bg-[#315d43] text-white' => $category === '', 'bg-[#f4f7f5] text-[#64756a] hover:bg-[#e8f0eb]' => $category !== ''])>Semua Agenda</a>
                @foreach ($categories as $key => $label)
                    <a href="{{ route('admin.kalender.daftar', ['year' => $year, 'date' => $selectedDate->toDateString(), 'category' => $key]) }}" @class(['rounded-full px-3 py-1.5 text-[10px] font-semibold', 'bg-[#e8f2eb] text-[#39764d]' => $category === $key, 'bg-[#f4f7f5] text-[#64756a] hover:bg-[#e8f0eb]' => $category !== $key])>{{ $label }}</a>
                @endforeach
            </nav>
        </div>

        <div class="overflow-hidden rounded-2xl border border-[#e5ece7] bg-white shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
            <div class="flex items-center justify-between border-b border-[#edf1ee] px-4 py-3">
                <div><h2 class="text-sm font-bold text-[#304538]">Kalender Tahun {{ $year }}</h2><p class="mt-0.5 text-[10px] text-[#91a097]">Pilih tanggal untuk melihat agenda kegiatan akademik.</p></div>
                <span class="rounded-full bg-[#edf5ef] px-2.5 py-1 text-[9px] font-semibold text-[#477456]">{{ $year }} &middot; Tahun Pelajaran {{ $schoolYear }}</span>
            </div>

            <div class="months-grid grid gap-x-4 gap-y-5 p-3 sm:p-5">
                @foreach ($months as $month)
                    <article class="min-w-0">
                        <div class="mb-2 flex items-center justify-between"><h3 class="text-[11px] font-bold text-[#304538]">{{ $month['name'] }}</h3><span class="text-[8px] text-[#a0aaa3]">{{ $year }}</span></div>
                        <div class="mb-1 grid grid-cols-7 text-center">
                            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekdayIndex => $weekday)
                                <span class="py-1 text-[8px] font-semibold {{ $weekdayIndex > 4 ? 'text-[#c05b53]' : 'text-[#a0aaa3]' }}">{{ $weekday }}</span>
                            @endforeach
                        </div>
                        <div class="grid grid-cols-7 gap-y-1">
                            @foreach ($month['cells'] as $cell)
                                @if ($cell === null)
                                    <span class="h-7"></span>
                                @else
                                    @php($dateCategories = array_unique($eventsByDate[$cell['date']] ?? []))
                                    <a href="{{ route('admin.kalender.daftar', array_filter(['year' => $year, 'date' => $cell['date'], 'category' => $category])) }}" aria-label="Pilih {{ $cell['date'] }}" @class(['calendar-day mx-auto flex h-7 w-7 flex-col items-center justify-center rounded-lg text-[9px] leading-none transition', 'text-[#c05b53]' => $cell['weekend'], 'text-[#526258]' => ! $cell['weekend'], 'bg-[#315d43] font-bold text-white' => $selectedDate->toDateString() === $cell['date'], 'ring-1 ring-[#4B7D5C] font-semibold' => today()->toDateString() === $cell['date'] && $selectedDate->toDateString() !== $cell['date'], 'hover:bg-[#edf5ef]' => $selectedDate->toDateString() !== $cell['date']])>
                                        {{ $cell['day'] }}
                                        @if (count($dateCategories) > 0)
                                            <span class="mt-1 flex gap-0.5">
                                                @foreach (array_slice($dateCategories, 0, 3) as $eventCategory)
                                                    <span @class(['h-1 w-1 rounded-full', 'bg-[#4B7D5C]' => $eventCategory === 'academic', 'bg-[#d69a35]' => $eventCategory === 'exam', 'bg-[#c45b53]' => $eventCategory === 'holiday', 'bg-[#6486ad]' => $eventCategory === 'school', 'bg-white' => $selectedDate->toDateString() === $cell['date']])></span>
                                                @endforeach
                                            </span>
                                        @endif
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-[#edf1ee] px-4 py-3 text-[9px] text-[#718077]">
                <span class="font-semibold uppercase tracking-wide text-[#9aa59e]">Keterangan:</span>
                @foreach ($categories as $key => $label)
                    <span class="inline-flex items-center gap-1.5"><span @class(['h-1.5 w-1.5 rounded-full', 'bg-[#4B7D5C]' => $key === 'academic', 'bg-[#d69a35]' => $key === 'exam', 'bg-[#c45b53]' => $key === 'holiday', 'bg-[#6486ad]' => $key === 'school'])></span>{{ $label }}</span>
                @endforeach
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-[260px_minmax(0,1fr)]">
            <article class="overflow-hidden rounded-2xl border border-[#e5ece7] bg-white shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
                <div class="bg-[#4B7D5C] px-4 py-3 text-white"><p class="text-[9px] font-semibold uppercase tracking-[0.12em] text-white/75">Tanggal Terpilih</p><div class="mt-1 flex items-end gap-2"><span class="text-3xl font-bold leading-none">{{ $selectedDate->format('d') }}</span><span class="pb-0.5 text-xs">{{ $monthNames[$selectedDate->month - 1] }} {{ $year }}</span></div></div>
                <div class="p-3">
                    @forelse ($selectedEvents as $event)
                        <div class="mb-2 rounded-xl bg-[#edf5ef] p-3 last:mb-0"><p class="text-[10px] font-bold text-[#315d43]">{{ $event->title }}</p><p class="mt-1 text-[9px] text-[#74877a]">{{ $categories[$event->category] ?? $categories['academic'] }} &middot; Agenda sepanjang hari</p>@if ($event->description)<p class="mt-1 text-[9px] leading-relaxed text-[#74877a]">{{ $event->description }}</p>@endif</div>
                    @empty
                        <p class="rounded-xl bg-[#f5f8f6] p-3 text-[10px] text-[#829187]">Tidak ada agenda pada tanggal ini.</p>
                    @endforelse
                </div>
            </article>

            <article class="rounded-2xl border border-[#e5ece7] bg-white p-4 shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
                <div class="mb-3 flex items-center justify-between"><div><h2 class="text-sm font-bold text-[#304538]">Agenda Berikutnya</h2><p class="mt-0.5 text-[9px] text-[#91a097]">Kegiatan akademik yang akan datang.</p></div><svg class="h-4 w-4 text-[#4B7D5C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg></div>
                <div class="space-y-2">
                    @forelse ($upcomingEvents as $event)
                        <div class="flex items-center gap-3 rounded-xl bg-[#f3f7f5] p-3">
                            <div class="flex h-9 w-10 shrink-0 flex-col items-center justify-center rounded-lg bg-white text-[#315d43]"><span class="text-sm font-bold leading-none">{{ $event->starts_on->format('d') }}</span><span class="mt-0.5 text-[7px] uppercase">{{ mb_substr($monthNames[$event->starts_on->month - 1], 0, 3) }}</span></div>
                            <div class="min-w-0 flex-1"><p class="truncate text-[10px] font-bold text-[#304538]">{{ $event->title }}</p><p class="mt-0.5 text-[9px] text-[#829187]">{{ $categories[$event->category] ?? $categories['academic'] }} &middot; {{ $event->starts_on->format('d') }} {{ $monthNames[$event->starts_on->month - 1] }} {{ $event->starts_on->year }}</p></div>
                        </div>
                    @empty
                        <p class="rounded-xl bg-[#f3f7f5] p-3 text-[10px] text-[#829187]">Belum ada agenda mendatang.</p>
                    @endforelse
                </div>
            </article>
        </div>
    </div>
</section>

<style>
    #academicCalendar.reading-mode .calendar-day { width: 2rem !important; height: 2rem !important; font-size: 0.75rem !important; }
    @media print {
        body { background: #fff !important; padding: 0 !important; }
        #sidebar, main > header, .calendar-controls { display: none !important; }
        .dashboard-layout { display: block !important; min-height: 0 !important; }
        #academicCalendar { overflow: visible !important; padding: 0 !important; background: #fff !important; }
        #academicCalendar article { break-inside: avoid; }
    }
</style>
<script>
    const formToggleButton = document.querySelector('[data-toggle-agenda-form]');
    const agendaForm = document.getElementById('agendaForm');
    formToggleButton.addEventListener('click', () => agendaForm.classList.toggle('hidden'));
    const readingModeButton = document.querySelector('[data-reading-mode]');
    readingModeButton.addEventListener('click', () => {
        const enabled = document.getElementById('academicCalendar').classList.toggle('reading-mode');
        readingModeButton.textContent = enabled ? 'Mode standar' : 'Mode baca';
    });
</script>
@endsection