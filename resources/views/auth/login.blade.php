*ke login.blade.php :*
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SMP Harapan Bangsa - Login</title>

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
                            green: '#3F7252',
                            dark: '#28543C',
                            button: '#4B7D5C',
                            gold: '#E9AC38',
                            light: '#F3F7F5',
                            text: '#193A2B',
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

        input {
            outline: none;
        }

        .decoration {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        @media (max-width: 650px) {
            .main-layout {
                flex-direction: column;
                height: auto !important;
            }

            .left-panel,
            .right-panel {
                width: 100% !important;
            }

            .left-panel {
                min-height: 680px;
            }

            .right-panel {
                min-height: 600px;
            }

            .hero-content {
                top: 58%;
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
</head>

<body class="bg-[#252525] min-h-screen p-2 font-inter">

    <!-- MAIN CONTAINER -->
    <main class="main-layout flex w-full h-[calc(100vh-16px)] min-h-[650px] overflow-hidden border border-[#d7ded9]">

        <!-- ===================================== -->
        <!-- LEFT PANEL -->
        <!-- ===================================== -->

        <section class="left-panel relative w-[54%] bg-school-green text-white overflow-hidden">

            <!-- Background Circle -->
            <div class="decoration w-[250px] h-[250px] border-[28px] border-white/[0.035] -top-[80px] right-[-80px]">
            </div>

            <div class="decoration w-[250px] h-[250px] bg-[#A2A84B]/20 -bottom-[90px] -left-[50px]"></div>


            <!-- LOGO -->
            <div class="absolute top-[33px] left-[32px] z-10 flex items-center gap-2">

                <div class="w-[29px] h-[29px] border-2 border-white rounded-[9px] flex items-center justify-center">

                    <svg viewBox="0 0 24 24" class="w-[17px] h-[17px]" fill="white">
                        <path d="M2 9.5L12 4L22 9.5L12 15L2 9.5Z" />
                        <path d="M6 12V17C9 20 15 20 18 17V12L12 15.5L6 12Z" />
                    </svg>

                </div>

                <div>
                    <h2 class="text-[10px] font-bold tracking-tight">
                        SMP Harapan Bangsa
                    </h2>

                    <p class="text-[6px] tracking-[1px] text-white/80 mt-[2px]">
                        SISTEM INFORMASI AKADEMIK
                    </p>
                </div>

            </div>


            <!-- SCHOOL ILLUSTRATION -->
            <div class="absolute top-[28%] left-1/2 -translate-x-1/2 w-[70%] max-w-[330px]">

                <svg viewBox="0 0 340 210" class="w-full h-auto" xmlns="http://www.w3.org/2000/svg">

                    <!-- Shadow -->
                    <ellipse cx="170" cy="191" rx="145" ry="7" fill="#203D2D" opacity=".25" />

                    <!-- Left Bush -->
                    <path d="M28 190V149C28 137 37 128 48 128C59 128 68 137 68 149V190Z" fill="#28543C" />

                    <!-- Right Bush -->
                    <path d="M278 190V137C278 122 290 111 304 111C318 111 330 122 330 137V190Z" fill="#28543C" />

                    <!-- School Building -->
                    <rect x="61" y="68" width="224" height="122" fill="#F5F0D9" />

                    <!-- Roof -->
                    <path d="M47 68L170 15L293 68H47Z" fill="#E9AC38" />

                    <!-- Roof Edge -->
                    <path d="M61 62H279" stroke="#F5F0D9" stroke-width="5" stroke-linecap="round" />

                    <!-- School Logo -->
                    <circle cx="170" cy="91" r="13" fill="white" stroke="#4B805F" stroke-width="3" />

                    <!-- School Name -->
                    <text x="170" y="114" font-size="6" font-weight="bold" letter-spacing="1" text-anchor="middle"
                        fill="#467957">
                        HARAPAN BANGSA
                    </text>

                    <!-- Windows -->
                    <g fill="#BBD3C2" stroke="#477C5A" stroke-width="3">

                        <rect x="98" y="124" width="21" height="28" rx="1" />
                        <rect x="132" y="124" width="21" height="28" rx="1" />
                        <rect x="187" y="124" width="21" height="28" rx="1" />
                        <rect x="221" y="124" width="21" height="28" rx="1" />

                    </g>

                    <!-- Door -->
                    <rect x="148" y="133" width="40" height="57" rx="5" fill="#477A58" />

                    <!-- Door Handle -->
                    <circle cx="170" cy="155" r="3" fill="#E9AC38" />

                    <!-- Tree Trunk -->
                    <rect x="289" y="108" width="8" height="82" fill="#514C34" />

                    <!-- Tree Leaves -->
                    <circle cx="303" cy="95" r="26" fill="#80A98A" />

                    <!-- Ground -->
                    <path d="M28 190H330" stroke="#284D38" stroke-width="6" stroke-linecap="round" />

                </svg>

            </div>


            <!-- HERO TEXT -->
            <div class="hero-content absolute top-[57.5%] left-[9%] right-[8%] z-10">

                <p class="text-[#F4BB48] text-[8px] font-extrabold tracking-[2px] mb-3">
                    SELAMAT DATANG DI
                </p>

                <h1 class="text-[24px] leading-[1.25] font-extrabold tracking-tight mb-4">
                    Sistem Jadwal Mengajar
                    <br>
                    yang lebih teratur.
                </h1>

                <p class="text-[9px] leading-[1.9] text-white/85 max-w-[370px]">
                    Kelola jadwal, pantau aktivitas mengajar, dan tingkatkan
                    koordinasi sekolah dalam satu platform terpadu.
                </p>

            </div>


            <!-- FOOTER -->
            <div class="absolute bottom-[5%] left-[7%] text-[6px] text-white/70 z-10">
                � 2025 SMP Harapan Bangsa � Versi 2.1.0
            </div>

        </section>


        <!-- ===================================== -->
        <!-- RIGHT PANEL -->
        <!-- ===================================== -->

        <section class="right-panel relative w-[46%] bg-school-light flex items-center justify-center px-8">

            <div class="w-full max-w-[287px]">

                <!-- LOGIN HEADER -->
                <div class="mb-6">

                    <p class="text-[7px] text-[#387954] font-bold tracking-[2px] mb-3">
                        PORTAL AKADEMIK
                    </p>

                    <h1 class="text-[19px] font-extrabold text-school-text tracking-tight mb-2">
                        Masuk ke akun Anda
                    </h1>

                    <p class="text-[8px] text-gray-500">
                        Masukkan email sekolah yang telah terdaftar.
                    </p>

                </div>


                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <!-- EMAIL INPUT -->
                    <div class="mb-3">

                        <label class="block text-[7px] font-bold text-[#334A3B] mb-2">
                            Alamat Email
                        </label>

                        <div class="flex items-center h-[32px] bg-white border border-[#E4EBE6] rounded-lg px-2 gap-2">

                            <!-- Email Icon -->
                            <svg class="w-[12px] h-[12px] text-[#8A9B90] shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5">

                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="M3 7L12 13L21 7" />

                            </svg>

                            <input id="loginEmail" required autocomplete="username" type="email" name="email"
                                placeholder="nama@harapanbangsa.sch.id"
                                class="w-full text-[7px] text-gray-600 bg-transparent">

                        </div>

                        <p class="text-[6px] text-gray-500 mt-2">
                            Peran ditentukan otomatis dari alamat email sekolah Anda.
                        </p>

                    </div>
                    <!-- PASSWORD INPUT -->
                    <div class="mb-3">

                        <div class="flex justify-between items-center mb-2">

                            <label class="text-[7px] font-bold text-[#334A3B]">
                                Password
                            </label>

                            <a href="{{ route('password.request') }}" class="text-[7px] font-semibold text-[#3F8056]">
                                Lupa password?
                            </a>

                        </div>


                        <div class="flex items-center h-[32px] bg-white border border-[#E4EBE6] rounded-lg px-2 gap-2">

                            <!-- Lock Icon -->
                            <svg class="w-[12px] h-[12px] text-[#8A9B90] shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5">

                                <rect x="5" y="10" width="14" height="11" rx="2" />
                                <path d="M8 10V7A4 4 0 0116 7V10" />

                            </svg>


                            <input id="password" type="password" name="password"
                                class="w-full text-[9px] tracking-[2px] text-gray-700 bg-transparent">


                            <!-- Toggle Password -->
                            <button type="button" onclick="togglePassword()" class="shrink-0">

                                <svg class="w-[12px] h-[12px] text-[#829389]" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.5">

                                    <path d="M2 12S5.5 5 12 5S22 12 22 12S18.5 19 12 19S2 12 2 12Z" />
                                    <circle cx="12" cy="12" r="3" />

                                </svg>

                            </button>

                        </div>

                    </div>

                    <!-- REMEMBER ME -->
                    <div class="flex items-center gap-2 mb-4">

                        <input type="checkbox" id="remember" checked
                            class="w-[9px] h-[9px] accent-[#4B805F] cursor-pointer">

                        <label for="remember" class="text-[7px] text-gray-500 cursor-pointer">

                            Ingat saya di perangkat ini

                        </label>

                    </div>


                    <!-- LOGIN BUTTON -->
                    <button type="submit" onclick="loginUser()"
                        class="w-full h-[32px] bg-school-button hover:bg-school-dark text-white rounded-lg text-[8px] font-bold shadow-md transition duration-200 flex items-center justify-center gap-2">

                        Masuk ke Dashboard

                        <span class="text-[13px] font-normal">�</span>

                    </button>
                </form>

                <!-- SECURITY INFORMATION -->
                <div class="mt-5 bg-[#EAF1ED] rounded-lg h-[27px] flex items-center justify-center gap-2">

                    <svg class="w-[9px] h-[9px] text-[#718B7A]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">

                        <rect x="5" y="10" width="14" height="11" rx="2" />
                        <path d="M8 10V7A4 4 0 0116 7V10" />

                    </svg>

                    <p class="text-[6px] text-[#74877B]">
                        Akses aman dan terenkripsi oleh sistem sekolah
                    </p>

                </div>

            </div>

        </section>

    </main>
</body>

</html>
