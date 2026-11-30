@extends('layouts.voluncampus')

@section('title', 'SIVOCUS - Masuk')

@section('body')
<main class="mobile-viewport flex min-h-screen flex-col bg-softbg dark:bg-slate-950">
    <header class="relative overflow-hidden bg-navy-900 px-6 pb-12 pt-12 text-center text-white dark:bg-navy-950">
        <div class="absolute right-4 top-4 z-20">
            <x-theme-toggle />
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(45,212,191,0.12),transparent_65%)]"></div>
        {{-- Aksen satu awan Mega Mendung utuh di pojok kiri & kanan header khusus layar HP/tablet --}}
        <img aria-hidden="true" src="{{ asset('images/mega-mendung-single-dark.png') }}" alt="" class="pointer-events-none absolute -left-14 -top-4 w-44 select-none opacity-[0.16] lg:hidden">
        <img aria-hidden="true" src="{{ asset('images/mega-mendung-single-dark.png') }}" alt="" class="pointer-events-none absolute -bottom-3 -right-14 w-44 -scale-x-100 select-none opacity-[0.16] lg:hidden">
        <div class="relative z-10 flex flex-col items-center">
            <img src="{{ asset('images/uinssc-emblem.png') }}?v=2" alt="Logo UINSSC" class="mb-3 h-14 w-auto object-contain drop-shadow-sm">
            <h1 class="inline-block bg-gradient-to-r from-amber-300 via-amber-100 to-emerald-400 bg-clip-text text-4xl font-extrabold tracking-tight text-transparent sm:text-5xl">SIVOCUS</h1>
            <p class="mt-2 text-sm text-slate-300">Sistem Informasi Volunteer Kampus UINSSC</p>
        </div>
    </header>

    <div class="relative -mt-5 flex flex-1 flex-col overflow-hidden rounded-t-[2rem] bg-softbg px-5 pt-7 sm:px-7 dark:bg-slate-950">
        {{-- Ornamen Batik Mega Mendung Cirebon asli, simetris & menyatu halus di sisi kiri dan kanan --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 hidden w-[30%] max-w-[340px] items-center justify-start select-none [mask-image:linear-gradient(to_right,black_35%,transparent_100%)] lg:flex">
            <img src="{{ asset('images/mega-mendung-light.png') }}" alt="" class="h-[88%] w-full object-contain object-left opacity-[0.16] dark:hidden">
            <img src="{{ asset('images/mega-mendung-dark.png') }}" alt="" class="hidden h-[88%] w-full object-contain object-left opacity-[0.20] dark:block">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 hidden w-[30%] max-w-[340px] -scale-x-100 items-center justify-start select-none [mask-image:linear-gradient(to_right,black_35%,transparent_100%)] lg:flex">
            <img src="{{ asset('images/mega-mendung-light.png') }}" alt="" class="h-[88%] w-full object-contain object-left opacity-[0.16] dark:hidden">
            <img src="{{ asset('images/mega-mendung-dark.png') }}" alt="" class="hidden h-[88%] w-full object-contain object-left opacity-[0.20] dark:block">
        </div>

        <div class="relative z-10 mx-auto w-full max-w-xl">
        <div class="mb-6">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-teal-600 dark:text-teal-400">Portal SIVOCUS</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-navy-900 dark:text-white">Selamat datang</h2>
            <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-400">Masuk menggunakan akun Portal Kampus UINSSC. Sistem akan membuka fitur sesuai role akun kamu.</p>
        </div>

        <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-[0_16px_40px_rgba(11,29,51,0.08)] sm:p-6 dark:border-slate-800 dark:bg-slate-900 dark:shadow-none">
            @if($errors->any())
                <div role="alert" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/40 dark:text-rose-300">
                    {{ $errors->first() }}
                </div>
            @endif
            @if(session('success'))
                <div role="status" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.authenticate') }}" method="POST" class="space-y-4" x-data="{ showPassword: false }">
                @csrf
                <div>
                    <label for="login-identifier" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">NIM / Email / Username Portal Kampus</label>
                    <input id="login-identifier" type="text" name="identifier" value="{{ old('identifier') }}" required autocomplete="username" placeholder="Masukkan akun Portal Kampus" class="w-full rounded-xl border border-slate-200 bg-inputbg px-4 py-3.5 text-sm text-navy-900 placeholder:text-slate-500 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-100 dark:placeholder:text-slate-400">
                </div>
                <div>
                    <label for="login-password" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Password</label>
                    <div class="flex items-center rounded-xl border border-slate-200 bg-inputbg focus-within:border-teal-500 focus-within:ring-2 focus-within:ring-teal-500/30 dark:border-slate-700 dark:bg-slate-800/80">
                        <input id="login-password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="Masukkan password" class="min-w-0 flex-1 border-0 bg-transparent px-4 py-3.5 text-sm text-navy-900 placeholder:text-slate-500 focus:outline-none focus:ring-0 dark:text-slate-100 dark:placeholder:text-slate-400">
                        <button type="button" @click="showPassword = ! showPassword" :aria-pressed="showPassword.toString()" class="flex items-center gap-1.5 shrink-0 rounded-lg px-3 py-2 text-xs font-semibold text-teal-700 hover:text-teal-900 hover:bg-teal-50/50 transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-600 dark:text-teal-400 dark:hover:text-teal-300 dark:hover:bg-teal-950/40">
                            <!-- Eye Open Icon (ketika showPassword = true) -->
                            <svg x-show="showPassword" x-cloak aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <!-- Eye Closed / Slash Icon (ketika showPassword = false) -->
                            <svg x-show="!showPassword" aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                            <span x-text="showPassword ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                        </button>
                    </div>
                </div>
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-teal-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-teal-600/20 transition hover:bg-teal-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600">
                    Masuk
                    <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"/></svg>
                </button>
            </form>

        </section>

        <p class="mt-5 px-2 text-center text-xs leading-5 text-slate-500 dark:text-slate-400">
            Pastikan akun sudah memiliki role yang sesuai. Jika tidak bisa masuk, hubungi administrator kampus.
        </p>
        </div>

        {{-- Footer & bingkai Mega Mendung bagian bawah yang seimbang (elegan di HP & rapi di desktop) --}}
        <footer class="relative z-10 -mx-5 mt-auto overflow-hidden px-5 pb-6 pt-10 text-center sm:-mx-7 sm:px-7">
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-[radial-gradient(ellipse_75%_90%_at_50%_100%,rgba(20,184,166,0.10),transparent_72%)] dark:bg-[radial-gradient(ellipse_75%_90%_at_50%_100%,rgba(45,212,191,0.10),transparent_72%)] lg:hidden"></div>
            <img aria-hidden="true" src="{{ asset('images/mega-mendung-single-light.png') }}" alt="" class="pointer-events-none absolute -bottom-3 -left-12 w-44 select-none opacity-[0.15] dark:hidden lg:hidden">
            <img aria-hidden="true" src="{{ asset('images/mega-mendung-single-dark.png') }}" alt="" class="pointer-events-none absolute -bottom-3 -left-12 hidden w-44 select-none opacity-[0.17] dark:block lg:dark:hidden">
            <img aria-hidden="true" src="{{ asset('images/mega-mendung-single-light.png') }}" alt="" class="pointer-events-none absolute -bottom-3 -right-12 w-44 -scale-x-100 select-none opacity-[0.15] dark:hidden lg:hidden">
            <img aria-hidden="true" src="{{ asset('images/mega-mendung-single-dark.png') }}" alt="" class="pointer-events-none absolute -bottom-3 -right-12 hidden w-44 -scale-x-100 select-none opacity-[0.17] dark:block lg:dark:hidden">

            <div class="relative z-10 flex flex-col items-center gap-1">
                <span class="h-px w-10 rounded-full bg-teal-500/30"></span>
                <p class="mt-2 text-[11px] font-semibold tracking-wide text-slate-600 dark:text-slate-300">UIN Siber Syekh Nurjati Cirebon</p>
                <p class="text-[10px] text-slate-400 dark:text-slate-500">© 2026 SIVOCUS · Didukung oleh Bridge API v2</p>
            </div>
        </footer>
    </div>
</main>
@endsection
