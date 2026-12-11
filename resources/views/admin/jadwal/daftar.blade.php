@extends('layout.aplikasi')

@section('content')
<section class="flex-1 overflow-y-auto bg-[#f3f7f5] p-5 text-sm sm:p-7">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[#304538]">Kelola Jadwal</h1>
                <p class="mt-1 text-sm text-[#829187]">Atur jadwal mengajar berdasarkan kelas, guru, dan waktu pelajaran.</p>
            </div>
            <a href="{{ route('admin.jadwal.buat') }}"
                class="inline-flex h-11 items-center gap-2 rounded-xl bg-[#4B7D5C] px-4 font-semibold text-white shadow-[0_5px_12px_rgba(75,125,92,0.18)] transition hover:bg-[#3f6d4f]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" d="M12 5v14m-7-7h14" />
                </svg>Tambah Jadwal
            </a>
        </div>
        @if (session('status'))<p role="status"
            class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">{{ session('status') }}</p>
        @endif
        <div
            class="overflow-x-auto rounded-2xl border border-[#e5ece7] bg-white shadow-[0_8px_28px_rgba(36,59,47,0.04)]">
            <table class="w-full min-w-[760px] text-left">
                <thead class="bg-[#f8faf9] text-[10px] uppercase tracking-wider text-[#849188]">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Waktu</th>
                        <th class="px-5 py-4 font-semibold">Kelas</th>
                        <th class="px-5 py-4 font-semibold">Mata Pelajaran</th>
                        <th class="px-5 py-4 font-semibold">Guru</th>
                        <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#edf1ee]">
                    @forelse ($schedules as $jadwal)
                    <tr class="hover:bg-[#fbfcfb]">
                        <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#304538]">{{ $jadwal->tanggal?->format('d/m/Y') ?? $jadwal->hari }}

                        </td>
                        <td class="whitespace-nowrap px-5 py-4 text-[#718077]">
                            {{ substr($jadwal->jam_mulai, 0, 5) }}&ndash;{{ substr($jadwal->jam_selesai, 0, 5) }}
                        </td>
                        <td class="whitespace-nowrap px-5 py-4 text-[#526258]">Kelas {{ $jadwal->kelas->tingkat }}
                            {{ $jadwal->kelas->rombel }}
                        </td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <span
                                class="rounded-lg bg-[#eff3f0] px-2.5 py-1.5 text-xs text-[#526258]">{{ $jadwal->mata_pelajaran }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-4 text-[#526258]">{{ $jadwal->guru->name }}</td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.jadwal.ubah', $jadwal) }}"
                                    class="rounded-lg border border-[#e5ece7] px-3 py-2 text-xs font-semibold text-[#52715e] hover:bg-[#edf4ef]">Edit
                                </a>
                                <form method="POST" action="{{ route('admin.jadwal.hapus', $jadwal) }}"
                                    onsubmit="return confirm('Hapus jadwal ini?')">@csrf @method('DELETE')<button
                                        class="rounded-lg border border-[#f0e4e2] px-3 py-2 text-xs font-semibold text-[#a85e54] hover:bg-[#fff5f3]">Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-14 text-center">
                            <p class="font-semibold text-[#526258]">Belum ada jadwal pelajaran</p>
                            <p class="mt-1 text-sm text-[#929e96]">Tambahkan jadwal untuk menghubungkan guru dan kelas.
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
