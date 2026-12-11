@extends('layout.aplikasi')

@section('content')
<section class="flex-1 overflow-y-auto bg-[#f3f7f5] p-5 text-sm sm:p-7">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#304538]">Jadwal Mengajar Saya</h1>
                <p class="mt-1 text-sm text-[#829187]">Jadwal bersifat read-only. Hubungi operator untuk perubahan jadwal.</p>
            </div>
            <a href="{{ route('guru.izin.daftar') }}" class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#4B7D5C] px-4 text-xs font-semibold text-white shadow-[0_5px_12px_rgba(75,125,92,0.18)] transition hover:bg-[#3f6d4f]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
                Pengajuan Izin Mengajar
            </a>
        </div>

        <nav aria-label="Navigasi jadwal" class="inline-flex w-fit rounded-xl border border-[#e5ece7] bg-white p-1 shadow-sm">
            <a href="{{ route('guru.jadwal-saya.daftar') }}" aria-current="page" class="rounded-lg bg-[#4B7D5C] px-4 py-2 text-xs font-semibold text-white">Jadwal Saya</a>
            <a href="{{ route('guru.jadwal-perkelas.daftar') }}" class="rounded-lg px-4 py-2 text-xs font-semibold text-[#718077] hover:bg-[#f3f7f5]">Jadwal per Kelas</a>
        </nav>

        <div class="overflow-hidden rounded-2xl border border-[#e5ece7] bg-white shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
            <div class="flex items-center justify-between border-b border-[#edf1ee] px-5 py-4">
                <div><h2 class="text-sm font-bold text-[#304538]">Minggu ini</h2><p class="mt-1 text-xs text-[#91a097]">{{ $weekLabel }}</p></div>
                <span class="inline-flex items-center gap-2 rounded-lg bg-[#f1f5f2] px-3 py-2 text-[10px] font-semibold text-[#597061]"><svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>Mode baca</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <thead class="bg-[#f8faf9] text-[10px] uppercase tracking-wider text-[#849188]"><tr><th class="px-5 py-3.5 font-semibold">Hari</th><th class="px-5 py-3.5 font-semibold">Waktu</th><th class="px-5 py-3.5 font-semibold">Mata Pelajaran</th><th class="px-5 py-3.5 font-semibold">Kelas</th><th class="px-5 py-3.5 font-semibold">Ruangan</th><th class="px-5 py-3.5 font-semibold">Status</th></tr></thead>
                    <tbody class="divide-y divide-[#edf1ee]">
                        @forelse ($schedules as $jadwal)
                            <tr class="hover:bg-[#fbfcfb]">
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#304538]">{{ $jadwal->tanggal?->format('d/m/Y') ?? $jadwal->hari }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-[#718077]">{{ substr($jadwal->jam_mulai, 0, 5) }} – {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-[#526258]"><span class="mr-2 inline-block h-2 w-2 rounded-full bg-[#5b9470]"></span>{{ $jadwal->mata_pelajaran }}</td>
                                <td class="whitespace-nowrap px-5 py-4"><span class="rounded-lg bg-[#eff3f0] px-2.5 py-1.5 text-xs font-semibold text-[#526258]">{{ $jadwal->kelas->tingkat }} {{ $jadwal->kelas->rombel }}</span></td>
                                <td class="whitespace-nowrap px-5 py-4 text-[#718077]">{{ $jadwal->kelas->ruang ?: '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($jadwal->tanggal?->isToday() || (! $jadwal->tanggal && $jadwal->hari === $todayName))
                                        <span class="inline-flex rounded-full bg-[#fff2d9] px-2.5 py-1 text-[9px] font-semibold text-[#a96e18]"><span class="mr-1.5">?</span>Hari ini</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-[#e8f2eb] px-2.5 py-1 text-[9px] font-semibold text-[#39764d]"><span class="mr-1.5">?</span>Terjadwal</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-14 text-center"><p class="font-semibold text-[#526258]">Belum ada jadwal mengajar</p><p class="mt-1 text-sm text-[#929e96]">Jadwal mengajar Anda akan tampil di sini setelah ditambahkan oleh operator sekolah.</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex items-start gap-3 rounded-xl border border-[#dcebe0] bg-[#f6faf7] px-4 py-3 text-xs text-[#718077]"><svg class="mt-0.5 h-4 w-4 shrink-0 text-[#4B7D5C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/></svg><p>Perubahan jadwal hanya dapat dilakukan oleh Operator Sekolah. Ajukan izin jika Anda berhalangan mengajar pada jadwal yang telah ditentukan.</p></div>
    </div>
</section>
@endsection
