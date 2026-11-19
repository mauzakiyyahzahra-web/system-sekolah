

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - SMP Harapan Bangsa</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        inter: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        school: {
                            green: '#4B7D5C',
                            dark: '#315D43',
                            light: '#F3F7F5',
                            text: '#243B2F',
                            gold: '#E9AC38',
                        }
                    }
                }
            }
        }

    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .sidebar {
            transition: width 0.3s ease;
        }

        .nav-link {
            transition: all 0.2s ease;
        }

        .nav-link.active {
            background: #4B7D5C;
            color: white;
            box-shadow: 0 4px 10px rgba(75, 125, 92, 0.18);
        }

        .nav-link:not(.active):hover {
            background: #EDF3EF;
            color: #315D43;
        }

        .schedule-row:last-child {
            border-bottom: none;
        }

        @media (max-width: 700px) {
            .dashboard-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100% !important;
                height: auto !important;
                position: relative !important;
            }

            .sidebar-menu {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .sidebar-bottom {
                display: none;
            }

            .main-content {
                width: 100% !important;
            }

            .header-search {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr !important;
            }
        }

    </style>
    <style>
        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
        }

        body {
            padding: 0 !important;
        }

        .main-layout,
        .dashboard-layout,
        .dashboard,
        .min-h-screen>.mx-auto {
            width: 100%;
            max-width: none;
            min-height: 100vh;
            height: auto;
            border-radius: 0;
        }

        .main-layout {
            height: 100vh;
            min-height: 100vh;
        }

    </style>
    <style id="shared-sidebar-theme">
        aside {
            box-sizing: border-box !important;
            background-color: #ffffff !important;
            color: #304438 !important;
            border-color: #e5ece7 !important;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif !important;
            font-size: 13px !important;
        }

        aside>div:first-child {
            min-height: 64px !important;
            padding: 12px 16px !important;
            display: flex;
            align-items: center;
            gap: 10px !important;
            border-bottom: 1px solid #e9eeeb !important;
        }

        aside>div:first-child h1,
        aside>div:first-child h2 {
            color: #294333 !important;
            font-size: 14px !important;
            line-height: 1.2 !important;
            font-weight: 800 !important;
        }

        aside>div:first-child p {
            color: #829187 !important;
            font-size: 9px !important;
            line-height: 1.35 !important;
            letter-spacing: 1px !important;
        }

        aside nav {
            gap: 4px !important;
        }

        aside nav>* {
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }

        aside nav a {
            min-height: 38px !important;
            padding: 9px 12px !important;
            border-radius: 8px !important;
            color: #64756a !important;
            background: transparent !important;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif !important;
            font-size: 12px !important;
            line-height: 1.25 !important;
            font-weight: 500 !important;
            text-decoration: none !important;
            box-shadow: none !important;
            transition: background-color .18s ease, color .18s ease !important;
        }

        aside nav a:hover {
            background: #f0f5f1 !important;
            color: #315d43 !important;
        }

        aside nav a.active,
        aside nav a[aria-current="page"] {
            background: #4b7d5c !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 3px 9px rgba(75, 125, 92, .16) !important;
        }

        aside nav a svg {
            width: 16px !important;
            height: 16px !important;
            flex: 0 0 16px !important;
        }

        aside a,
        aside button {
            font-family: Inter, ui-sans-serif, system-ui, sans-serif !important;
        }

        aside>div:last-child a,
        aside>div:last-child button {
            font-size: 12px !important;
            line-height: 1.3 !important;
        }

        @media (max-width: 700px) {
            .min-h-screen>.mx-auto>aside nav a {
                min-height: 38px !important;
            }
        }

    </style>
    <style id="sidebar-shared">
        aside {
            box-sizing: border-box !important;
            background: #fff !important;
            color: #304438 !important;
            border-color: #e5ece7 !important;
            font-family: Inter, Arial, sans-serif !important;
        }

        aside nav {
            gap: 4px !important;
        }

        aside nav a {
            min-height: 38px !important;
            padding: 9px 12px !important;
            border-radius: 8px !important;
            color: #64756a !important;
            background: transparent !important;
            font: 500 12px/1.25 Inter, Arial, sans-serif !important;
            text-decoration: none !important;
            box-shadow: none !important;
        }

        aside nav a:hover {
            background: #f0f5f1 !important;
            color: #315d43 !important;
        }

        aside nav a.active,
        aside nav a[aria-current="page"] {
            background: #4b7d5c !important;
            color: #fff !important;
            font-weight: 700 !important;
            box-shadow: 0 3px 9px rgba(75, 125, 92, .16) !important;
        }

        aside nav a svg {
            width: 16px !important;
            height: 16px !important;
            flex: 0 0 16px !important;
        }

        aside a,
        aside button {
            font-family: Inter, Arial, sans-serif !important;
        }

        aside>div:last-child a,
        aside>div:last-child button {
            font-size: 12px !important;
            line-height: 1.3 !important;
        }

    </style>


