

@extends('layout.aplikasi')

@section('content')
<div class="main-content flex-1 px-[23px] py-[23px] overflow-y-auto">

    <!-- PAGE TITLE -->
    <div class="flex justify-between items-end mb-[17px]">

        <div>

            <p class="text-[7px] font-extrabold tracking-[1.5px] text-school-green mb-[9px]">
                {{ mb_strtoupper($todayName) }}, {{ mb_strtoupper($todayLabel) }}
            </p>

            <h1 class="text-[17px] font-extrabold tracking-tight text-[#304538]">
                {{ $greeting }}, {{ auth()->user()->name }}.
            </h1>

            <p class="text-[8px] text-[#87958B] mt-[8px]">
                Berikut ringkasan kegiatan akademik SMP Harapan Bangsa hari ini.
            </p>

        </div>


        <!-- DOWNLOAD BUTTON -->
        <a href="{{ route('admin.laporan.absensi.ekspor') }}"
            class="hidden sm:flex items-center gap-[7px] px-[13px] py-[9px] bg-white border border-[#E4EBE6] rounded-[10px] text-[8px] font-semibold text-[#435A49] hover:bg-[#F5F8F5] transition">

            <svg class="w-[12px] h-[12px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M12 3V15M7 10L12 15L17 10" />
                <path d="M4 18V21H20V18" />
            </svg>

            Unduh Ringkasan
        </a>

    </div>


    <!-- ================= STATISTICS CARDS ================= -->
    <section class="stats-grid grid grid-cols-4 gap-[11px] mb-[14px]">


        <!-- TOTAL GURU -->
        <div class="dashboard-card bg-white border border-[#E9EFEB] rounded-[13px] p-[14px] min-h-[132px]">

            <div class="flex items-center justify-between">

                <div class="w-[32px] h-[32px] rounded-[10px] bg-[#E3F0E7] flex items-center justify-center">

                    <svg class="w-[15px] h-[15px] text-[#4B8860]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <circle cx="9" cy="8" r="4" />
                        <path d="M2 21V19C2 15.7 5.1 13 9 13C12.9 13 16 15.7 16 19V21" />
                        <path d="M17 5.5A4 4 0 0117 13M19 14C21 15 22 17 22 19V21" />
                    </svg>

                </div>

                <span class="text-[#A0B0A4] text-[16px] leading-none">•••</span>

            </div>

            <p class="text-[8px] text-[#78887D] mt-[15px]">
                Total Guru
            </p>

            <h2 class="text-[19px] font-extrabold text-[#304538] mt-[5px]">
                {{ $guruCount }}
            </h2>

            <p class="text-[6px] text-[#71867A] mt-[7px]">
                akun aktif
            </p>

        </div>


        <!-- TOTAL KELAS -->
        <div class="dashboard-card bg-white border border-[#E9EFEB] rounded-[13px] p-[14px] min-h-[132px]">

            <div class="flex items-center justify-between">

                <div class="w-[32px] h-[32px] rounded-[10px] bg-[#FFF1DA] flex items-center justify-center">

                    <svg class="w-[15px] h-[15px] text-[#C28A28]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <path d="M3 21H21M5 21V8L12 3L19 8V21" />
                        <path d="M9 21V14H15V21" />
                        <path d="M9 9H9.01M15 9H15.01" />
                    </svg>

                </div>

                <span class="text-[#A0B0A4] text-[16px] leading-none">•••</span>

            </div>

            <p class="text-[8px] text-[#78887D] mt-[15px]">
                Pengajuan Izin Menunggu
            </p>

            <h2 class="text-[19px] font-extrabold text-[#304538] mt-[5px]">
                {{ $pendingLeaveCount }}
            </h2>

            <p class="text-[6px] text-[#71867A] mt-[7px]">
                perlu ditinjau Admin
            </p>

        </div>


        <!-- TOTAL MAPEL -->
        <div class="dashboard-card bg-white border border-[#E9EFEB] rounded-[13px] p-[14px] min-h-[132px]">

            <div class="flex items-center justify-between">

                <div class="w-[32px] h-[32px] rounded-[10px] bg-[#E9ECF8] flex items-center justify-center">

                    <svg class="w-[15px] h-[15px] text-[#6576B3]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <path d="M4 5H20V17H8L4 21V5Z" />
                    </svg>

                </div>

                <span class="text-[#A0B0A4] text-[16px] leading-none">•••</span>

            </div>

            <p class="text-[8px] text-[#78887D] mt-[15px]">
                Agenda Akademik Menda[tang]
            </p>

            <h2 class="text-[19px] font-extrabold text-[#304538] mt-[5px]">
                {{ $upcomingEventCount }}
            </h2>

            <p class="text-[6px] text-[#71867A] mt-[7px]">
                tersimpan di kalender
            </p>

        </div>


        <!-- KEHADIRAN -->
        <div class="dashboard-card bg-white border border-[#E9EFEB] rounded-[13px] p-[14px] min-h-[132px]">

            <div class="flex items-center justify-between">

                <div class="w-[32px] h-[32px] rounded-[10px] bg-[#F1E8F5] flex items-center justify-center">

                    <svg class="w-[15px] h-[15px] text-[#9470A6]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <path d="M5 12L10 17L20 7" />
                    </svg>

                </div>

                <span class="text-[#A0B0A4] text-[16px] leading-none">•••</span>

            </div>

            <p class="text-[8px] text-[#78887D] mt-[15px]">
                Kehadiran Hari Ini
            </p>

            <h2 class="text-[19px] font-extrabold text-[#304538] mt-[5px]">
                {{ $attendanceRate }}%
            </h2>

            <p class="text-[6px] text-[#71867A] mt-[7px]">
                dari total akun guru
            </p>

        </div>

    </section>


    <!-- ================= BOTTOM CONTENT ================= -->
    <section class="main-grid grid grid-cols-[2fr_1fr] gap-[13px]">


        <!-- SCHEDULE TABLE -->
        <div class="dashboard-card bg-white border border-[#E8EFEB] rounded-[13px] overflow-hidden">

            <!-- TABLE HEADER -->
            <div class="px-[14px] py-[13px] flex items-center justify-between border-b border-[#F0F3F1]">

                <div>

                    <h3 class="text-[9px] font-extrabold text-[#304538]">
                        Jadwal Mengajar Hari Ini
                    </h3>

                    <p class="text-[6px] text-[#8A998F] mt-[4px]">
                        {{ $todayName }}, {{ $todayLabel }} · {{ $todaySchedules->count() }} sesi
                    </p>

                </div>

                <a href="{{ route('admin.kalender.daftar') }}"
                    class="text-[7px] font-semibold text-school-green flex items-center gap-1">

                    Lihat semua

                    <svg class="w-[10px] h-[10px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M9 18L15 12L9 6" />
                    </svg>

                </a>

            </div>


            <!-- TABLE -->
            <div class="table-scroll">

                <table class="schedule-table w-full text-left border-collapse">

                    <thead class="bg-[#FAFBFA]">

                        <tr class="text-[6px] uppercase tracking-wide text-[#829187]">

                            <th class="px-[12px] py-[11px] font-bold">Waktu</th>

                            <th class="px-[12px] py-[11px] font-bold">Mata Pelajaran</th>

                            <th class="px-[12px] py-[11px] font-bold">Kelas</th>

                            <th class="px-[12px] py-[11px] font-bold">Guru</th>

                            <th class="px-[12px] py-[11px] font-bold">Status</th>

                        </tr>

                    </thead>


                    <tbody class="text-[7px] text-[#52665A]">
                        @forelse ($todaySchedules as $item)
                            @php($schedule = $item['schedule'])
                            <tr class="border-t border-[#F0F3F1] hover:bg-[#FAFCFA]">
                                <td class="px-[12px] py-[13px] font-semibold whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($schedule->jam_mulai)->format('H.i') }} – {{ \Illuminate\Support\Carbon::parse($schedule->jam_selesai)->format('H.i') }}</td>
                                <td class="px-[12px] py-[13px] font-semibold">{{ $schedule->mata_pelajaran }}</td>
                                <td class="px-[12px] py-[13px]"><span class="bg-[#EEF3F0] px-[7px] py-[5px] rounded-md text-[6px] font-bold">{{ $schedule->kelas?->tingkat }} {{ $schedule->kelas?->rombel }}</span></td>
                                <td class="px-[12px] py-[13px] text-[#849389] whitespace-nowrap">{{ $schedule->guru?->name ?? 'Guru tidak tersedia' }}</td>
                                <td class="px-[12px] py-[13px]">
                                    @if ($item['status'] === 'Selesai')
                                        <span class="bg-[#E8F3EA] text-[#438056] px-[8px] py-[4px] rounded-full text-[6px] font-bold inline-flex items-center gap-1"><span class="w-[4px] h-[4px] rounded-full bg-[#57956B]"></span>Selesai</span>
                                    @elseif ($item['status'] === 'Berlangsung')
                                        <span class="bg-[#FFF2DC] text-[#B67A19] px-[8px] py-[4px] rounded-full text-[6px] font-bold inline-flex items-center gap-1"><span class="w-[4px] h-[4px] rounded-full bg-[#E7A438]"></span>Berlangsung</span>
                                    @else
                                        <span class="bg-[#EEF2EF] text-[#708077] px-[8px] py-[4px] rounded-full text-[6px] font-bold inline-flex items-center gap-1"><span class="w-[4px] h-[4px] rounded-full bg-[#8B9B90]"></span>Berikutnya</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="border-t border-[#F0F3F1]"><td colspan="5" class="px-4 py-8 text-center text-[#849389]">Tidak ada jadwal mengajar untuk hari ini.</td></tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        <!-- ================= ATTENDANCE CHART ================= -->
        <div class="dashboard-card bg-white border border-[#E8EFEB] rounded-[13px] p-[14px] flex flex-col">

            <!-- CHART HEADER -->
            <div class="flex justify-between items-start">

                <div>

                    <h3 class="text-[9px] font-extrabold text-[#304538]">
                        Kehadiran Guru
                    </h3>

                    <p class="text-[6px] text-[#8A998F] mt-[5px]">
                        7 hari terakhir
                    </p>

                </div>


                <span class="text-[7px] text-[#8A998F]">Minggu ini</span>

            </div>


            <!-- CHART BARS -->
            <div id="chartBars" class="flex items-end justify-around h-[145px] mt-[10px] px-[2px] border-b border-[#F0F3F1]">
                @php($peakAttendanceCount = $weeklyChart->max('count'))
                @foreach ($weeklyChart as $day)
                <div class="flex flex-col items-center justify-end h-full gap-[6px]">
                    <span class="text-[6px] text-[#87968C]">{{ $day['count'] }}</span>
                    <div @class(['chart-bar w-[18px] rounded-t-[5px] transition-all duration-300 bg-[#E7A438]' => $day['count'] > 0 && $day['count'] === $peakAttendanceCount, 'chart-bar w-[18px] rounded-t-[5px] transition-all duration-300 bg-[#6F9D7C]' => $day['count'] === 0 || $day['count'] < $peakAttendanceCount]) style="height: {{ $day['height'] }}px"></div>
                    <span class="text-[6px] text-[#87968C]">{{ $day['label'] }}</span>
                </div>
                @endforeach
            </div>


            <!-- ATTENDANCE SUMMARY -->
            <div class="bg-[#F1F6F2] rounded-[11px] px-[10px] py-[11px] mt-[28px]">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-[6px] text-[#8B9B90]">
                            Kehadiran hari ini
                        </p>

                        <h2 id="averageAttendance" class="text-[14px] font-extrabold text-[#416A4D] mt-[4px]">
                            {{ $attendanceRate }}%
                        </h2>

                    </div>


                    <span
                        class="bg-white border border-[#E3EBE5] rounded-lg px-[9px] py-[6px] text-[6px] font-bold text-[#4C8A5E] shadow-sm">
                        {{ $todayAttendance }} guru hadir
                    </span>

                </div>

            </div>

        </div>

    </section>

</div>
@endsection

