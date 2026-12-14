<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ request()->routeIs('admin.kalender.*', 'guru.kalender.*') ? 'Kalender Akademik' : (request()->routeIs('admin.kelas.*') ? 'Data Kelas' : (request()->routeIs('admin.jadwal.*') ? 'Kelola Jadwal' : (request()->routeIs('admin.*') ? (request()->routeIs('admin.guru.*') ? 'Direktori Guru' : (request()->routeIs('admin.laporan.*') ? 'Laporan Absensi' : 'Dashboard Admin')) : 'Dashboard Guru'))) }} - SMP Harapan Bangsa</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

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
       
        @import url('https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Fredoka", sans-serif;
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


    <style id="admin-sidebar-reference">
        .admin-layout #sidebar { width: 300px !important; }
        .admin-layout #sidebar > div:first-child { height: 102px !important; min-height: 102px !important; padding: 18px 30px !important; gap: 14px !important; }
        .admin-layout #sidebar > div:first-child > div:first-child { width: 44px !important; height: 56px !important; border-radius: 17px !important; box-shadow: 0 8px 18px rgba(49, 93, 67, .16); }
        .admin-layout #sidebar > div:first-child > div:first-child svg { width: 25px !important; height: 25px !important; }
        .admin-layout #sidebar > div:first-child h1 { font-size: 19px !important; line-height: 1.18 !important; }
        .admin-layout #sidebar > div:first-child p { font-size: 12px !important; line-height: 1.4 !important; letter-spacing: 2px !important; }
        .admin-layout #sidebar > div:nth-child(2) { padding: 30px 16px 16px !important; }
        .admin-layout #sidebar > div:nth-child(2) > p:first-child { margin: 0 0 24px !important; padding: 0 14px !important; font-size: 12px !important; letter-spacing: 2px !important; }
        .admin-layout #sidebar nav { gap: 8px !important; }
        .admin-layout #sidebar nav a { min-height: 55px !important; padding: 14px 16px !important; gap: 16px !important; border-radius: 16px !important; font-size: 15px !important; }
        .admin-layout #sidebar nav a svg { width: 20px !important; height: 20px !important; flex-basis: 20px !important; }
        @media (max-width: 700px) {
            .admin-layout #sidebar { width: 100% !important; }
            .admin-layout #sidebar > div:first-child { height: 78px !important; min-height: 78px !important; padding: 12px 16px !important; }
            .admin-layout #sidebar > div:first-child > div:first-child { width: 38px !important; height: 46px !important; }
            .admin-layout #sidebar > div:first-child h1 { font-size: 16px !important; }
            .admin-layout #sidebar > div:first-child p { font-size: 9px !important; }
            .admin-layout #sidebar > div:nth-child(2) { padding: 16px 12px !important; }
            .admin-layout #sidebar > div:nth-child(2) > p:first-child { margin-bottom: 10px !important; }
            .admin-layout #sidebar nav a { min-height: 42px !important; padding: 10px 12px !important; font-size: 13px !important; }
        }
    </style>

    <style id="guru-shell-reference">
        .guru-layout #sidebar { width: 220px !important; }
        .guru-layout #sidebar > div:first-child { min-height: 70px !important; }
        .guru-layout #sidebar > div:first-child > div:first-child { width: 32px !important; height: 38px !important; }
        .guru-layout #sidebar > div:first-child > div:first-child svg { width: 20px !important; height: 20px !important; }
        .guru-layout main > header { height: 70px !important; padding-left: 28px !important; padding-right: 28px !important; }
        .guru-layout main > header h2 { font-size: 15px !important; }
        .guru-layout main > header p { font-size: 10px !important; }
        .guru-layout .header-search { width: 218px !important; height: 36px !important; padding-left: 12px !important; padding-right: 12px !important; }
        .guru-layout .header-search input { font-size: 10px !important; }
        .guru-layout .header-search span { font-size: 8px !important; }
        .guru-layout #notificationButton { width: 36px !important; height: 36px !important; border-radius: 12px !important; }
        .guru-layout #notificationButton svg { width: 16px !important; height: 16px !important; }
        .guru-layout main > header .ml-1 > div:first-child { width: 32px !important; height: 32px !important; font-size: 10px !important; }
        .guru-layout main > header .ml-1 p:first-child { font-size: 10px !important; }
        .guru-layout main > header .ml-1 p:last-child { font-size: 8px !important; }
    </style>
    <style id="guru-calendar-compact-reference">
        @media (max-width: 700px) {
            body.guru-calendar-layout { padding: 3px !important; }
            .guru-calendar-layout .dashboard-layout { flex-direction: row !important; height: calc(100vh - 6px) !important; min-height: calc(100vh - 6px) !important; }
            .guru-calendar-layout #sidebar { width: 118px !important; height: 100% !important; min-height: 100% !important; flex: 0 0 118px !important; position: relative !important; }
            .guru-calendar-layout #sidebar > div:first-child { min-height: 45px !important; height: 45px !important; padding: 5px 8px !important; gap: 5px !important; }
            .guru-calendar-layout #sidebar > div:first-child > div:first-child { width: 22px !important; height: 26px !important; border-radius: 7px !important; }
            .guru-calendar-layout #sidebar > div:first-child > div:first-child svg { width: 13px !important; height: 13px !important; }
            .guru-calendar-layout #sidebar > div:first-child h1 { font-size: 7px !important; }
            .guru-calendar-layout #sidebar > div:first-child p { font-size: 4px !important; letter-spacing: .5px !important; }
            .guru-calendar-layout #sidebar > div:nth-child(2) { padding: 8px 5px !important; }
            .guru-calendar-layout #sidebar > div:nth-child(2) > p:first-child { margin: 0 0 8px !important; padding: 0 4px !important; font-size: 5px !important; letter-spacing: .7px !important; }
            .guru-calendar-layout #sidebar nav { flex-direction: column !important; flex-wrap: nowrap !important; gap: 3px !important; }
            .guru-calendar-layout #sidebar nav a { min-height: 21px !important; padding: 5px 6px !important; gap: 5px !important; border-radius: 6px !important; font-size: 6px !important; }
            .guru-calendar-layout #sidebar nav a svg { width: 9px !important; height: 9px !important; flex-basis: 9px !important; }
            .guru-calendar-layout #sidebar > div:last-child { padding: 6px !important; }
            .guru-calendar-layout #sidebar > div:last-child a,
            .guru-calendar-layout #sidebar > div:last-child button { font-size: 6px !important; }
            .guru-calendar-layout main.main-content { width: calc(100% - 118px) !important; min-width: 0 !important; }
            .guru-calendar-layout main > header { height: 39px !important; padding: 3px 7px !important; }
            .guru-calendar-layout main > header h2 { font-size: 8px !important; }
            .guru-calendar-layout main > header p { font-size: 5px !important; }
            .guru-calendar-layout .header-search { display: none !important; }
            .guru-calendar-layout #notificationButton { width: 21px !important; height: 21px !important; }
            .guru-calendar-layout main > header .ml-1 > div:first-child { width: 19px !important; height: 19px !important; font-size: 6px !important; }
            .guru-calendar-layout main > header .ml-1 p:first-child { font-size: 5px !important; }
            .guru-calendar-layout main > header .ml-1 p:last-child { font-size: 4px !important; }
        }
        .months-grid { grid-template-columns: repeat(1, minmax(0, 1fr)); }
        @media (min-width: 420px) {
            .months-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
    </style>
    <style id="dashboard-readability">
        body.admin-layout,
        body.guru-layout {
            padding: 0 !important;
            background: #f3f7f5 !important;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif !important;
            color: #243b2f;
        }

        .admin-layout .dashboard-layout,
        .guru-layout .dashboard-layout {
            min-height: 100vh !important;
            border-radius: 0 !important;
        }

        .admin-layout #sidebar { width: 280px !important; }
        .guru-layout #sidebar { width: 250px !important; }

        .admin-layout #sidebar > div:first-child,
        .guru-layout #sidebar > div:first-child {
            min-height: 88px !important;
            padding: 16px 22px !important;
            gap: 12px !important;
        }

        .admin-layout #sidebar > div:first-child h1,
        .guru-layout #sidebar > div:first-child h1 {
            font-size: 17px !important;
            line-height: 1.2 !important;
        }

        .admin-layout #sidebar > div:first-child p,
        .guru-layout #sidebar > div:first-child p {
            font-size: 10px !important;
            line-height: 1.4 !important;
            letter-spacing: 1.4px !important;
        }

        .admin-layout #sidebar > div:nth-child(2),
        .guru-layout #sidebar > div:nth-child(2) {
            padding: 22px 14px 16px !important;
        }

        .admin-layout #sidebar > div:nth-child(2) > p:first-child,
        .guru-layout #sidebar > div:nth-child(2) > p:first-child {
            font-size: 11px !important;
            margin-bottom: 16px !important;
        }

        .admin-layout #sidebar nav a,
        .guru-layout #sidebar nav a {
            min-height: 46px !important;
            padding: 11px 13px !important;
            gap: 12px !important;
            border-radius: 11px !important;
            font-size: 14px !important;
        }

        .admin-layout #sidebar nav a svg,
        .guru-layout #sidebar nav a svg {
            width: 18px !important;
            height: 18px !important;
            flex-basis: 18px !important;
        }

        .admin-layout main.main-content > header,
        .guru-layout main.main-content > header {
            height: 76px !important;
            min-height: 76px !important;
            padding: 0 28px !important;
        }

        .admin-layout main.main-content > header h2,
        .guru-layout main.main-content > header h2 {
            font-size: 18px !important;
            line-height: 1.3 !important;
        }

        .admin-layout main.main-content > header p,
        .guru-layout main.main-content > header p {
            font-size: 12px !important;
            line-height: 1.4 !important;
        }

        .admin-layout .header-search,
        .guru-layout .header-search {
            width: 250px !important;
            height: 40px !important;
            padding: 0 12px !important;
        }

        .admin-layout .header-search input,
        .guru-layout .header-search input { font-size: 13px !important; }
        .admin-layout .header-search span,
        .guru-layout .header-search span { font-size: 10px !important; }
        .admin-layout #notificationButton,
        .guru-layout #notificationButton { width: 40px !important; height: 40px !important; }
        .admin-layout #notificationButton svg,
        .guru-layout #notificationButton svg { width: 18px !important; height: 18px !important; }
        .admin-layout main.main-content > header .ml-1 > div:first-child,
        .guru-layout main.main-content > header .ml-1 > div:first-child { width: 36px !important; height: 36px !important; font-size: 12px !important; }
        .admin-layout main.main-content > header .ml-1 p:first-child,
        .guru-layout main.main-content > header .ml-1 p:first-child { font-size: 12px !important; }
        .admin-layout main.main-content > header .ml-1 p:last-child,
        .guru-layout main.main-content > header .ml-1 p:last-child { font-size: 10px !important; }

        .admin-layout main.main-content > .main-content { padding: 28px !important; }
        .admin-layout main.main-content > .main-content > div:first-child h1 { font-size: 25px !important; }
        .admin-layout main.main-content > .main-content > div:first-child p { font-size: 13px !important; }
        .admin-layout main.main-content > .main-content > div:first-child a { font-size: 13px !important; }
        .admin-layout .stats-grid > .dashboard-card { padding: 18px !important; min-height: 150px !important; }
        .admin-layout .stats-grid > .dashboard-card > p { font-size: 13px !important; }
        .admin-layout .stats-grid > .dashboard-card > h2 { font-size: 26px !important; }
        .admin-layout .stats-grid > .dashboard-card > p:last-child { font-size: 12px !important; }
        .admin-layout .main-grid { gap: 16px !important; }
        .admin-layout .dashboard-card h3 { font-size: 14px !important; }
        .admin-layout .dashboard-card p { font-size: 12px !important; }
        .admin-layout .schedule-table thead tr { font-size: 11px !important; }
        .admin-layout .schedule-table tbody { font-size: 13px !important; }
        .admin-layout .schedule-table td span { font-size: 11px !important; }
        .admin-layout #chartBars { height: 170px !important; }
        .admin-layout #averageAttendance { font-size: 20px !important; }

        .guru-layout main.main-content > div.flex-1 { padding: 28px !important; }
        .guru-layout main.main-content > div.flex-1 > section:first-child { padding: 26px !important; min-height: 190px !important; margin-bottom: 20px !important; }
        .guru-layout main.main-content > div.flex-1 > section:first-child p { font-size: 13px !important; }
        .guru-layout main.main-content > div.flex-1 > section:first-child h1 { font-size: 25px !important; }
        .guru-layout main.main-content > div.flex-1 > section:first-child a { font-size: 13px !important; padding: 11px 16px !important; }
        .guru-layout main.main-content > div.flex-1 > section[aria-label="Halaman Guru"] { gap: 16px !important; margin-bottom: 20px !important; }
        .guru-layout main.main-content > div.flex-1 > section[aria-label="Halaman Guru"] a { min-height: 86px; padding: 18px !important; }
        .guru-layout main.main-content > div.flex-1 > section[aria-label="Halaman Guru"] a span span:first-child { font-size: 15px !important; }
        .guru-layout main.main-content > div.flex-1 > section[aria-label="Halaman Guru"] a span span:last-child { font-size: 12px !important; }
        .guru-layout .stats-grid { gap: 16px !important; margin-bottom: 20px !important; }
        .guru-layout .stats-grid > div { padding: 16px !important; }
        .guru-layout .stats-grid h3 { font-size: 22px !important; }
        .guru-layout .stats-grid p { font-size: 12px !important; }
        .guru-layout #agenda h2 { font-size: 15px !important; }
        .guru-layout #agenda p,
        .guru-layout #agenda a,
        .guru-layout #agenda h3,
        .guru-layout #agenda span { font-size: 12px !important; }
        .guru-layout #agenda > div { padding: 15px 18px !important; }

        @media (max-width: 700px) {
            .admin-layout #sidebar,
            .guru-layout #sidebar { width: 100% !important; }
            .admin-layout main.main-content > header,
            .guru-layout main.main-content > header { height: 68px !important; min-height: 68px !important; padding: 0 16px !important; }
            .admin-layout main.main-content > .main-content,
            .guru-layout main.main-content > div.flex-1 { padding: 18px !important; }
            .admin-layout .main-grid { grid-template-columns: 1fr !important; }
            .admin-layout .stats-grid,
            .guru-layout .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
            .guru-layout main.main-content > div.flex-1 > section:first-child h1,
            .admin-layout main.main-content > .main-content > div:first-child h1 { font-size: 22px !important; }
            .admin-layout .header-search,
            .guru-layout .header-search { display: none !important; }
        }
    </style>