</head>

<body class="bg-[#252525] min-h-screen p-[9px] font-inter text-school-text">

    <!-- ====================================== -->
    <!-- DASHBOARD CONTAINER -->
    <!-- ====================================== -->

    <div class="dashboard-layout flex w-full min-h-[calc(100vh-18px)] bg-school-light overflow-hidden rounded-sm">


        <!-- ====================================== -->
        <!-- SIDEBAR -->
        <!-- ====================================== -->

        <aside id="sidebar"
            class="sidebar w-[220px] shrink-0 bg-white border-r border-[#E9EEEB] flex flex-col min-h-[calc(100vh-18px)]">

            <!-- LOGO -->
            <div class="h-[55px] px-4 flex items-center gap-2 border-b border-[#F0F3F1] shrink-0">

                <div class="w-[24px] h-[28px] rounded-[9px] bg-school-green flex items-center justify-center shrink-0">

                    <svg viewBox="0 0 24 24" class="w-[15px] h-[15px]" fill="white">
                        <path d="M2 9.5L12 4L22 9.5L12 15L2 9.5Z" />
                        <path d="M6 12V17C9 20 15 20 18 17V12L12 15.5L6 12Z" />
                    </svg>

                </div>

                <div class="min-w-0">
                    <h1 class="text-[9px] font-extrabold leading-tight text-[#294333]">
                        SMP Harapan
                        <br>
                        Bangsa
                    </h1>

                    <p class="text-[5px] tracking-[1px] text-gray-500 mt-[2px]">
                        SISTEM INFORMASI
                        <br>
                        AKADEMIK
                    </p>
                </div>

            </div>


            <!-- SIDEBAR MENU -->
            <div class="px-[9px] pt-4 flex-1">

                <p class="text-[6px] font-bold text-gray-400 tracking-[1px] px-2 mb-3">
                    MENU UTAMA
                </p>

                <nav class="sidebar-menu flex flex-col gap-[5px]">

                    <!-- BERANDA -->
                    <a href="DashbordGuru.html?role=guru"
                        class="active nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] font-semibold"><svg
                            class="w-[12px] h-[12px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <rect x="3" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="3" width="7" height="7" rx="1" />
                            <rect x="3" y="14" width="7" height="7" rx="1" />
                            <rect x="14" y="14" width="7" height="7" rx="1" />
                        </svg>

                        Beranda
                    </a>


                    <!-- JADWAL SAYA -->
                    <a href="JadwalSayaGuru.html?role=guru"
                        class="nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] text-[#64756A]"><svg
                            class="w-[12px] h-[12px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path d="M16 3V7M8 3V7M3 11H21" />
                        </svg>

                        Jadwal Saya
                    </a>


                    <!-- JADWAL PER KELAS -->
                    <a href="JdwlPrKlsGuru.html?role=guru"
                        class="nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] text-[#64756A]">

                        <svg class="w-[12px] h-[12px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M3 21H21M5 21V8L12 3L19 8V21" />
                            <path d="M9 21V14H15V21" />
                        </svg>

                        Jadwal per Kelas
                    </a>


                    <!-- KALENDER -->
                    <a href="kalenderGuru.html?role=guru"
                        class="nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] text-[#64756A]"><svg
                            class="w-[12px] h-[12px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path d="M16 3V7M8 3V7M3 11H21" />
                            <path d="M8 15H11" />
                        </svg>

                        Kalender Akademik
                    </a>


                    <!-- EDIT PROFIL -->
                    <a href="EditProfileGuru.html?role=guru"
                        class="nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] text-[#64756A]">

                        <svg class="w-[12px] h-[12px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 21V19C5 15.7 8.1 13 12 13C15.9 13 19 15.7 19 19V21" />
                        </svg>

                        Edit Profil
                    </a></nav>

            </div>


            <!-- SIDEBAR BOTTOM -->
            <div class="sidebar-bottom border-t border-[#F0F3F1] px-[14px] py-3 space-y-3 shrink-0">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                       class="flex items-center gap-2 text-[7px] text-[#9B625D] hover:text-red-600">
                         <svg class="w-[12px] h-[12px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <path d="M10 17L15 12L10 7" />
                        <path d="M15 12H3" />
                        <path d="M12 3H19C20.1 3 21 3.9 21 5V19C21 20.1 20.1 21 19 21H12" />
                    </svg> Keluar
                    </button>
                </form>


                <button onclick="toggleSidebar()"
                    class="flex items-center gap-2 text-[7px] text-[#829187] hover:text-school-green">

                    <svg id="sidebar-icon" class="w-[12px] h-[12px]" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.5">
                        <path d="M15 18L9 12L15 6" />
                    </svg>

                    Ciutkan sidebar
                </button>

            </div>

        </aside>


        <!-- ====================================== -->
        <!-- MAIN CONTENT -->
        <!-- ====================================== -->

        <main class="main-content flex-1 min-w-0 flex flex-col">


            <!-- ====================================== -->
            <!-- TOP HEADER -->
            <!-- ====================================== -->

            <header class="h-[55px] bg-white border-b border-[#E9EEEB] flex items-center justify-between px-5 shrink-0">

                <!-- PAGE TITLE -->
                <div>
                    <h2 class="text-[12px] font-extrabold text-[#294333]">
                        Beranda Guru
                    </h2>

                    <p class="text-[7px] text-gray-500 mt-1">
                        Ringkasan agenda mengajar Anda
                    </p>
                </div>


                <!-- HEADER RIGHT -->
                <div class="flex items-center gap-2">


                    <!-- SEARCH -->
                    <div
                        class="header-search flex items-center gap-2 bg-[#F8FAF9] border border-[#E9EFEB] rounded-lg px-2 h-[28px] w-[170px]">

                        <svg class="w-[10px] h-[10px] text-gray-400 shrink-0" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M16 16L21 21" />
                        </svg>

                        <input type="text" placeholder="Cari data, guru, kelas..."
                            class="bg-transparent text-[7px] w-full text-gray-600">

                        <span class="text-[6px] text-gray-400 border border-gray-200 rounded px-1">
                            K
                        </span>

                    </div>


                    <!-- NOTIFICATION -->
                    <button
                        class="relative w-[28px] h-[28px] rounded-lg border border-[#EDF0EE] bg-white flex items-center justify-center">

                        <svg class="w-[13px] h-[13px] text-[#64756A]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5">
                            <path d="M18 8A6 6 0 006 8C6 15 3 15 3 17H21C21 15 18 15 18 8Z" />
                            <path d="M10 21H14" />
                        </svg>

                        <span class="absolute top-[4px] right-[5px] w-[4px] h-[4px] rounded-full bg-school-gold"></span>

                    </button>


                    <!-- PROFILE -->
                    <div class="flex items-center gap-2 ml-1">

                        <div
                            class="w-[25px] h-[25px] rounded-lg bg-[#DFEBE3] flex items-center justify-center text-[8px] font-bold text-school-green">
                            SN
                        </div>

                        <div class="hidden sm:block">
                            <p class="text-[7px] font-bold text-[#334A3B]">
                                Siti Nurhaliza
                            </p>

                            <p class="text-[6px] text-gray-500">
                                Guru
                            </p>
                        </div>

                        <svg class="w-[9px] h-[9px] text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M6 9L12 15L18 9" />
                        </svg>

                    </div>

                </div>

            </header>


            <!-- ====================================== -->
            <!-- DASHBOARD CONTENT -->
            <!-- ====================================== -->

            @yield('content')

        </main>

    </div>


    <!-- ====================================== -->
    <!-- JAVASCRIPT -->
    <!-- ====================================== -->

    <script>
        // Toggle Sidebar
        function toggleSidebar() {

            const sidebar = document.getElementById('sidebar');
            const icon = document.getElementById('sidebar-icon');

            if (sidebar.classList.contains('w-[220px]')) {

                sidebar.classList.remove('w-[220px]');
                sidebar.classList.add('w-[65px]');

                icon.style.transform = 'rotate(180deg)';

            } else {

                sidebar.classList.remove('w-[65px]');
                sidebar.classList.add('w-[220px]');

                icon.style.transform = 'rotate(0deg)';

            }

        }


        // Active Sidebar Menu
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {

            link.addEventListener('click', function (event) {


                navLinks.forEach(item => {
                    item.classList.remove('active');
                });

                this.classList.add('active');

            });

        });

    </script>

</body>

</html>