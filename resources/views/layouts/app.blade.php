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
    $unreadNotificationsCount = 0;
    if (auth()->check()) {
        try {
            $unreadNotificationsCount = auth()->user()->unreadNotifications()->count();
        } catch (\Throwable) {
            $unreadNotificationsCount = 0;
        }
    }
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
                                <div class="absolute right-0 top-full z-50 mt-2.5 w-52 overflow-hidden rounded-2xl border border-slate-200/90 border-l-[3px] border-l-teal-500 bg-white/95 p-1.5 text-sm text-slate-700 shadow-xl backdrop-blur-md dark:border-slate-800 dark:border-l-teal-400 dark:bg-slate-900/95 dark:text-slate-200">
                                    <a href="{{ route('mahasiswa.profile') }}" @class(['block rounded-xl px-3 py-2 font-semibold transition', 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300' => request()->routeIs('mahasiswa.profile'), 'hover:bg-slate-50 dark:hover:bg-slate-800/80' => ! request()->routeIs('mahasiswa.profile')])>
                                        Profil
                                    </a>
                                    <a href="{{ route('mahasiswa.help') }}" @class(['mt-0.5 block rounded-xl px-3 py-2 font-semibold transition', 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300' => request()->routeIs('mahasiswa.help'), 'hover:bg-slate-50 dark:hover:bg-slate-800/80' => ! request()->routeIs('mahasiswa.help')])>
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
                                <div class="absolute right-0 top-full z-50 mt-2.5 w-52 overflow-hidden rounded-2xl border border-slate-200/90 border-l-[3px] border-l-teal-500 bg-white/95 p-1.5 text-sm text-slate-700 shadow-xl backdrop-blur-md dark:border-slate-800 dark:border-l-teal-400 dark:bg-slate-900/95 dark:text-slate-200">
                                    <a href="{{ route('admin.profile') }}" @class(['block rounded-xl px-3 py-2 font-semibold transition', 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300' => request()->routeIs('admin.profile'), 'hover:bg-slate-50 dark:hover:bg-slate-800/80' => ! request()->routeIs('admin.profile')])>
                                        Profil administrator
                                    </a>
                                </div>
                            </details>
                        @endif
                        <button type="button" id="open-logout-modal-btn" class="rounded-lg bg-white/10 px-3 py-2 text-xs font-semibold text-white transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-400">
                            Keluar
                        </button>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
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
    @auth
    <!-- Modal Konfirmasi Keluar -->
    <div id="logout-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="logout-modal-title" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 p-5 backdrop-blur-md transition-opacity duration-150">
        <div id="logout-modal-card" class="w-full max-w-[20rem] scale-95 rounded-3xl border border-slate-200/80 bg-white/95 p-6 text-center opacity-0 shadow-[0_24px_60px_-15px_rgba(0,0,0,0.35)] backdrop-blur-xl transition-all duration-150 dark:border-white/10 dark:bg-navy-900/95">
            <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full border border-rose-200/80 bg-rose-50 text-rose-600 dark:border-rose-500/25 dark:bg-rose-500/10 dark:text-rose-400">
                <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                </svg>
            </div>
            <h2 id="logout-modal-title" class="mt-4 text-base font-bold tracking-tight text-navy-900 dark:text-white">
                Keluar dari akun?
            </h2>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                Apakah Anda yakin ingin keluar?
            </p>
            <div class="mt-5 grid grid-cols-2 gap-2.5">
                <button type="button" id="cancel-logout-btn" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-white/10 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-white/10">
                    Batal
                </button>
                <button type="button" id="confirm-logout-btn" class="inline-flex items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-rose-600/25 transition hover:bg-rose-500">
                    Ya
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Aksi Umum (Simpan / Ubah / Hapus) -->
    <div id="action-confirm-modal" role="dialog" aria-modal="true" aria-labelledby="action-modal-title" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 p-5 backdrop-blur-md transition-opacity duration-150">
        <div id="action-modal-card" class="w-full max-w-[20rem] scale-95 rounded-3xl border border-slate-200/80 bg-white/95 p-6 text-center opacity-0 shadow-[0_24px_60px_-15px_rgba(0,0,0,0.35)] backdrop-blur-xl transition-all duration-150 dark:border-white/10 dark:bg-navy-900/95">
            <div id="action-modal-icon" class="mx-auto flex h-11 w-11 items-center justify-center rounded-full border border-teal-200/80 bg-teal-50 text-teal-600 dark:border-teal-500/25 dark:bg-teal-500/10 dark:text-teal-400">
                <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <h2 id="action-modal-title" class="mt-4 text-base font-bold tracking-tight text-navy-900 dark:text-white">
                Konfirmasi
            </h2>
            <p id="action-modal-message" class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                Apakah Anda yakin ingin melanjutkan?
            </p>
            <div class="mt-5 grid grid-cols-2 gap-2.5">
                <button type="button" id="cancel-action-btn" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-white/10 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-white/10">
                    Batal
                </button>
                <button type="button" id="confirm-action-btn" class="inline-flex items-center justify-center rounded-xl bg-teal-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-teal-600/25 transition hover:bg-teal-500">
                    Ya
                </button>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            const openBtn = document.getElementById('open-logout-modal-btn');
            const modal = document.getElementById('logout-confirm-modal');
            const card = document.getElementById('logout-modal-card');
            const cancelBtn = document.getElementById('cancel-logout-btn');
            const confirmBtn = document.getElementById('confirm-logout-btn');
            const logoutForm = document.getElementById('logout-form');

            if (openBtn && modal && card && cancelBtn && confirmBtn && logoutForm) {
                const openModal = () => {
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    requestAnimationFrame(() => {
                        card.classList.remove('scale-95', 'opacity-0');
                        card.classList.add('scale-100', 'opacity-100');
                    });
                    cancelBtn.focus();
                };

                const closeModal = () => {
                    card.classList.remove('scale-100', 'opacity-100');
                    card.classList.add('scale-95', 'opacity-0');
                    setTimeout(() => {
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                    }, 140);
                };

                openBtn.addEventListener('click', openModal);
                cancelBtn.addEventListener('click', closeModal);
                confirmBtn.addEventListener('click', () => logoutForm.submit());
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
                });
            }

            // Reusable Action Confirm Modal (data-confirm-title on <form>)
            const actionModal = document.getElementById('action-confirm-modal');
            const actionCard = document.getElementById('action-modal-card');
            const actionIcon = document.getElementById('action-modal-icon');
            const actionTitle = document.getElementById('action-modal-title');
            const actionMessage = document.getElementById('action-modal-message');
            const cancelActionBtn = document.getElementById('cancel-action-btn');
            const confirmActionBtn = document.getElementById('confirm-action-btn');
            let pendingForm = null;
            let pendingSubmitter = null;

            if (actionModal && actionCard && actionIcon && actionTitle && actionMessage && cancelActionBtn && confirmActionBtn) {
                const openActionModal = (form, submitter = null) => {
                    pendingForm = form;
                    pendingSubmitter = submitter;
                    const src = (submitter && submitter.dataset.confirmTitle) ? submitter.dataset : form.dataset;
                    const isDanger = (src.confirmTone || form.dataset.confirmTone) === 'danger';
                    actionTitle.textContent = src.confirmTitle || form.dataset.confirmTitle || 'Konfirmasi';
                    actionMessage.textContent = src.confirmMessage || form.dataset.confirmMessage || 'Apakah Anda yakin?';
                    confirmActionBtn.textContent = src.confirmOk || form.dataset.confirmOk || 'Ya';

                    if (isDanger) {
                        actionIcon.className = 'mx-auto flex h-11 w-11 items-center justify-center rounded-full border border-rose-200/80 bg-rose-50 text-rose-600 dark:border-rose-500/25 dark:bg-rose-500/10 dark:text-rose-400';
                        actionIcon.innerHTML = '<svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>';
                        confirmActionBtn.className = 'inline-flex items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-rose-600/25 transition hover:bg-rose-500';
                    } else {
                        actionIcon.className = 'mx-auto flex h-11 w-11 items-center justify-center rounded-full border border-teal-200/80 bg-teal-50 text-teal-600 dark:border-teal-500/25 dark:bg-teal-500/10 dark:text-teal-400';
                        actionIcon.innerHTML = '<svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>';
                        confirmActionBtn.className = 'inline-flex items-center justify-center rounded-xl bg-teal-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm shadow-teal-600/25 transition hover:bg-teal-500';
                    }

                    actionModal.classList.remove('hidden');
                    actionModal.classList.add('flex');
                    requestAnimationFrame(() => {
                        actionCard.classList.remove('scale-95', 'opacity-0');
                        actionCard.classList.add('scale-100', 'opacity-100');
                    });
                    cancelActionBtn.focus();
                };

                const closeActionModal = () => {
                    actionCard.classList.remove('scale-100', 'opacity-100');
                    actionCard.classList.add('scale-95', 'opacity-0');
                    setTimeout(() => {
                        actionModal.classList.add('hidden');
                        actionModal.classList.remove('flex');
                        pendingForm = null;
                        pendingSubmitter = null;
                    }, 140);
                };

                document.querySelectorAll('form[data-confirm-title]').forEach((form) => {
                    form.addEventListener('submit', (e) => {
                        if (form.dataset.confirmed === 'true') return;
                        e.preventDefault();
                        if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
                            return;
                        }
                        openActionModal(form, e.submitter || null);
                    });
                });

                cancelActionBtn.addEventListener('click', closeActionModal);
                confirmActionBtn.addEventListener('click', () => {
                    if (!pendingForm) return;
                    const formToSubmit = pendingForm;
                    const submitterToUse = pendingSubmitter;
                    formToSubmit.dataset.confirmed = 'true';
                    closeActionModal();
                    if (submitterToUse && typeof formToSubmit.requestSubmit === 'function') {
                        formToSubmit.requestSubmit(submitterToUse);
                    } else {
                        if (submitterToUse && submitterToUse.name) {
                            const hidden = document.createElement('input');
                            hidden.type = 'hidden';
                            hidden.name = submitterToUse.name;
                            hidden.value = submitterToUse.value;
                            formToSubmit.appendChild(hidden);
                        }
                        formToSubmit.submit();
                    }
                });

                actionModal.addEventListener('click', (e) => {
                    if (e.target === actionModal) closeActionModal();
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !actionModal.classList.contains('hidden')) {
                        closeActionModal();
                    }
                });
            }
        });
    </script>
    @endauth
</body>
</html>
