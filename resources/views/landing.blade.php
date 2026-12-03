<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>SIVOCUS — Sistem Informasi Volunteer Kampus | UIN Siber Syekh Nurjati Cirebon</title>
    <meta name="description" content="Portal resmi pendaftaran, seleksi berkas, penjadwalan wawancara, dan pemantauan status volunteer kegiatan kampus UIN Siber Syekh Nurjati Cirebon.">
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $dashboardUrl = auth()->check()
        ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard'))
        : route('login');
@endphp
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased transition-colors duration-200 dark:bg-navy-950 dark:text-slate-100">

    <!-- Sticky Glass Navbar -->
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/85 backdrop-blur-md transition-colors dark:border-white/10 dark:bg-navy-950/85">
        <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-3 px-4 sm:h-20 sm:px-6 lg:px-8">
            <a href="{{ route('landing') }}" class="group flex min-w-0 items-center gap-3">
                <img src="{{ asset('images/uinssc-emblem.png') }}" alt="Logo UINSSC" class="h-9 w-auto shrink-0 drop-shadow-sm transition-transform duration-300 group-hover:scale-105 sm:h-11">
                <span class="min-w-0">
                    <span class="inline-block bg-gradient-to-r from-amber-500 via-amber-400 to-emerald-500 bg-clip-text text-lg font-extrabold leading-tight tracking-tight text-transparent dark:from-amber-300 dark:via-amber-100 dark:to-emerald-400 sm:text-xl">
                        SIVOCUS
                    </span>
                    <span class="block truncate text-[10px] font-semibold tracking-wide text-slate-500 dark:text-slate-400 sm:text-[11px]">
                        Sistem Informasi Volunteer Kampus
                    </span>
                </span>
            </a>

            <!-- Desktop Navigation -->
            <nav aria-label="Navigasi Landing" class="hidden items-center gap-7 text-sm font-semibold text-slate-600 dark:text-slate-300 md:flex">
                <a href="#alur" class="transition hover:text-teal-700 dark:hover:text-teal-300">Alur</a>
                <a href="#kegiatan" class="transition hover:text-teal-700 dark:hover:text-teal-300">Kegiatan</a>
                <a href="#fitur" class="transition hover:text-teal-700 dark:hover:text-teal-300">Fitur &amp; Peran</a>
                <a href="#panduan" class="transition hover:text-teal-700 dark:hover:text-teal-300">Panduan</a>
            </nav>

            <!-- Right Actions -->
            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <div class="rounded-lg bg-navy-900/90 p-0.5 dark:bg-transparent dark:p-0">
                    <x-theme-toggle />
                </div>

                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-navy-900 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-navy-800 dark:bg-gradient-to-r dark:from-amber-300 dark:to-emerald-400 dark:text-navy-950 dark:hover:brightness-105 sm:px-5 sm:py-2.5 sm:text-sm">
                    <span>Masuk</span>
                    <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>

                <!-- Mobile Menu Toggle -->
                <button type="button" id="mobile-menu-btn" aria-label="Buka menu navigasi" aria-expanded="false" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 md:hidden">
                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Nav -->
        <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-navy-950 md:hidden">
            <nav class="flex flex-col gap-1 text-sm font-semibold text-slate-700 dark:text-slate-200">
                <a href="#alur" class="mobile-nav-link rounded-xl px-3 py-2.5 transition hover:bg-slate-100 dark:hover:bg-slate-900">Alur Pendaftaran</a>
                <a href="#kegiatan" class="mobile-nav-link rounded-xl px-3 py-2.5 transition hover:bg-slate-100 dark:hover:bg-slate-900">Kegiatan Aktif</a>
                <a href="#fitur" class="mobile-nav-link rounded-xl px-3 py-2.5 transition hover:bg-slate-100 dark:hover:bg-slate-900">Fitur &amp; Peran</a>
                <a href="#panduan" class="mobile-nav-link rounded-xl px-3 py-2.5 transition hover:bg-slate-100 dark:hover:bg-slate-900">Panduan &amp; FAQ</a>
            </nav>
        </div>
    </header>

    <main>
        <!-- HERO SECTION -->
        <section class="relative overflow-hidden border-b border-slate-200/80 bg-gradient-to-b from-emerald-50/70 via-white to-slate-50 dark:border-white/10 dark:from-navy-900 dark:via-navy-950 dark:to-navy-950">
            <!-- Subtle Ambient Glow & Batik Mega Mendung Accent -->
            <div aria-hidden="true" class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-teal-400/15 blur-3xl dark:bg-teal-500/15"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -right-24 top-16 h-80 w-80 rounded-full bg-amber-300/20 blur-3xl dark:bg-amber-400/10"></div>
            <img src="{{ asset('images/mega-mendung-light.png') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -right-12 bottom-0 hidden w-96 select-none opacity-[0.07] dark:hidden lg:block">
            <img src="{{ asset('images/mega-mendung-dark.png') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -right-12 bottom-0 hidden w-96 select-none opacity-[0.12] lg:dark:block">

            <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-24">
                <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    <!-- Left Copy -->
                    <div class="space-y-6 lg:col-span-7">
                        <div class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50/90 px-3.5 py-1.5 text-xs font-bold text-teal-800 dark:border-teal-800/80 dark:bg-teal-950/60 dark:text-teal-300">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            <span>UIN Siber Syekh Nurjati Cirebon</span>
                        </div>

                        <h1 class="text-3xl font-extrabold leading-[1.15] tracking-tight text-navy-900 dark:text-white sm:text-5xl lg:text-[3.25rem]">
                            <span data-scramble-seq="1" data-scramble="Daftar volunteer kampus,">Daftar volunteer kampus,</span>
                            <span data-scramble-seq="2" data-scramble="pantau seleksi sampai tuntas." class="bg-gradient-to-r from-teal-700 via-emerald-600 to-amber-600 bg-clip-text text-transparent dark:from-amber-300 dark:via-emerald-300 dark:to-teal-400">
                                pantau seleksi sampai tuntas.
                            </span>
                        </h1>

                        <p class="max-w-2xl text-sm leading-relaxed text-slate-600 dark:text-slate-300 sm:text-base lg:text-lg">
                            SIVOCUS menyatukan pendaftaran kepanitiaan dan volunteer mahasiswa dalam satu portal terpadu. Masuk cukup dengan akun SSO kampus, unggah berkas digital, terima notifikasi jadwal wawancara, dan pantau hasil seleksi secara transparan.
                        </p>

                        <!-- Primary & Secondary CTA -->
                        <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center">
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-navy-900 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-navy-900/15 transition hover:bg-navy-800 dark:bg-gradient-to-r dark:from-amber-300 dark:to-emerald-400 dark:text-navy-950 dark:hover:brightness-105">
                                <span>Masuk dengan SSO Kampus</span>
                                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </a>

                            <a href="#alur" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-bold text-slate-700 transition hover:border-teal-400 hover:bg-teal-50/50 hover:text-teal-800 dark:border-slate-700 dark:bg-slate-900/80 dark:text-slate-200 dark:hover:border-teal-500/60 dark:hover:bg-slate-800">
                                <span>Lihat Cara Kerja</span>
                                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                                </svg>
                            </a>
                        </div>

                        <!-- Live Summary Stats -->
                        <div class="grid grid-cols-3 gap-3 pt-4 sm:max-w-lg sm:gap-5">
                            <div class="cursor-default rounded-2xl border border-slate-200/80 bg-white/90 p-3.5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-teal-400/80 hover:bg-teal-50/40 hover:shadow-md hover:shadow-teal-500/10 active:scale-[0.97] dark:border-slate-800 dark:bg-slate-900/80 dark:hover:border-teal-500/60 dark:hover:bg-teal-950/30">
                                <p class="text-xl font-extrabold text-navy-900 dark:text-white sm:text-2xl">{{ $stats['active_events'] }}</p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-500 dark:text-slate-400 sm:text-xs">Kegiatan Aktif</p>
                            </div>
                            <div class="cursor-default rounded-2xl border border-slate-200/80 bg-white/90 p-3.5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-emerald-400/80 hover:bg-emerald-50/40 hover:shadow-md hover:shadow-emerald-500/10 active:scale-[0.97] dark:border-slate-800 dark:bg-slate-900/80 dark:hover:border-emerald-500/60 dark:hover:bg-emerald-950/30">
                                <p class="text-xl font-extrabold text-teal-700 dark:text-teal-400 sm:text-2xl">{{ $stats['total_divisions'] }}</p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-500 dark:text-slate-400 sm:text-xs">Divisi Tersedia</p>
                            </div>
                            <div class="cursor-default rounded-2xl border border-slate-200/80 bg-white/90 p-3.5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-amber-400/80 hover:bg-amber-50/40 hover:shadow-md hover:shadow-amber-500/10 active:scale-[0.97] dark:border-slate-800 dark:bg-slate-900/80 dark:hover:border-amber-400/60 dark:hover:bg-amber-950/30">
                                <p class="text-xl font-extrabold text-amber-600 dark:text-amber-300 sm:text-2xl">{{ $stats['total_applications'] }}</p>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-500 dark:text-slate-400 sm:text-xs">Total Pendaftar</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Visual Preview Card -->
                    <div class="lg:col-span-5">
                        <div class="relative mx-auto max-w-md lg:max-w-none">
                            <!-- Main Preview Card -->
                            <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-5 shadow-2xl shadow-navy-900/10 transition-all duration-300 hover:border-teal-400/60 hover:shadow-teal-500/10 dark:border-slate-800 dark:bg-slate-900/95 dark:shadow-black/40 dark:hover:border-teal-500/40 sm:p-6">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-4 dark:border-slate-800">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-teal-700 dark:text-teal-400">Simulasi Pelacakan Status</p>
                                        <h2 class="mt-0.5 text-base font-extrabold text-navy-900 dark:text-white">Progres Seleksi Real-Time</h2>
                                    </div>
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-bold text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300">
                                        Terintegrasi SSO
                                    </span>
                                </div>

                                <!-- Step Timeline Preview -->
                                <ol class="mt-4 space-y-2">
                                    <li class="flex cursor-default items-start gap-3 rounded-xl p-2 transition-all duration-200 hover:bg-emerald-50/70 active:scale-[0.99] dark:hover:bg-emerald-950/30">
                                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-white shadow-xs">
                                            <svg aria-hidden="true" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="text-xs font-bold text-navy-900 dark:text-white sm:text-sm">1. Verifikasi Berkas Digital</p>
                                                <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400">Lolos</span>
                                            </div>
                                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">KTM, KRS/KHS, dan pas foto diperiksa panitia secara terpusat.</p>
                                        </div>
                                    </li>

                                    <li class="flex cursor-default items-start gap-3 rounded-xl p-2 transition-all duration-200 hover:bg-violet-50/70 active:scale-[0.99] dark:hover:bg-violet-950/30">
                                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-violet-600 text-white shadow-xs">
                                            <svg aria-hidden="true" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25" /></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="text-xs font-bold text-navy-900 dark:text-white sm:text-sm">2. Jadwal Wawancara</p>
                                                <span class="text-[10px] font-bold text-violet-600 dark:text-violet-400">Terjadwal</span>
                                            </div>
                                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Waktu, metode (Online/Offline), dan lokasi langsung tampil di akun.</p>
                                        </div>
                                    </li>

                                    <li class="flex cursor-default items-start gap-3 rounded-xl p-2 transition-all duration-200 hover:bg-amber-50/70 active:scale-[0.99] dark:hover:bg-amber-950/30">
                                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-500 text-white shadow-xs">
                                            <svg aria-hidden="true" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="text-xs font-bold text-navy-900 dark:text-white sm:text-sm">3. Pengumuman Hasil Akhir</p>
                                                <span class="text-[10px] font-bold text-amber-600 dark:text-amber-300">Transparan</span>
                                            </div>
                                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Hasil penerimaan dan catatan evaluasi dikirim ke Pusat Notifikasi.</p>
                                        </div>
                                    </li>
                                </ol>

                                <!-- Floating Notification Preview Strip -->
                                <div class="mt-5 rounded-2xl border border-teal-200 bg-teal-50/80 p-3.5 dark:border-teal-800/70 dark:bg-teal-950/50">
                                    <div class="flex items-start gap-3">
                                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-teal-600 text-white">
                                            <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-navy-900 dark:text-white">Notifikasi Otomatis Aktif</p>
                                            <p class="mt-0.5 text-[11px] leading-snug text-slate-600 dark:text-slate-300">
                                                Setiap perubahan status seleksi dan jadwal wawancara langsung masuk ke Pusat Notifikasi Anda.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ALUR PENDAFTARAN -->
        <section id="alur" class="mx-auto max-w-7xl scroll-mt-20 px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-extrabold uppercase tracking-widest text-teal-700 dark:text-teal-400">Cara Kerja SIVOCUS</p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-navy-900 dark:text-white sm:text-3xl">
                    Empat langkah sederhana dari daftar hingga pengumuman
                </h2>
                <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 sm:text-base">
                    Seluruh tahapan dirancang ringkas agar mahasiswa dapat mendaftar cepat dari HP maupun laptop.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $steps = [
                        [
                            'num' => '01',
                            'title' => 'Masuk dengan SSO',
                            'desc' => 'Login menggunakan NIM dan kata sandi akun portal kampus UINSSC tanpa perlu membuat akun baru.',
                            'accent' => 'text-teal-700 bg-teal-50 border-teal-200 dark:text-teal-300 dark:bg-teal-950/60 dark:border-teal-800/70',
                        ],
                        [
                            'num' => '02',
                            'title' => 'Pilih Kegiatan & Divisi',
                            'desc' => 'Pelajari deskripsi tugas, kuota, dan jadwal kegiatan lalu pilih divisi utama serta divisi cadangan.',
                            'accent' => 'text-sky-700 bg-sky-50 border-sky-200 dark:text-sky-300 dark:bg-sky-950/60 dark:border-sky-800/70',
                        ],
                        [
                            'num' => '03',
                            'title' => 'Unggah Berkas & WA',
                            'desc' => 'Isi nomor WhatsApp aktif, motivasi, serta unggah scan KTM, KRS/KHS aktif, dan pas foto terbaru.',
                            'accent' => 'text-amber-700 bg-amber-50 border-amber-200 dark:text-amber-300 dark:bg-amber-950/60 dark:border-amber-800/70',
                        ],
                        [
                            'num' => '04',
                            'title' => 'Pantau & Terima Notifikasi',
                            'desc' => 'Terima pemberitahuan otomatis saat berkas diverifikasi, jadwal wawancara ditetapkan, hingga hasil akhir.',
                            'accent' => 'text-emerald-700 bg-emerald-50 border-emerald-200 dark:text-emerald-300 dark:bg-emerald-950/60 dark:border-emerald-800/70',
                        ],
                    ];
                @endphp

                @foreach($steps as $step)
                    <div class="group flex cursor-default flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition-all duration-200 hover:-translate-y-1.5 hover:border-teal-400/70 hover:bg-teal-50/30 hover:shadow-lg hover:shadow-teal-500/10 active:scale-[0.98] dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-500/60 dark:hover:bg-teal-950/25">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl border text-sm font-extrabold transition-transform duration-200 group-hover:scale-110 {{ $step['accent'] }}">
                            {{ $step['num'] }}
                        </span>
                        <h3 class="mt-4 text-base font-extrabold text-navy-900 transition-colors group-hover:text-teal-700 dark:text-white dark:group-hover:text-teal-300">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-300 sm:text-sm">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- KEGIATAN VOLUNTEER AKTIF (LIVE FROM DB) -->
        <section id="kegiatan" class="border-y border-slate-200/80 bg-white/70 scroll-mt-20 py-14 dark:border-white/10 dark:bg-slate-900/40 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-widest text-teal-700 dark:text-teal-400">Kesempatan Volunteer</p>
                        <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-navy-900 dark:text-white sm:text-3xl">
                            Kegiatan yang Sedang Tersedia
                        </h2>
                        <p class="mt-2 max-w-2xl text-sm text-slate-600 dark:text-slate-300">
                            Daftar kegiatan volunteer resmi yang aktif di sistem. Masuk untuk melihat detail lengkap dan mengajukan pendaftaran.
                        </p>
                    </div>
                    <a href="{{ route('login') }}" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-bold text-teal-700 transition hover:text-teal-800 dark:text-teal-400 dark:hover:text-teal-300">
                        <span>Masuk untuk Mendaftar</span>
                        <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>

                @if($events->isEmpty())
                    <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center dark:border-slate-700 dark:bg-slate-900">
                        <p class="text-sm font-bold text-navy-900 dark:text-white">Belum ada kegiatan volunteer aktif saat ini.</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Silakan cek kembali secara berkala atau masuk ke akun Anda untuk memantau pengumuman terbaru.</p>
                    </div>
                @else
                    <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($events as $event)
                            @php
                                $regStatus = $event->registrationStatus();
                                $statusBadge = match ($regStatus) {
                                    'open' => ['label' => 'Pendaftaran Dibuka', 'class' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300'],
                                    'upcoming' => ['label' => 'Segera Dibuka', 'class' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/80 dark:text-amber-300'],
                                    default => ['label' => 'Pendaftaran Ditutup', 'class' => 'bg-slate-200 text-slate-700 dark:bg-slate-800 dark:text-slate-300'],
                                };
                                $eventTargetUrl = auth()->check() && ! auth()->user()->isAdmin()
                                    ? route('mahasiswa.events.show', $event)
                                    : $dashboardUrl;
                            @endphp
                            <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-200 hover:-translate-y-1.5 hover:border-teal-400/70 hover:shadow-xl hover:shadow-teal-500/10 active:scale-[0.99] dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-500/60">
                                <div class="relative h-40 w-full overflow-hidden bg-gradient-to-br from-navy-900 via-navy-800 to-teal-800">
                                    @if($event->banner_image)
                                        <img src="{{ asset('storage/' . $event->banner_image) }}" alt="{{ $event->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/70 via-navy-950/20 to-transparent"></div>
                                    @else
                                        <div class="flex h-full w-full items-center justify-center p-6 text-center">
                                            <span class="bg-gradient-to-r from-amber-300 via-amber-100 to-emerald-300 bg-clip-text text-xl font-extrabold tracking-tight text-transparent">
                                                SIVOCUS
                                            </span>
                                        </div>
                                    @endif
                                    <span class="absolute left-3 top-3 inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold shadow-sm {{ $statusBadge['class'] }}">
                                        {{ $statusBadge['label'] }}
                                    </span>
                                </div>

                                <div class="flex flex-1 flex-col p-5">
                                    <h3 class="line-clamp-2 text-base font-extrabold text-navy-900 dark:text-white">
                                        {{ $event->title }}
                                    </h3>
                                    <p class="mt-2 line-clamp-3 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                                        {{ $event->description }}
                                    </p>

                                    <div class="mt-4 flex flex-wrap gap-1.5">
                                        @foreach($event->divisions->take(3) as $division)
                                            <span class="rounded-lg bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                                {{ $division->name }}
                                            </span>
                                        @endforeach
                                        @if($event->divisions->count() > 3)
                                            <span class="rounded-lg bg-teal-50 px-2 py-1 text-[11px] font-bold text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">
                                                +{{ $event->divisions->count() - 3 }} divisi
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-auto pt-5">
                                        <div class="flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                                            <span>Kuota: <strong class="text-navy-900 dark:text-white">{{ $event->target_quota }}</strong></span>
                                            <span>Tutup: <strong class="text-navy-900 dark:text-white">{{ $event->registration_end?->format('d M Y') ?? '-' }}</strong></span>
                                        </div>
                                        <a href="{{ $eventTargetUrl }}" class="mt-3.5 inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-navy-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-navy-800 dark:bg-teal-600 dark:hover:bg-teal-500">
                                            <span>{{ $regStatus === 'open' ? 'Daftar Sekarang' : 'Lihat Detail' }}</span>
                                            <svg aria-hidden="true" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- FITUR & PERAN -->
        <section id="fitur" class="mx-auto max-w-7xl scroll-mt-20 px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-extrabold uppercase tracking-widest text-teal-700 dark:text-teal-400">Dirancang untuk Dua Peran</p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-navy-900 dark:text-white sm:text-3xl">
                    Pengalaman terstruktur untuk Mahasiswa dan Panitia
                </h2>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-2">
                <!-- Mahasiswa Role Card -->
                <div class="group cursor-default rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition-all duration-200 hover:-translate-y-1.5 hover:border-teal-400/80 hover:bg-teal-50/25 hover:shadow-xl hover:shadow-teal-500/10 active:scale-[0.99] dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-500/60 dark:hover:bg-teal-950/25 sm:p-8">
                    <div class="inline-flex items-center gap-2 rounded-xl bg-teal-50 px-3 py-1.5 text-xs font-bold text-teal-800 dark:bg-teal-950/60 dark:text-teal-300">
                        Portal Mahasiswa
                    </div>
                    <h3 class="mt-4 text-xl font-extrabold text-navy-900 transition-colors group-hover:text-teal-700 dark:text-white dark:group-hover:text-teal-300">Daftar mudah, pantau status tanpa bingung</h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                        Dirancang mobile-friendly agar mahasiswa bisa mendaftar dan mengecek progres seleksi kapan saja.
                    </p>
                    <ul class="mt-5 space-y-3 text-sm text-slate-700 dark:text-slate-200">
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <span>Login langsung dengan akun SSO UIN Siber Syekh Nurjati Cirebon.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <span>Upload berkas KTM, KRS/KHS, dan pas foto langsung dalam satu formulir.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <span>Pusat Notifikasi khusus untuk kabar seleksi berkas, jadwal wawancara, dan hasil akhir.</span>
                        </li>
                    </ul>
                </div>

                <!-- Admin Role Card -->
                <div class="group cursor-default rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition-all duration-200 hover:-translate-y-1.5 hover:border-amber-400/80 hover:bg-amber-50/25 hover:shadow-xl hover:shadow-amber-500/10 active:scale-[0.99] dark:border-slate-800 dark:bg-slate-900 dark:hover:border-amber-400/60 dark:hover:bg-amber-950/20 sm:p-8">
                    <div class="inline-flex items-center gap-2 rounded-xl bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-800 dark:bg-amber-950/60 dark:text-amber-300">
                        Panel Administrator / Panitia
                    </div>
                    <h3 class="mt-4 text-xl font-extrabold text-navy-900 transition-colors group-hover:text-amber-700 dark:text-white dark:group-hover:text-amber-300">Seleksi cepat, rapi, dan terdokumentasi</h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                        Semua data pendaftar, berkas, jadwal wawancara, dan rekap hasil tersimpan rapi tanpa spreadsheet terpisah.
                    </p>
                    <ul class="mt-5 space-y-3 text-sm text-slate-700 dark:text-slate-200">
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <span>Buat dan kelola banyak kegiatan volunteer lengkap dengan divisi dan kuota masing-masing.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <span>Review berkas, tetapkan jadwal wawancara, dan input nilai akhir langsung dari satu halaman.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <span>Notifikasi instan setiap ada pendaftar baru masuk serta ekspor rekap CSV satu klik.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- PANDUAN SINGKAT / FAQ -->
        <section id="panduan" class="border-t border-slate-200/80 bg-white/70 scroll-mt-20 py-14 dark:border-white/10 dark:bg-slate-900/40 sm:py-20">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <p class="text-xs font-extrabold uppercase tracking-widest text-teal-700 dark:text-teal-400">Panduan Singkat</p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-navy-900 dark:text-white sm:text-3xl">
                        Pertanyaan yang Sering Diajukan
                    </h2>
                </div>

                <div class="mt-8 space-y-3">
                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:border-teal-300 open:border-teal-400/80 open:bg-teal-50/25 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-700 dark:open:border-teal-500/60 dark:open:bg-teal-950/20" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-navy-900 dark:text-white sm:text-base">
                            <span>Akun apa yang digunakan untuk masuk ke SIVOCUS?</span>
                            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-teal-600 transition group-open:rotate-180 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" /></svg>
                        </summary>
                        <p class="mt-3 text-xs leading-relaxed text-slate-600 dark:text-slate-300 sm:text-sm">
                            Mahasiswa cukup masuk menggunakan <strong>NIM dan kata sandi SSO kampus</strong> (terhubung dengan Bridge API v2 UINSSC). Tidak perlu registrasi akun terpisah. Panitia/Admin masuk menggunakan akun administrator yang telah terdaftar.
                        </p>
                    </details>

                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:border-teal-300 open:border-teal-400/80 open:bg-teal-50/25 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-700 dark:open:border-teal-500/60 dark:open:bg-teal-950/20">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-navy-900 dark:text-white sm:text-base">
                            <span>Berkas apa saja yang perlu disiapkan sebelum mendaftar?</span>
                            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-teal-600 transition group-open:rotate-180 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" /></svg>
                        </summary>
                        <p class="mt-3 text-xs leading-relaxed text-slate-600 dark:text-slate-300 sm:text-sm">
                            Siapkan nomor WhatsApp aktif, scan <strong>KTM</strong> (PDF/JPG/PNG), scan <strong>KRS atau KHS aktif</strong> (PDF/JPG/PNG), dan <strong>pas foto terbaru</strong> (JPG/PNG) dengan ukuran maksimal 10 MB per berkas. Surat pernyataan komitmen bersifat opsional.
                        </p>
                    </details>

                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:border-teal-300 open:border-teal-400/80 open:bg-teal-50/25 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-700 dark:open:border-teal-500/60 dark:open:bg-teal-950/20">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-navy-900 dark:text-white sm:text-base">
                            <span>Bagaimana cara mengetahui jadwal wawancara dan hasil seleksi?</span>
                            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-teal-600 transition group-open:rotate-180 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" /></svg>
                        </summary>
                        <p class="mt-3 text-xs leading-relaxed text-slate-600 dark:text-slate-300 sm:text-sm">
                            Setiap pembaruan — mulai dari hasil seleksi berkas, penetapan jadwal wawancara, hingga keputusan akhir — akan langsung muncul di <strong>Pusat Notifikasi</strong> (ikon lonceng di bagian atas) serta di menu <strong>Status</strong> dan <strong>Jadwal</strong>.
                        </p>
                    </details>

                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:border-teal-300 open:border-teal-400/80 open:bg-teal-50/25 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-700 dark:open:border-teal-500/60 dark:open:bg-teal-950/20">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-navy-900 dark:text-white sm:text-base">
                            <span>Apakah satu mahasiswa bisa mendaftar lebih dari satu kegiatan?</span>
                            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-teal-600 transition group-open:rotate-180 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" /></svg>
                        </summary>
                        <p class="mt-3 text-xs leading-relaxed text-slate-600 dark:text-slate-300 sm:text-sm">
                            Bisa. Anda dapat mendaftar pada kegiatan volunteer yang berbeda selama masa pendaftaran dibuka, dengan ketentuan satu kali pendaftaran per kegiatan.
                        </p>
                    </details>
                </div>
            </div>
        </section>

        <!-- FINAL CTA BANNER -->
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-navy-900 via-navy-800 to-teal-900 px-6 py-10 text-center text-white shadow-2xl sm:px-12 sm:py-14">
                <div aria-hidden="true" class="pointer-events-none absolute -right-12 -top-12 h-56 w-56 rounded-full bg-amber-300/15 blur-3xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-16 -left-12 h-56 w-56 rounded-full bg-emerald-400/20 blur-3xl"></div>

                <div class="relative mx-auto max-w-2xl">
                    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                        Siap berkontribusi di kegiatan kampus?
                    </h2>
                    <p class="mt-3 text-sm text-slate-200 sm:text-base">
                        Masuk ke portal SIVOCUS sekarang untuk melihat detail kegiatan volunteer terbaru dan mulai pendaftaran Anda.
                    </p>
                    <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-300 to-emerald-400 px-6 py-3.5 text-sm font-extrabold text-navy-950 shadow-lg transition hover:brightness-105 sm:w-auto">
                            <span>Masuk ke SIVOCUS</span>
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white py-8 dark:border-slate-800 dark:bg-navy-950">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-5 px-4 text-center sm:flex-row sm:gap-4 sm:px-6 sm:text-left lg:px-8">
            <div class="flex flex-col items-center gap-2 sm:flex-row sm:items-center sm:gap-3">
                <img src="{{ asset('images/uinssc-emblem.png') }}" alt="Logo UINSSC" class="h-9 w-auto shrink-0 sm:h-8">
                <div class="space-y-0.5">
                    <p class="text-sm font-extrabold tracking-tight text-navy-900 dark:text-white">SIVOCUS</p>
                    <p class="text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                        Sistem Informasi Volunteer Kampus
                        <span class="hidden sm:inline"> · </span>
                        <span class="block sm:inline">UIN Siber Syekh Nurjati Cirebon</span>
                    </p>
                </div>
            </div>
            <p class="border-t border-slate-200/80 pt-4 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400 sm:border-t-0 sm:pt-0">
                © 2026 SIVOCUS · Didukung oleh Bridge API v2 Kampus
            </p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            if (btn && menu) {
                btn.addEventListener('click', () => {
                    const isHidden = menu.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', String(!isHidden));
                });

                menu.querySelectorAll('.mobile-nav-link').forEach((link) => {
                    link.addEventListener('click', () => {
                        menu.classList.add('hidden');
                        btn.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            // Gentle, continuous Text Scramble across the full hero headline
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                const chars = 'abcdefghjkmnpqrstuvwxyz';
                const parts = Array.from(document.querySelectorAll('[data-scramble-seq]'));

                if (parts.length > 0) {
                    const targets = parts.map((el) => el.dataset.scramble || el.textContent.trim());
                    const totalChars = targets.reduce((sum, t) => sum + t.length, 0);
                    const durationMs = 2300;
                    const tickMs = 65;

                    setTimeout(() => {
                        const start = performance.now();
                        let lastTick = 0;

                        function step(now) {
                            const progress = Math.min((now - start) / durationMs, 1);
                            if (now - lastTick >= tickMs || progress >= 1) {
                                lastTick = now;
                                const lockedTotal = Math.floor(progress * totalChars);
                                let offset = 0;

                                parts.forEach((el, pIdx) => {
                                    const target = targets[pIdx];
                                    let out = '';
                                    for (let i = 0; i < target.length; i++) {
                                        const ch = target[i];
                                        const globalIdx = offset + i;
                                        if (ch === ' ' || ch === ',' || ch === '.' || globalIdx < lockedTotal) {
                                            out += ch;
                                        } else {
                                            const randChar = chars[Math.floor(Math.random() * chars.length)];
                                            out += (pIdx === 0 && i === 0) ? randChar.toUpperCase() : randChar;
                                        }
                                    }
                                    el.textContent = out;
                                    offset += target.length;
                                });
                            }

                            if (progress < 1) {
                                requestAnimationFrame(step);
                            } else {
                                parts.forEach((el, pIdx) => {
                                    el.textContent = targets[pIdx];
                                });
                            }
                        }

                        requestAnimationFrame(step);
                    }, 180);
                }
            }
        });
    </script>
</body>
</html>
