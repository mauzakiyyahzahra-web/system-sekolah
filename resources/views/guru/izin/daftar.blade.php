@extends('layout.aplikasi')

@section('content')
<section class="flex-1 overflow-y-auto bg-[#f3f7f5] p-4 text-sm sm:p-6 lg:p-7">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#4B7D5C]">Layanan Guru</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#304538]">Pengajuan Izin Mengajar</h1>
            <p class="mt-1 text-xs text-[#829187]">Sampaikan ketidakhadiran lebih awal agar Operator dapat menindaklanjuti jadwal kelas.</p>
        </div>

        @if (session('status'))
            <p role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                <p class="font-semibold">Periksa kembali pengajuan Anda.</p>
                <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="grid items-start gap-4 xl:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)]">
            <section class="overflow-hidden rounded-2xl border border-[#e5ece7] bg-white shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
                <div class="border-b border-[#edf1ee] px-5 py-4">
                    <h2 class="text-sm font-bold text-[#304538]">Form Permohonan Baru</h2>
                    <p class="mt-1 text-[10px] text-[#91a097]">Pastikan jadwal dan alasan yang dipilih sudah sesuai.</p>
                </div>
                <form method="POST" action="{{ route('guru.izin.simpan') }}" class="flex flex-col">
                    @csrf
                    <div class="grid gap-4 p-5 sm:grid-cols-2">
                        <div>
                            <label for="starts_on" class="block text-[10px] font-semibold text-[#526258]">Tanggal Tidak Mengajar</label>
                            <input id="starts_on" type="date" name="starts_on" min="{{ today()->toDateString() }}" value="{{ old('starts_on', today()->toDateString()) }}" required class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 text-xs text-[#526258] focus:border-[#4B7D5C] focus:outline-none focus:ring-2 focus:ring-[#4B7D5C]/15">
                        </div>
                        <div>
                            <label for="jadwal_id" class="block text-[10px] font-semibold text-[#526258]">Jadwal Mengajar</label>
                            <select id="jadwal_id" name="jadwal_id" required @disabled($schedules->isEmpty()) class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 text-xs text-[#526258] focus:border-[#4B7D5C] focus:outline-none focus:ring-2 focus:ring-[#4B7D5C]/15 disabled:bg-[#f3f7f5]">
                                <option value="">Pilih jadwal</option>
                                @foreach ($schedules as $schedule)
                                    <option value="{{ $schedule->id }}" data-kelas-id="{{ $schedule->kelas_id }}" @selected((string) old('jadwal_id') === (string) $schedule->id)>{{ substr($schedule->jam_mulai, 0, 5) }}–{{ substr($schedule->jam_selesai, 0, 5) }} · {{ $schedule->mata_pelajaran }}</option>
                                @endforeach
                            </select>
                            @if ($schedules->isEmpty())<p class="mt-1 text-[9px] text-amber-700">Belum ada jadwal mengajar yang terdaftar.</p>@endif
                        </div>
                        <div>
                            <label for="kelas_id" class="block text-[10px] font-semibold text-[#526258]">Kelas</label>
                            <select id="kelas_id" name="kelas_id" required @disabled($classes->isEmpty()) class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 text-xs text-[#526258] focus:border-[#4B7D5C] focus:outline-none focus:ring-2 focus:ring-[#4B7D5C]/15 disabled:bg-[#f3f7f5]">
                                <option value="">Pilih kelas</option>
                                @foreach ($classes as $kelas)
                                    <option value="{{ $kelas->id }}" @selected((string) old('kelas_id') === (string) $kelas->id)>{{ $kelas->tingkat }} {{ $kelas->rombel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="reason_category" class="block text-[10px] font-semibold text-[#526258]">Alasan Izin</label>
                            <select id="reason_category" name="reason_category" required class="mt-2 h-10 w-full rounded-xl border border-[#dfe8e2] bg-white px-3 text-xs text-[#526258] focus:border-[#4B7D5C] focus:outline-none focus:ring-2 focus:ring-[#4B7D5C]/15">
                                <option value="">Pilih alasan</option>
                                @foreach ($reasons as $key => $label)
                                    <option value="{{ $key }}" @selected(old('reason_category') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="details" class="block text-[10px] font-semibold text-[#526258]">Keterangan</label>
                            <textarea id="details" name="details" rows="5" maxlength="1800" required placeholder="Jelaskan alasan izin dan informasi yang perlu diketahui Operator..." class="mt-2 w-full resize-y rounded-xl border border-[#dfe8e2] px-3 py-3 text-xs text-[#526258] placeholder:text-[#a0aaa3] focus:border-[#4B7D5C] focus:outline-none focus:ring-2 focus:ring-[#4B7D5C]/15">{{ old('details') }}</textarea>
                        </div>
                        <div class="flex gap-2 rounded-xl border border-[#f1dfbd] bg-[#fffaf1] px-3 py-3 text-[10px] leading-relaxed text-[#8f6c32] sm:col-span-2">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/></svg>
                            <p>Permohonan yang sudah diputuskan tidak dapat diubah. Hubungi Operator jika ada koreksi.</p>
                        </div>
                    </div>
                    <div class="flex justify-end border-t border-[#edf1ee] bg-[#fbfcfb] px-5 py-4">
                        <button type="submit" @disabled($schedules->isEmpty()) class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#4B7D5C] px-4 text-xs font-semibold text-white shadow-[0_5px_12px_rgba(75,125,92,0.18)] transition hover:bg-[#3f6d4f] disabled:cursor-not-allowed disabled:opacity-50">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 5 5L20 7"/></svg>
                            Kirim Permohonan
                        </button>
                    </div>
                </form>
            </section>

            <section class="overflow-hidden rounded-2xl border border-[#e5ece7] bg-white shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
                <div class="flex items-center justify-between border-b border-[#edf1ee] px-5 py-4">
                    <div><h2 class="text-sm font-bold text-[#304538]">Riwayat Permohonan</h2><p class="mt-1 text-[10px] text-[#91a097]">{{ $requests->total() }} permohonan tercatat</p></div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#e8f2eb] text-[#4B7D5C]"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V9m6 10V5m6 14v-7m4 7H2"/></svg></span>
                </div>
                <div class="space-y-3 p-4">
                    @forelse ($requests as $item)
                        <article class="rounded-xl border border-[#e8eeea] p-4">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div><h3 class="text-xs font-bold text-[#304538]">{{ $item->starts_on->translatedFormat('d F Y') }}</h3><p class="mt-1 text-[9px] text-[#829187]">@if ($item->jadwal){{ substr($item->jadwal->jam_mulai, 0, 5) }}–{{ substr($item->jadwal->jam_selesai, 0, 5) }} · {{ $item->jadwal->mata_pelajaran }} · Kelas {{ $item->jadwal->kelas->tingkat }} {{ $item->jadwal->kelas->rombel }}@else{{ $item->ends_on->translatedFormat('d F Y') }}@endif</p></div>
                                @php($statusClasses = ['approved' => 'bg-[#e8f2eb] text-[#39764d]', 'rejected' => 'bg-[#fcebea] text-[#a84e47]', 'pending' => 'bg-[#fff2d9] text-[#a96e18]'])
                                @php($statusLabels = ['approved' => 'Disetujui', 'rejected' => 'Ditolak', 'pending' => 'Menunggu'])
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[9px] font-semibold {{ $statusClasses[$item->status] ?? 'bg-[#eff3f0] text-[#526258]' }}"><span class="mr-1.5">?</span>{{ $statusLabels[$item->status] ?? ucfirst($item->status) }}</span>
                            </div>
                            <div class="mt-3 rounded-xl bg-[#f4f7f5] px-3 py-3 text-[10px] leading-relaxed text-[#526258]">
                                @if ($item->reason_category)<p class="font-semibold">{{ $reasons[$item->reason_category] ?? $item->reason_category }}</p>@endif
                                <p class="{{ $item->reason_category ? 'mt-1' : '' }}">{{ $item->reason }}</p>
                            </div>
                            @if ($item->admin_note)
                                <div class="mt-3 border-t border-[#edf1ee] pt-3"><p class="text-[8px] font-bold uppercase tracking-wide text-[#91a097]">Catatan Operator</p><p class="mt-1 text-[9px] text-[#829187]">{{ $item->admin_note }}</p></div>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-xl bg-[#f7f9f8] px-4 py-10 text-center"><p class="text-xs font-semibold text-[#526258]">Belum ada riwayat permohonan</p><p class="mt-1 text-[10px] text-[#91a097]">Permohonan yang Anda kirim akan tampil di sini.</p></div>
                    @endforelse
                </div>
                @if ($requests->hasPages())<div class="border-t border-[#edf1ee] px-4 py-3">{{ $requests->links() }}</div>@endif
            </section>
        </div>
    </div>
</section>

<script>
    const classSelect = document.getElementById('kelas_id');
    const scheduleSelect = document.getElementById('jadwal_id');

    function filterSchedulesByClass() {
        const selectedClassId = classSelect.value;

        Array.from(scheduleSelect.options).forEach((option) => {
            if (!option.dataset.kelasId) {
                option.hidden = false;
                return;
            }

            option.hidden = selectedClassId !== '' && option.dataset.kelasId !== selectedClassId;
        });

        if (scheduleSelect.selectedOptions[0]?.hidden) {
            scheduleSelect.value = '';
        }
    }

    classSelect.addEventListener('change', filterSchedulesByClass);
    scheduleSelect.addEventListener('change', () => {
        const selectedOption = scheduleSelect.selectedOptions[0];

        if (selectedOption?.dataset.kelasId) {
            classSelect.value = selectedOption.dataset.kelasId;
            filterSchedulesByClass();
        }
    });
    filterSchedulesByClass();
</script>
@endsection

