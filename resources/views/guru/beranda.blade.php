
@extends('layout.aplikasi')

@section('content')
<div class="flex-1 px-[22px] py-[21px] overflow-y-auto">


    <!-- ====================================== -->
    <!-- WELCOME BANNER -->
    <!-- ====================================== -->

    <section
        class="relative overflow-hidden bg-school-green rounded-[15px] min-h-[140px] px-[19px] py-[20px] shadow-lg shadow-green-900/10 mb-4">

        <!-- Decoration Circle -->
        <div
            class="absolute w-[135px] h-[135px] rounded-full border-[27px] border-white/[0.045] -right-[17px] -top-[39px]">
        </div>

        <div class="relative z-10">

            <p class="text-[#F6C04D] text-[7px] font-extrabold tracking-[1.5px] mb-3">
                {{ now()->translatedFormat('l, d F Y') }}
            </p>

            <h1 class="text-white text-[17px] font-extrabold tracking-tight mb-2">
                Halo, {{ auth()->user()->name }}.
            </h1>

            <p class="text-white/90 text-[8px] mb-4">
                Gunakan dashboard ini untuk mencatat kehadiran dan memantau agenda akademik.
            </p>

            <a href="{{ route('guru.absensi.daftar') }}"
                class="inline-flex items-center gap-2 bg-white text-school-dark px-3 py-[8px] rounded-lg text-[7px] font-semibold hover:bg-gray-100 transition">

                Lihat Jadwal Hari Ini

                <span class="text-[12px]">›</span>

            </a>

        </div>

    </section>


    <!-- ====================================== -->
    <section class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2" aria-label="Halaman Guru">
        <a href="{{ route('guru.absensi.daftar') }}"
            class="flex items-center justify-between rounded-xl border border-[#E4EBE6] bg-white p-4 shadow-sm transition hover:border-[#4B7D5C] hover:shadow-md">
            <span>
                <span class="block text-[12px] font-bold text-[#294333]">Absensi Kehadiran</span>
                <span class="mt-1 block text-[9px] text-gray-500">Lihat jadwal mengajar pribadi</span>
            </span>
            <span class="text-lg font-semibold text-[#4B7D5C]" aria-hidden="true">?</span>
        </a>
        <a href="{{ route('guru.kalender.daftar') }}"
            class="flex items-center justify-between rounded-xl border border-[#E4EBE6] bg-white p-4 shadow-sm transition hover:border-[#4B7D5C] hover:shadow-md">
            <span>
                <span class="block text-[12px] font-bold text-[#294333]">Kalender Akademik</span>
                <span class="mt-1 block text-[9px] text-gray-500">Lihat agenda dan kegiatan sekolah</span>
            </span>
            <span class="text-lg font-semibold text-[#4B7D5C]" aria-hidden="true">?</span>
        </a>
    </section>
    <!-- STATISTICS CARDS -->
    <!-- ====================================== -->

    <section class="stats-grid grid grid-cols-3 gap-3 mb-4">


        <!-- CARD 1 -->
        <div class="bg-white border border-[#E9EFEB] rounded-xl px-3 py-3 flex items-center gap-3 shadow-sm">

            <div class="w-[30px] h-[30px] rounded-lg bg-[#E2EEE7] flex items-center justify-center shrink-0">

                <svg class="w-[13px] h-[13px] text-school-green" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.5">
                    <rect x="3" y="5" width="18" height="16" rx="2" />
                    <path d="M16 3V7M8 3V7M3 11H21" />
                    <path d="M8 15H10M14 15H16" />
                </svg>

            </div>

            <div>
                <h3 class="text-[14px] font-extrabold text-[#263C30]">
                    {{ $attendanceThisMonth }}
                </h3>

                <p class="text-[6px] text-gray-500 mt-1">
                    Hari hadir bulan ini
                </p>
            </div>

        </div>


        <!-- CARD 2 -->
        <div class="bg-white border border-[#E9EFEB] rounded-xl px-3 py-3 flex items-center gap-3 shadow-sm">

            <div class="w-[30px] h-[30px] rounded-lg bg-[#FFF1DA] flex items-center justify-center shrink-0">

                <svg class="w-[13px] h-[13px] text-[#E99D32]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.5">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7V12L15 14" />
                </svg>

            </div>

            <div>
                <h3 class="text-[14px] font-extrabold text-[#263C30]">
                    {{ $upcomingEventCount }}
                </h3>

                <p class="text-[6px] text-gray-500 mt-1">
                    Agenda mendatang
                </p>
            </div>

        </div>


        <!-- CARD 3 -->
        <div class="bg-white border border-[#E9EFEB] rounded-xl px-3 py-3 flex items-center gap-3 shadow-sm">

            <div class="w-[30px] h-[30px] rounded-lg bg-[#EAEDF7] flex items-center justify-center shrink-0">

                <svg class="w-[13px] h-[13px] text-[#6678AD]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.5">
                    <path d="M3 21H21M5 21V8L12 3L19 8V21" />
                    <path d="M9 21V14H15V21" />
                </svg>

            </div>

            <div>
                <h3 class="text-[14px] font-extrabold text-[#263C30]">
                    {{ $pendingLeaveCount }}
                </h3>

                <p class="text-[6px] text-gray-500 mt-1">
                    Izin menunggu status
                </p>
            </div>

        </div>

    </section>


    <!-- ====================================== -->
    <!-- TEACHING SCHEDULE -->
    <!-- ====================================== -->

    <section id="agenda" class="bg-white border border-[#E9EFEB] rounded-xl overflow-hidden shadow-sm">


        <!-- TABLE HEADER -->
        <div class="flex items-center justify-between px-[14px] py-[12px] border-b border-[#F0F3F1]">

            <div>
                <h2 class="text-[9px] font-extrabold text-[#263C30]">
                    Agenda Akademik Mendatang
                </h2>

                <p class="text-[6px] text-gray-500 mt-1">Kegiatan yang dicatat Admin untuk sekolah.</p>
            </div>

            <a href="{{ route('guru.kalender.daftar') }}" class="text-[6px] font-semibold text-school-green hover:underline">
                Kalender akademik
            </a>

        </div>


        @forelse ($upcomingEvents as $event)
        <div class="schedule-row flex items-center justify-between px-[13px] py-[11px] border-b border-[#F0F3F1]">
            <div><h3 class="text-[7px] font-bold text-[#304536]">{{ $event->title }}</h3><p class="text-[6px] text-gray-400 mt-1">{{ $event->starts_on->format('d/m/Y') }}@if($event->ends_on) – {{ $event->ends_on->format('d/m/Y') }}@endif</p></div>
            <span class="rounded-full bg-[#E2EEE7] px-2 py-[4px] text-[6px] font-bold text-school-green">Agenda</span>
        </div>
        @empty
        <p class="px-4 py-5 text-[8px] text-gray-500">Belum ada agenda akademik mendatang.</p>
        @endforelse

        {{-- Jadwal contoh lama tidak ditampilkan karena belum ada data jadwal di database.
        <div class="schedule-row flex items-center justify-between px-[13px] py-[11px] border-b border-[#F0F3F1]">

            <div class="flex items-center gap-2">

                <div class="w-[29px] h-[29px] rounded-lg bg-[#E2EEE7] flex items-center justify-center shrink-0">

                    <svg class="w-[12px] h-[12px] text-school-green" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5">
                        <path d="M4 5H20V17H8L4 21V5Z" />
                    </svg>

                </div>

                <div>
                    <h3 class="text-[7px] font-bold text-[#304536]">
                        Matematika - VII A
                    </h3>

                    <p class="text-[6px] text-gray-400 mt-1">
                        07:15 - 08:35 · Ruang 201
                    </p>
                </div>

            </div>

            <span
                class="bg-[#FFF1DA] text-[#B77B1C] rounded-full px-2 py-[4px] text-[6px] font-bold flex items-center gap-1">

                <span class="w-[4px] h-[4px] rounded-full bg-[#E9AC38]"></span>

                Berikutnya

            </span>

        </div>


        <!-- SCHEDULE 2 -->
        <div class="schedule-row flex items-center justify-between px-[13px] py-[11px] border-b border-[#F0F3F1]">

            <div class="flex items-center gap-2">

                <div class="w-[29px] h-[29px] rounded-lg bg-[#F0F3F1] flex items-center justify-center shrink-0">

                    <svg class="w-[12px] h-[12px] text-[#809087]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <path d="M4 5H20V17H8L4 21V5Z" />
                    </svg>

                </div>

                <div>
                    <h3 class="text-[7px] font-bold text-[#304536]">
                        Matematika - VIII B
                    </h3>

                    <p class="text-[6px] text-gray-400 mt-1">
                        10:15 - 11:35 · Ruang 302
                    </p>
                </div>

            </div>

            <span
                class="bg-[#EFF2F0] text-[#74847A] rounded-full px-2 py-[4px] text-[6px] font-bold flex items-center gap-1">

                <span class="w-[4px] h-[4px] rounded-full bg-[#8C9A91]"></span>

                Belum mulai

            </span>

        </div>


        <!-- SCHEDULE 3 -->
        <div class="schedule-row flex items-center justify-between px-[13px] py-[11px]">

            <div class="flex items-center gap-2">

                <div class="w-[29px] h-[29px] rounded-lg bg-[#F0F3F1] flex items-center justify-center shrink-0">

                    <svg class="w-[12px] h-[12px] text-[#809087]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <path d="M4 5H20V17H8L4 21V5Z" />
                    </svg>

                </div>

                <div>
                    <h3 class="text-[7px] font-bold text-[#304536]">
                        Matematika - IX A
                    </h3>

                    <p class="text-[6px] text-gray-400 mt-1">
                        13:00 - 14:20 · Ruang 401
                    </p>
                </div>

            </div>

            <span
                class="bg-[#EFF2F0] text-[#74847A] rounded-full px-2 py-[4px] text-[6px] font-bold flex items-center gap-1">

                <span class="w-[4px] h-[4px] rounded-full bg-[#8C9A91]"></span>

                Belum mulai

            </span>

        </div>
        --}}

    </section>


</div>
@endsection