</head>

<body class="bg-[#252525] min-h-screen p-[9px] font-inter text-school-text {{ request()->routeIs('guru.*') ? 'guru-layout' : (request()->routeIs('admin.*') ? 'admin-layout' : '') }} {{ request()->routeIs('guru.kalender.*', 'admin.kalender.*') ? 'guru-calendar-layout' : '' }}">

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

                @if (request()->routeIs('admin.*'))
                <nav class="sidebar-menu flex flex-col gap-[5px]">
                    <a href="{{ route('admin.beranda') }}" class="nav-link flex items-center gap-2 rounded-lg px-2 py-[9px] text-[8px] {{ request()->routeIs('admin.beranda') ? 'active font-semibold' : 'text-[#64756A]' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="7" rx="1" /><rect x="3" y="14" width="7" height="7" rx="1" /><rect x="14" y="14" width="7" height="7" rx="1" /></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.guru.daftar') }}" class="nav-link flex items-center gap-2 rounded-lg px-2 py-[9px] text-[8px] {{ request()->routeIs('admin.guru.*') ? 'active font-semibold' : 'text-[#64756A]' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="9" cy="8" r="4" /><path d="M2 21v-2c0-3.3 3.1-6 7-6s7 2.7 7 6v2M17 5.5a4 4 0 010 7.5M19 14c2 1 3 2.5 3 5v2" /></svg>
                        Data Guru
                    </a>
                    <a href="{{ route('admin.kelas.daftar') }}" class="nav-link flex items-center gap-2 rounded-lg px-2 py-[9px] text-[8px] {{ request()->routeIs('admin.kelas.*') ? 'active font-semibold' : 'text-[#64756A]' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-7h6v7" /></svg>
                        Data Kelas
                    </a>
                    <a href="{{ route('admin.jadwal.daftar') }}" class="nav-link flex items-center gap-2 rounded-lg px-2 py-[9px] text-[8px] {{ request()->routeIs('admin.jadwal.*') ? 'active font-semibold' : 'text-[#64756A]' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 11h18" /></svg>
                        Kelola Jadwal
                    </a>
                    <a href="{{ route('admin.kalender.daftar') }}" class="nav-link flex items-center gap-2 rounded-lg px-2 py-[9px] text-[8px] {{ request()->routeIs('admin.kalender.*') ? 'active font-semibold' : 'text-[#64756A]' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 11h18" /></svg>
                        Kalender Akademik
                    </a>
                    <a href="{{ route('admin.laporan.absensi.daftar') }}" class="nav-link flex items-center gap-2 rounded-lg px-2 py-[9px] text-[8px] {{ request()->routeIs('admin.laporan.*') ? 'active font-semibold' : 'text-[#64756A]' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V9m6 10V5m6 14v-7m4 7H2" /></svg>
                        Laporan Absensi
                    </a>
                </nav>@else
                <nav class="sidebar-menu flex flex-col gap-[5px]">

                    <!-- BERANDA -->
                    <a href="{{ route('guru.beranda') }}"
                        class="nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] {{ request()->routeIs('guru.beranda') ? 'active font-semibold' : 'text-[#64756A]' }}"><svg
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
                    <a href="{{ route('guru.jadwal-saya.daftar') }}"
                        class="nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] {{ request()->routeIs('guru.jadwal-saya.*') ? 'active font-semibold' : 'text-[#64756A]' }}"><svg
                            class="w-[12px] h-[12px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path d="M16 3V7M8 3V7M3 11H21" />
                        </svg>

                       Jadwal Saya
                    </a>


                    <!-- JADWAL PER KELAS -->
                    <a href="{{ route('guru.jadwal-perkelas.daftar') }}"
                        class="nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] {{ request()->routeIs('guru.jadwal-perkelas.*') ? 'active font-semibold' : 'text-[#64756A]' }}">

                        <svg class="w-[12px] h-[12px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M3 21H21M5 21V8L12 3L19 8V21" />
                            <path d="M9 21V14H15V21" />
                        </svg>

                        Jadwal Perkelas
                    </a>


                    <!-- KALENDER -->
                    <a href="{{ route('guru.kalender.daftar') }}"
                        class="nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] {{ request()->routeIs('guru.kalender.*') ? 'active font-semibold' : 'text-[#64756A]' }}"><svg
                            class="w-[12px] h-[12px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path d="M16 3V7M8 3V7M3 11H21" />
                            <path d="M8 15H11" />
                        </svg>

                        Kalender Akademik
                    </a>


                    <!-- Surat pengajuan izin -->
                    <a href="{{ route('guru.izin.daftar') }}"
                        class="nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] {{ request()->routeIs('guru.izin.*') ? 'active font-semibold' : 'text-[#64756A]' }}">

                        <svg class="w-[12px] h-[12px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M3 21H21M5 21V8L12 3L19 8V21" />
                            <path d="M9 21V14H15V21" />
                        </svg>

                        Pengajuan Izin
                    </a>


                    <!-- EDIT PROFIL -->
                    <a href="{{ route('profil.ubah') }}"
                        class="nav-link flex items-center gap-2 px-2 py-[9px] rounded-lg text-[8px] {{ request()->routeIs('profil.ubah') ? 'active font-semibold' : 'text-[#64756A]' }}">

                        <svg class="w-[12px] h-[12px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 21V19C5 15.7 8.1 13 12 13C15.9 13 19 15.7 19 19V21" />
                        </svg>

                        Edit Profil
                    </a></nav>
                @endif

            </div>


            <!-- SIDEBAR BOTTOM -->
            <div class="sidebar-bottom border-t border-[#F0F3F1] px-[14px] py-3 space-y-3 shrink-0">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 text-[7px] text-[#9B625D] hover:text-red-600">
                        <svg class="w-[12px] h-[12px]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path d="M10 17L15 12L10 7" />
                            <path d="M15 12H3" />
                            <path d="M12 3H19C20.1 3 21 3.9 21 5V19C21 20.1 20.1 21 19 21H12" />
                        </svg> Keluar
                    </button>
                </form>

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
                        {{ request()->routeIs('admin.kelas.*') ? 'Data Kelas' : (request()->routeIs('admin.jadwal.*') ? 'Kelola Jadwal' : (request()->routeIs('admin.kalender.*', 'guru.kalender.*') ? 'Kalender Akademik' : (request()->routeIs('admin.*') ? (request()->routeIs('admin.guru.*') ? 'Direktori Guru' : (request()->routeIs('admin.laporan.*') ? 'Laporan Absensi' : 'Dashboard Admin')) : (request()->routeIs('profil.ubah') ? 'Edit Profil' : (request()->routeIs('guru.jadwal-saya.*') ? 'Jadwal Saya' : (request()->routeIs('guru.jadwal-perkelas.*') ? 'Jadwal per Kelas' : (request()->routeIs('guru.izin.*') ? 'Pengajuan Izin' : 'Beranda Guru'))))))) }}
                    </h2>

                    <p class="text-[7px] text-gray-500 mt-1">
                        {{ request()->routeIs('admin.kelas.*') ? 'Ringkasan kelas aktif, wali kelas, dan tingkat kehadiran siswa' : (request()->routeIs('admin.jadwal.*') ? 'Atur jadwal mengajar berdasarkan kelas, guru, dan waktu pelajaran' : (request()->routeIs('admin.kalender.*', 'guru.kalender.*') ? 'Lihat agenda akademik sekolah' : (request()->routeIs('admin.*') ? (request()->routeIs('admin.guru.*') ? 'Kelola profil, mata pelajaran, dan akses akun tenaga pengajar' : (request()->routeIs('admin.laporan.*') ? 'Analisis kehadiran dan rekap bulanan' : 'Kelola sistem informasi akademik sekolah')) : (request()->routeIs('profil.ubah') ? 'Perbarui informasi akun Anda' : (request()->routeIs('guru.jadwal-saya.*') ? 'Jadwal mengajar mingguan Anda' : (request()->routeIs('guru.jadwal-perkelas.*') ? 'Lihat agenda belajar setiap kelas' : (request()->routeIs('guru.izin.*') ? 'Ajukan dan pantau izin ketidakhadiran mengajar' : 'Ringkasan agenda mengajar Anda'))))))) }}
                    </p>
                </div>


                <!-- HEADER RIGHT -->
                <div class="flex items-center gap-2">


                    <!-- SEARCH -->
                    <form method="GET" action="{{ request()->routeIs('admin.*') ? route('admin.guru.daftar') : route('guru.jadwal-saya.daftar') }}">
                    <div
                        class="header-search flex items-center gap-2 bg-[#F8FAF9] border border-[#E9EFEB] rounded-lg px-2 h-[28px] w-[170px]">

                        <svg class="w-[10px] h-[10px] text-gray-400 shrink-0" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M16 16L21 21" />
                        </svg>

                        <input type="{{ request()->routeIs('guru.absensi.*') ? 'date' : 'search' }}" name="q" value="{{ request('q') }}" placeholder="{{ request()->routeIs('admin.*') ? 'Cari nama atau email guru' : 'Cari data, guru, kelas...' }}"
                            class="bg-transparent text-[7px] w-full text-gray-600">

                        <span class="text-[6px] text-gray-400 border border-gray-200 rounded px-1">
                            K
                        </span>

                    </div></form>


                    <!-- NOTIFICATION -->
                    <div class="relative">
                        <button id="notificationButton" type="button" aria-expanded="false" aria-controls="notificationPanel" aria-label="Buka notifikasi"
                            class="relative w-[28px] h-[28px] rounded-lg border border-[#EDF0EE] bg-white flex items-center justify-center">
                            <svg class="w-[13px] h-[13px] text-[#64756A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M18 8A6 6 0 006 8C6 15 3 15 3 17H21C21 15 18 15 18 8Z" />
                                <path d="M10 21H14" />
                            </svg>
                            @if ($unreadNotificationCount > 0)<span class="absolute -top-1 -right-1 min-w-4 rounded-full bg-school-gold px-1 text-center text-[9px] leading-4 text-white">{{ $unreadNotificationCount }}</span>@endif
                        </button>
                        <div id="notificationPanel" role="dialog" aria-label="Notifikasi" class="hidden absolute right-0 top-10 z-50 w-72 rounded-xl border border-[#E5ECE7] bg-white p-4 shadow-lg">
                            <div class="flex items-center justify-between"><h3 class="text-sm font-bold text-[#294333]">Notifikasi</h3>@if ($unreadNotificationCount > 0)<form method="POST" action="{{ route('notifikasi.dibaca') }}">@csrf<button class="text-xs text-green-700 underline">Tandai dibaca</button></form>@endif</div>
                            @forelse ($headerNotifications as $notification)
                                <form method="POST" action="{{ route('notifikasi.buka', $notification->id) }}" class="mt-3 border-t pt-2">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg p-2 text-left text-xs text-gray-700 transition hover:bg-[#f3f7f5]">
                                        <span class="flex items-center justify-between gap-2"><strong>{{ $notification->data['title'] ?? 'Notifikasi' }}</strong>@if (! $notification->read_at)<span class="h-2 w-2 shrink-0 rounded-full bg-[#4B7D5C]"></span>@endif</span>
                                        <span class="mt-1 block">{{ $notification->data['message'] ?? '' }}</span>
                                        <span class="mt-1 block text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                                    </button>
                                </form>
                            @empty
                                <p class="mt-2 text-xs text-gray-500">Belum ada notifikasi baru.</p>
                            @endforelse
                        </div>
                    </div>


                    <!-- PROFILE -->
                    @auth
                        <a href="{{ route('profil.ubah') }}" class="flex items-center gap-2 ml-1" aria-label="Edit profil">
                            @if (auth()->user()->profile_photo_path)
                                <img src="{{ asset('storage/'.auth()->user()->profile_photo_path) }}" alt="Foto profil" class="h-[25px] w-[25px] rounded-lg object-cover">
                            @else
                                <div class="w-[25px] h-[25px] rounded-lg bg-[#DFEBE3] flex items-center justify-center text-[8px] font-bold text-school-green">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                            @endif

                            <div class="hidden sm:block">
                                <p class="text-[7px] font-bold text-[#334A3B]">{{ auth()->user()->name }}</p>
                                <p class="text-[6px] text-gray-500">{{ request()->routeIs('admin.*') ? 'Administrator' : 'Guru' }}</p>
                            </div>

                            <svg class="w-[9px] h-[9px] text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M6 9L12 15L18 9" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="ml-1 rounded-lg bg-[#4B7D5C] px-3 py-2 text-[8px] font-semibold text-white">Masuk</a>
                    @endauth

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


        // Notification dropdown
        const notificationButton = document.getElementById('notificationButton');
        const notificationPanel = document.getElementById('notificationPanel');

        notificationButton?.addEventListener('click', () => {
            const isOpening = notificationPanel.classList.contains('hidden');
            notificationPanel.classList.toggle('hidden');
            notificationButton.setAttribute('aria-expanded', String(isOpening));
        });

        document.addEventListener('click', (event) => {
            if (!notificationButton?.contains(event.target) && !notificationPanel?.contains(event.target)) {
                notificationPanel?.classList.add('hidden');
                notificationButton?.setAttribute('aria-expanded', 'false');
            }
        });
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














