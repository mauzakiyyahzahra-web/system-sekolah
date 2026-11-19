

@extends('layouts.app')

@section('content')
<div class="main-content flex-1 px-[23px] py-[23px] overflow-y-auto">

    <!-- PAGE TITLE -->
    <div class="flex justify-between items-end mb-[17px]">

        <div>

            <p class="text-[7px] font-extrabold tracking-[1.5px] text-school-green mb-[9px]">
                SENIN, 12 MEI 2025
            </p>

            <h1 class="text-[17px] font-extrabold tracking-tight text-[#304538]">
                Selamat pagi, Pak Andi.
            </h1>

            <p class="text-[8px] text-[#87958B] mt-[8px]">
                Berikut ringkasan kegiatan akademik SMP Harapan Bangsa hari ini.
            </p>

        </div>


        <!-- DOWNLOAD BUTTON -->
        <button onclick="downloadReport()"
            class="hidden sm:flex items-center gap-[7px] px-[13px] py-[9px] bg-white border border-[#E4EBE6] rounded-[10px] text-[8px] font-semibold text-[#435A49] hover:bg-[#F5F8F5] transition">

            <svg class="w-[12px] h-[12px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M12 3V15M7 10L12 15L17 10" />
                <path d="M4 18V21H20V18" />
            </svg>

            Unduh Ringkasan
        </button>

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
                42
            </h2>

            <p class="text-[6px] text-[#71867A] mt-[7px]">
                +2 bulan ini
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
                Total Kelas
            </p>

            <h2 class="text-[19px] font-extrabold text-[#304538] mt-[5px]">
                18
            </h2>

            <p class="text-[6px] text-[#71867A] mt-[7px]">
                6 tingkat aktif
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
                Total Mata Pelajaran
            </p>

            <h2 class="text-[19px] font-extrabold text-[#304538] mt-[5px]">
                12
            </h2>

            <p class="text-[6px] text-[#71867A] mt-[7px]">
                Kurikulum Merdeka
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
                94.8%
            </h2>

            <p class="text-[6px] text-[#71867A] mt-[7px]">
                +2.4% dari kemarin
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
                        Senin, 12 Mei 2025 · 24 sesi
                    </p>

                </div>

                <a href="kelolajadwalOprator.html?role=operator"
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

                        <!-- ROW 1 -->
                        <tr class="border-t border-[#F0F3F1] hover:bg-[#FAFCFA]">

                            <td class="px-[12px] py-[13px] font-semibold whitespace-nowrap">
                                07.15 – 08.35
                            </td>

                            <td class="px-[12px] py-[13px] font-semibold">
                                Matematika
                            </td>

                            <td class="px-[12px] py-[13px]">
                                <span class="bg-[#EEF3F0] px-[7px] py-[5px] rounded-md text-[6px] font-bold">
                                    VII A
                                </span>
                            </td>

                            <td class="px-[12px] py-[13px] text-[#849389] whitespace-nowrap">
                                Siti Nurhaliza, S.Pd.
                            </td>

                            <td class="px-[12px] py-[13px]">
                                <span
                                    class="bg-[#E8F3EA] text-[#438056] px-[8px] py-[4px] rounded-full text-[6px] font-bold inline-flex items-center gap-1">
                                    <span class="w-[4px] h-[4px] rounded-full bg-[#57956B]"></span>
                                    Selesai
                                </span>
                            </td>

                        </tr>


                        <!-- ROW 2 -->
                        <tr class="border-t border-[#F0F3F1] hover:bg-[#FAFCFA]">

                            <td class="px-[12px] py-[13px] font-semibold whitespace-nowrap">
                                08.35 – 09.55
                            </td>

                            <td class="px-[12px] py-[13px] font-semibold">
                                Bahasa Indonesia
                            </td>

                            <td class="px-[12px] py-[13px]">
                                <span class="bg-[#EEF3F0] px-[7px] py-[5px] rounded-md text-[6px] font-bold">
                                    VIII B
                                </span>
                            </td>

                            <td class="px-[12px] py-[13px] text-[#849389] whitespace-nowrap">
                                Rudi Hartono, M.Pd.
                            </td>

                            <td class="px-[12px] py-[13px]">
                                <span
                                    class="bg-[#FFF2DC] text-[#B67A19] px-[8px] py-[4px] rounded-full text-[6px] font-bold inline-flex items-center gap-1">
                                    <span class="w-[4px] h-[4px] rounded-full bg-[#E7A438]"></span>
                                    Berlangsung
                                </span>
                            </td>

                        </tr>


                        <!-- ROW 3 -->
                        <tr class="border-t border-[#F0F3F1] hover:bg-[#FAFCFA]">

                            <td class="px-[12px] py-[13px] font-semibold whitespace-nowrap">
                                10.15 – 11.35
                            </td>

                            <td class="px-[12px] py-[13px] font-semibold">
                                Ilmu Pengetahuan Alam
                            </td>

                            <td class="px-[12px] py-[13px]">
                                <span class="bg-[#EEF3F0] px-[7px] py-[5px] rounded-md text-[6px] font-bold">
                                    IX A
                                </span>
                            </td>

                            <td class="px-[12px] py-[13px] text-[#849389] whitespace-nowrap">
                                Dewi Lestari, S.Pd.
                            </td>

                            <td class="px-[12px] py-[13px]">
                                <span
                                    class="bg-[#EEF2EF] text-[#708077] px-[8px] py-[4px] rounded-full text-[6px] font-bold inline-flex items-center gap-1">
                                    <span class="w-[4px] h-[4px] rounded-full bg-[#8B9B90]"></span>
                                    Berikutnya
                                </span>
                            </td>

                        </tr>


                        <!-- ROW 4 -->
                        <tr class="border-t border-[#F0F3F1] hover:bg-[#FAFCFA]">

                            <td class="px-[12px] py-[13px] font-semibold whitespace-nowrap">
                                12.30 – 13.50
                            </td>

                            <td class="px-[12px] py-[13px] font-semibold">
                                Bahasa Inggris
                            </td>

                            <td class="px-[12px] py-[13px]">
                                <span class="bg-[#EEF3F0] px-[7px] py-[5px] rounded-md text-[6px] font-bold">
                                    VIII C
                                </span>
                            </td>

                            <td class="px-[12px] py-[13px] text-[#849389] whitespace-nowrap">
                                Ahmad Fauzi, S.Pd.
                            </td>

                            <td class="px-[12px] py-[13px]">
                                <span
                                    class="bg-[#EEF2EF] text-[#708077] px-[8px] py-[4px] rounded-full text-[6px] font-bold inline-flex items-center gap-1">
                                    <span class="w-[4px] h-[4px] rounded-full bg-[#8B9B90]"></span>
                                    Berikutnya
                                </span>
                            </td>

                        </tr>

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


                <select id="chartPeriod" onchange="changeChart()"
                    class="border border-[#E7EDE8] rounded-lg px-[7px] py-[6px] text-[6px] text-[#607568] bg-white outline-none cursor-pointer">

                    <option value="week">Minggu ini</option>
                    <option value="month">Bulan ini</option>

                </select>

            </div>


            <!-- CHART BARS -->
            <div id="chartBars"
                class="flex items-end justify-around h-[145px] mt-[10px] px-[2px] border-b border-[#F0F3F1]">

                <!-- SENIN -->
                <div class="flex flex-col items-center justify-end h-full gap-[6px]">

                    <div class="chart-bar" style="height:69px"></div>

                    <span class="text-[6px] text-[#87968C] mb-[-15px]">
                        Sen
                    </span>

                </div>


                <!-- SELASA -->
                <div class="flex flex-col items-center justify-end h-full gap-[6px]">

                    <div class="chart-bar" style="height:83px"></div>

                    <span class="text-[6px] text-[#87968C] mb-[-15px]">
                        Sel
                    </span>

                </div>


                <!-- RABU -->
                <div class="flex flex-col items-center justify-end h-full gap-[6px]">

                    <div class="chart-bar" style="height:75px"></div>

                    <span class="text-[6px] text-[#87968C] mb-[-15px]">
                        Rab
                    </span>

                </div>


                <!-- KAMIS -->
                <div class="flex flex-col items-center justify-end h-full gap-[6px]">

                    <div class="chart-bar" style="height:89px"></div>

                    <span class="text-[6px] text-[#87968C] mb-[-15px]">
                        Kam
                    </span>

                </div>


                <!-- JUMAT -->
                <div class="flex flex-col items-center justify-end h-full gap-[6px]">

                    <div class="chart-bar" style="height:81px"></div>

                    <span class="text-[6px] text-[#87968C] mb-[-15px]">
                        Jum
                    </span>

                </div>


                <!-- SABTU -->
                <div class="flex flex-col items-center justify-end h-full gap-[6px]">

                    <div class="chart-bar highlight" style="height:94px"></div>

                    <span class="text-[6px] text-[#87968C] mb-[-15px]">
                        Sab
                    </span>

                </div>


                <!-- MINGGU -->
                <div class="flex flex-col items-center justify-end h-full gap-[6px]">

                    <div class="chart-bar" style="height:87px"></div>

                    <span class="text-[6px] text-[#87968C] mb-[-15px]">
                        Min
                    </span>

                </div>

            </div>


            <!-- ATTENDANCE SUMMARY -->
            <div class="bg-[#F1F6F2] rounded-[11px] px-[10px] py-[11px] mt-[28px]">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-[6px] text-[#8B9B90]">
                            Rata-rata kehadiran
                        </p>

                        <h2 id="averageAttendance" class="text-[14px] font-extrabold text-[#416A4D] mt-[4px]">
                            91.4%
                        </h2>

                    </div>


                    <span
                        class="bg-white border border-[#E3EBE5] rounded-lg px-[9px] py-[6px] text-[6px] font-bold text-[#4C8A5E] shadow-sm">
                        ↑ +3.2%
                    </span>

                </div>

            </div>

        </div>

    </section>

</div>
@endsection