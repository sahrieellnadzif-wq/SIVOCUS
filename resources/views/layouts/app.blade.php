<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'SIVOCUS - Sistem Informasi Volunteer Kampus')</title>
    <script>
        // Inline script to prevent FOUC (flash of unstyled content)
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $isStudentPortal = auth()->check() && ! auth()->user()->isAdmin();
    $unreadNotificationsCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
@endphp
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased transition-colors duration-200 dark:bg-slate-950 dark:text-slate-100">
    <div class="{{ $isStudentPortal ? 'flex min-h-screen w-full flex-col bg-softbg dark:bg-slate-950' : 'flex min-h-screen flex-col bg-slate-50 dark:bg-slate-950' }}">
        <nav class="sticky top-0 z-30 border-b border-white/10 bg-navy-900 text-white shadow-lg dark:border-slate-800 dark:bg-navy-950">
            <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8 {{ $isStudentPortal ? 'max-w-none' : '' }}">
                <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard')) : route('login') }}" class="flex min-w-0 items-center">
                    <span class="min-w-0">
                        <span class="inline-block bg-gradient-to-r from-amber-300 via-amber-100 to-emerald-400 bg-clip-text text-xl font-extrabold leading-tight tracking-tight text-transparent">SIVOCUS</span>
                        <span class="block truncate text-[11px] font-medium text-slate-300">{{ $isStudentPortal ? 'Portal Mahasiswa' : 'Sistem Informasi Volunteer Kampus' }}</span>
                    </span>
                </a>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    <x-theme-toggle />
                    @auth
                        <a href="{{ route('notifications.index') }}"
                           aria-label="Notifikasi{{ $unreadNotificationsCount > 0 ? ' (' . $unreadNotificationsCount . ' belum dibaca)' : '' }}"
                           title="Pusat Notifikasi"
                           @class([
                               'relative inline-flex h-9 w-9 items-center justify-center rounded-lg border transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-400',
                               'border-teal-400/50 bg-teal-500/20 text-teal-200' => request()->routeIs('notifications.*'),
                               'border-white/10 bg-white/10 text-slate-200 hover:bg-white/20 hover:text-white' => ! request()->routeIs('notifications.*'),
                           ])>
                            <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            @if($unreadNotificationsCount > 0)
                                <span class="absolute -right-1.5 -top-1.5 inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-extrabold leading-none text-white shadow-sm ring-2 ring-navy-900 dark:ring-navy-950">
                                    {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                                </span>
                            @endif
                        </a>
                        @if($isStudentPortal)
                            <details class="group relative">
                                <summary class="flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full bg-white/10 text-sm font-bold text-white transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-400 sm:h-auto sm:w-auto sm:gap-2 sm:rounded-lg sm:px-3 sm:py-2 sm:text-right">
                                    @if(Auth::user()->profile_photo_path)
                                        <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="" class="h-9 w-9 rounded-full object-cover sm:h-8 sm:w-8">
                                    @else
                                        <span class="sm:hidden">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                                    @endif
                                    <span class="hidden max-w-40 sm:block">
                                        <span class="block truncate text-sm font-semibold">{{ Auth::user()->name }}</span>
                                        <span class="block text-xs text-slate-300">Mahasiswa</span>
                                    </span>
                                    <span class="sr-only sm:hidden">{{ Auth::user()->name }}</span>
                                    <svg aria-hidden="true" class="hidden h-4 w-4 text-slate-300 sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                                </summary>
                                <div class="absolute right-0 top-full z-50 mt-2 w-48 rounded-xl border border-slate-200 bg-white p-2 text-sm text-slate-700 shadow-xl dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                                    <a href="{{ route('mahasiswa.profile') }}" @class(['block rounded-lg px-3 py-2 font-semibold transition', 'bg-teal-50 text-teal-700 dark:bg-teal-950/50 dark:text-teal-300' => request()->routeIs('mahasiswa.profile'), 'hover:bg-slate-50 dark:hover:bg-slate-800' => ! request()->routeIs('mahasiswa.profile')])>
                                        Profil
                                    </a>
                                    <a href="{{ route('mahasiswa.help') }}" @class(['block rounded-lg px-3 py-2 font-semibold transition', 'bg-teal-50 text-teal-700 dark:bg-teal-950/50 dark:text-teal-300' => request()->routeIs('mahasiswa.help'), 'hover:bg-slate-50 dark:hover:bg-slate-800' => ! request()->routeIs('mahasiswa.help')])>
                                        Bantuan pengguna
                                    </a>
                                </div>
                            </details>
                        @else
                            <details class="group relative">
                                <summary class="flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full bg-white/10 text-sm font-bold text-white transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-400 sm:h-auto sm:w-auto sm:gap-2 sm:rounded-lg sm:px-3 sm:py-2 sm:text-right">
                                    @if(Auth::user()->profile_photo_path)
                                        <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="" class="h-9 w-9 rounded-full object-cover sm:h-8 sm:w-8">
                                    @else
                                        <span class="sm:hidden">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                                    @endif
                                    <span class="hidden max-w-40 sm:block">
                                        <span class="block truncate text-sm font-semibold">{{ Auth::user()->name }}</span>
                                        <span class="block text-xs text-slate-300">Administrator</span>
                                    </span>
                                    <span class="sr-only sm:hidden">{{ Auth::user()->name }}</span>
                                    <svg aria-hidden="true" class="hidden h-4 w-4 text-slate-300 sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                                </summary>
                                <div class="absolute right-0 top-full z-50 mt-2 w-48 rounded-xl border border-slate-200 bg-white p-2 text-sm text-slate-700 shadow-xl dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                                    <a href="{{ route('admin.profile') }}" @class(['block rounded-lg px-3 py-2 font-semibold transition', 'bg-teal-50 text-teal-700 dark:bg-teal-950/50 dark:text-teal-300' => request()->routeIs('admin.profile'), 'hover:bg-slate-50 dark:hover:bg-slate-800' => ! request()->routeIs('admin.profile')])>
                                        Profil administrator
                                    </a>
                                </div>
                            </details>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-lg bg-white/10 px-3 py-2 text-xs font-semibold text-white transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-400">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg bg-white px-4 py-2 text-xs font-bold text-navy-900 transition hover:bg-teal-50">Masuk</a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Flash Messages -->
        <div class="mx-auto mt-4 w-full max-w-7xl space-y-3 px-4 sm:px-6 lg:px-8 {{ $isStudentPortal ? 'max-w-none' : '' }}">
            @if(session('success'))
                <div role="status" class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                    <span class="font-bold">Berhasil</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('info'))
                <div role="status" class="rounded-xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-800">{{ session('info') }}</div>
            @endif
            @if(session('error'))
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
                    <p class="text-sm font-bold">Peringatan: ada isian yang belum lengkap atau belum sesuai.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-xs">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <main class="{{ $isStudentPortal ? 'w-full flex-grow px-4 py-5 pb-36 sm:px-6 lg:px-8 lg:py-8 lg:pb-36' : 'mx-auto w-full max-w-7xl flex-grow px-4 py-6 sm:px-6 lg:px-8' }}">
            @yield('content')
        </main>

        @if($isStudentPortal)
            <div class="pointer-events-none fixed inset-x-0 bottom-0 z-40 flex justify-center px-4 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-2">
                <nav aria-label="Navigasi utama" class="pointer-events-auto flex w-full max-w-md items-center justify-around gap-2 rounded-2xl border border-slate-200/80 bg-white/95 p-2 shadow-[0_8px_30px_rgb(0,0,0,0.12)] backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-900/95 dark:shadow-[0_8px_30px_rgb(0,0,0,0.5)]">
                    <a href="{{ route('mahasiswa.dashboard') }}" @class(['flex flex-1 flex-col items-center gap-1 rounded-xl px-2 py-2 text-xs font-semibold transition', 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300' => request()->routeIs('mahasiswa.dashboard'), 'text-slate-500 hover:bg-slate-50 hover:text-navy-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white' => ! request()->routeIs('mahasiswa.dashboard')]) @if(request()->routeIs('mahasiswa.dashboard')) aria-current="page" @endif>
                        <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z"/></svg>
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('mahasiswa.status') }}" @class(['flex flex-1 flex-col items-center gap-1 rounded-xl px-2 py-2 text-xs font-semibold transition', 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300' => request()->routeIs('mahasiswa.status'), 'text-slate-500 hover:bg-slate-50 hover:text-navy-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white' => ! request()->routeIs('mahasiswa.status')]) @if(request()->routeIs('mahasiswa.status')) aria-current="page" @endif>
                        <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5h6m-7 3h8m-8 4h8m-8 4h5M7 3h10a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/></svg>
                        <span>Status</span>
                    </a>
                    <a href="{{ route('mahasiswa.schedule') }}" @class(['flex flex-1 flex-col items-center gap-1 rounded-xl px-2 py-2 text-xs font-semibold transition', 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300' => request()->routeIs('mahasiswa.schedule'), 'text-slate-500 hover:bg-slate-50 hover:text-navy-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white' => ! request()->routeIs('mahasiswa.schedule')]) @if(request()->routeIs('mahasiswa.schedule')) aria-current="page" @endif>
                        <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3v3m10-3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Zm3 8h2m4 0h2m-8 4h2"/></svg>
                        <span>Jadwal</span>
                    </a>
                </nav>
            </div>
        @else
            <footer class="border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
                <p>© 2026 Panitia Dies Natalis Informatika Ke-1 · Didukung oleh Bridge API v2 Kampus</p>
            </footer>
        @endif
    </div>
</body>
</html>
