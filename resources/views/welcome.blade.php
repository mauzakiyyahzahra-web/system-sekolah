<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMP Harapan Bangsa — Sistem Informasi Akademik</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        sage: {
                            DEFAULT: '#486851',
                            dark: '#38523f',
                            light: '#5a7d64',
                            soft: '#eef3ef',
                        },
                        mustard: {
                            DEFAULT: '#e2a84b',
                            dark: '#c99138',
                        },
                        cream: {
                            DEFAULT: '#f6f1dd',
                            dark: '#e8e1c5',
                        },
                        surface: '#f8faf9',
                        ink: {
                            DEFAULT: '#1e2923',
                            muted: '#5c6b62',
                        }
                    }
                }
            }
        }

    </script>
</head>

<body
    class="bg-surface text-ink font-sans antialiased selection:bg-sage selection:text-white flex flex-col min-h-screen overflow-x-hidden">

    <!-- Navbar Minimalis -->
    <header class="w-full bg-surface/90 backdrop-blur-md border-b border-gray-200/70 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand / Logo Sekolah -->
            <a href="#" class="flex items-center gap-3.5 group focus:outline-none">
                <div
                    class="w-11 h-11 rounded-xl bg-sage flex items-center justify-center text-white shadow-sm group-hover:bg-sage-dark transition-colors">
                    <!-- Ikon Toga / Topi Wisuda -->
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z" />
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-base sm:text-lg tracking-tight text-ink leading-tight">
                        SMP Harapan Bangsa
                    </span>
                    <span
                        class="text-[10px] sm:text-[11px] font-semibold tracking-[0.14em] text-ink-muted uppercase mt-0.5">
                        SISTEM INFORMASI AKADEMIK
                    </span>
                </div>
            </a>

            <!-- Tombol Masuk di Kanan Atas -->
            <div>

                @auth
                <a href="{{ auth()->user()->isGuru() ? route('guru.beranda') : route('admin.beranda') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-espresso hover:bg-espresso-dark active:scale-[0.99] text-white font-semibold px-7 py-3.5 rounded-xl shadow-sm hover:shadow transition-all duration-200 cursor-pointer"
                    style="border: 1px solid green">
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                        <span style="color: black">Dashboard -></span>
                    </div>
                </a>
                @else
                <!-- Tombol Aksi (CTA) -->
                <a href="{{ route('login') }}">
                    <button
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-sage hover:bg-sage-dark text-white font-semibold text-sm shadow-sm hover:shadow transition-all active:scale-[0.98] cursor-pointer">
                        <span>masuk</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </a>
                @endauth

            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow">
        <!-- Hero Section -->
        <section class="relative pt-10 pb-16 sm:pt-16 sm:pb-24 overflow-hidden">
            <!-- Dekorasi Latar Belakang Halus -->
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-sage/5 pointer-events-none"></div>
            <div class="absolute top-1/2 -left-32 w-72 h-72 rounded-full bg-mustard/10 pointer-events-none"></div>

            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">

                    <!-- Kolom Kiri: Teks & Tombol CTA -->
                    <div class="lg:col-span-6 text-center lg:text-left">
                        <div
                            class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sage-soft border border-sage/15 mb-6">
                            <span class="w-2 h-2 rounded-full bg-mustard"></span>
                            <span class="text-xs font-bold tracking-[0.12em] text-sage uppercase">
                                SELAMAT DATANG DI PORTAL AKADEMIK
                            </span>
                        </div>

                        <h1
                            class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-ink tracking-tight leading-[1.18] mb-5">
                            Sistem Jadwal Mengajar yang lebih teratur.
                        </h1>

                        <p class="text-base sm:text-lg text-ink-muted leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
                            Kelola jadwal, pantau aktivitas mengajar, dan tingkatkan koordinasi sekolah dalam satu
                            platform terpadu.
                        </p>

                        <!-- CTA Utama -->
                        <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                            <a href="{{route('login')}}">
                                <button onclick="openLoginModal()"
                              
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-7 py-4 rounded-xl bg-sage hover:bg-sage-dark text-white font-semibold text-base shadow-md hover:shadow-lg transition-all active:scale-[0.98] cursor-pointer">
                                <span>Masuk ke Portal Akademik</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                            </a>
                            <a href="#fitur"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-4 rounded-xl bg-white hover:bg-gray-50 text-ink font-medium text-sm border border-gray-200 transition-colors">
                                Pelajari Ringkasan
                            </a>
                        </div>

                        <!-- Info Keamanan Kecil (Sesuai Referensi) -->
                        <div
                            class="mt-6 flex items-center justify-center lg:justify-start gap-2 text-xs text-ink-muted">
                            <svg class="w-4 h-4 text-sage" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <span>Akses aman dan terenkripsi menggunakan email resmi sekolah</span>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Kartu Visual Hijau Sage + Ilustrasi Gedung Sekolah -->
                    <div class="lg:col-span-6">
                        <div
                            class="relative bg-sage rounded-3xl p-8 sm:p-12 shadow-xl overflow-hidden flex flex-col items-center justify-center min-h-[340px] sm:min-h-[400px]">
                            <!-- Aksen Lingkaran Dekoratif seperti pada referensi -->
                            <div
                                class="absolute -top-16 -right-16 w-56 h-56 rounded-full border-[24px] border-white/5 pointer-events-none">
                            </div>
                            <div
                                class="absolute -bottom-20 -left-16 w-60 h-60 rounded-full bg-[#5a7954]/40 pointer-events-none">
                            </div>

                            <!-- Ilustrasi Vektor SVG Gedung Sekolah Harapan Bangsa -->
                            <div
                                class="relative z-10 w-full max-w-[360px] mx-auto transform hover:scale-[1.02] transition-transform duration-500">
                                <svg viewBox="0 0 400 260" class="w-full h-auto drop-shadow-md" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" role="img"
                                    aria-label="Ilustrasi Gedung Sekolah SMP Harapan Bangsa">
                                    <!-- Semak Kiri Belakang -->
                                    <path d="M48 225V175C48 158 62 145 78 145C94 145 106 158 106 175V225H48Z"
                                        fill="#324B39" />

                                    <!-- Batang & Daun Pohon Kanan -->
                                    <path d="M312 225V155C312 142 323 132 336 132C349 132 360 142 360 155V225H312Z"
                                        fill="#324B39" />
                                    <circle cx="332" cy="112" r="32" fill="#89A38E" />
                                    <circle cx="332" cy="112" r="32" fill="url(#treeShade)" fill-opacity="0.2" />

                                    <!-- Badan Utama Gedung (Krem) -->
                                    <rect x="88" y="96" width="224" height="129" rx="2" fill="#F6F1DD" />

                                    <!-- Bayangan Bawah Atap -->
                                    <rect x="88" y="96" width="224" height="7" fill="#E3DCB8" />

                                    <!-- Atap Limas Kuning Mustard -->
                                    <polygon points="200,32 76,96 324,96" fill="#E2A84B" />
                                    <!-- Garis Lis Atap Putih/Krem Terang -->
                                    <rect x="74" y="94" width="252" height="5" rx="2.5" fill="#FFFDF5" />

                                    <!-- Jam / Ventilasi Bulat Tengah -->
                                    <circle cx="200" cy="124" r="16" fill="#FFFFFF" stroke="#486851"
                                        stroke-width="3.5" />

                                    <!-- Tulisan HARAPAN BANGSA pada Dinding Gedung -->
                                    <text x="200" y="151" text-anchor="middle" fill="#486851"
                                        font-family="Inter, sans-serif" font-weight="800" font-size="7.5"
                                        letter-spacing="1.6">
                                        HARAPAN BANGSA
                                    </text>

                                    <!-- 4 Jendela Sekolah -->
                                    <!-- Jendela Kiri Luar -->
                                    <rect x="115" y="164" width="22" height="32" rx="2" fill="#B7C6BC" stroke="#486851"
                                        stroke-width="3" />
                                    <!-- Jendela Kiri Dalam -->
                                    <rect x="150" y="164" width="22" height="32" rx="2" fill="#B7C6BC" stroke="#486851"
                                        stroke-width="3" />
                                    <!-- Jendela Kanan Dalam -->
                                    <rect x="228" y="164" width="22" height="32" rx="2" fill="#B7C6BC" stroke="#486851"
                                        stroke-width="3" />
                                    <!-- Jendela Kanan Luar -->
                                    <rect x="263" y="164" width="22" height="32" rx="2" fill="#B7C6BC" stroke="#486851"
                                        stroke-width="3" />

                                    <!-- Pintu Masuk Utama -->
                                    <rect x="180" y="164" width="40" height="61" rx="2" fill="#587961" />
                                    <rect x="180" y="164" width="40" height="8" fill="#486851" />
                                    <!-- Gagang Pintu Kuning Mustard -->
                                    <circle cx="200" cy="196" r="3.5" fill="#E2A84B" />

                                    <!-- Garis Tanah / Pondasi -->
                                    <rect x="38" y="224" width="324" height="6" rx="3" fill="#324B39" />

                                    <defs>
                                        <linearGradient id="treeShade" x1="300" y1="80" x2="364" y2="144"
                                            gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#FFFFFF" />
                                            <stop offset="1" stop-color="#1E2923" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                            </div>

                            <!-- Label Keterangan Kartu -->
                            <div class="relative z-10 mt-6 text-center">
                                <span
                                    class="inline-block px-3.5 py-1 rounded-full bg-white/10 text-cream text-xs font-medium tracking-wide">
                                    Lingkungan Belajar Terstruktur &amp; Terintegrasi
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Ringkasan 3 Poin Fitur Singkat -->
        <section id="fitur" class="py-12 sm:py-16 bg-white border-t border-gray-200/70">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
                    <span class="text-xs font-bold tracking-[0.14em] text-sage uppercase">
                        KEUNGGULAN PLATFORM
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-ink mt-2">
                        Dirancang untuk kelancaran akademik sekolah
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                    <!-- Fitur 1: Jadwal Terpadu -->
                    <div
                        class="p-6 sm:p-7 rounded-2xl bg-surface border border-gray-200/80 hover:border-sage/40 transition-colors">
                        <div class="w-12 h-12 rounded-xl bg-sage-soft text-sage flex items-center justify-center mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-ink mb-2">Jadwal Terpadu</h3>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Penyusunan jadwal mata pelajaran, pembagian ruang kelas, dan jam mengajar guru secara
                            terpusat tanpa bentrok.
                        </p>
                    </div>

                    <!-- Fitur 2: Pantau Aktivitas -->
                    <div
                        class="p-6 sm:p-7 rounded-2xl bg-surface border border-gray-200/80 hover:border-sage/40 transition-colors">
                        <div
                            class="w-12 h-12 rounded-xl bg-cream text-mustard-dark flex items-center justify-center mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-ink mb-2">Pantau Aktivitas</h3>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Rekapitulasi kehadiran mengajar dan progres kegiatan belajar harian yang tercatat rapi dan
                            akurat secara real-time.
                        </p>
                    </div>

                    <!-- Fitur 3: Koordinasi Sekolah -->
                    <div
                        class="p-6 sm:p-7 rounded-2xl bg-surface border border-gray-200/80 hover:border-sage/40 transition-colors">
                        <div class="w-12 h-12 rounded-xl bg-sage-soft text-sage flex items-center justify-center mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-ink mb-2">Koordinasi Sekolah</h3>
                        <p class="text-sm text-ink-muted leading-relaxed">
                            Mempermudah komunikasi dan sinkronisasi informasi akademik antara kurikulum, staf tata
                            usaha, dan dewan guru.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer Sederhana -->
    <footer class="bg-surface border-t border-gray-200/80 py-6">
        <div
            class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm text-ink-muted">
            <p class="font-medium">&copy; 2025 SMP Harapan Bangsa &bull; Versi 2.1.0</p>
            <p class="text-xs">Sistem Informasi Akademik Terpadu</p>
        </div>
    </footer>


</body>

</html>
