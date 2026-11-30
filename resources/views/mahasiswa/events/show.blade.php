@extends('layouts.app')

@section('title', $event->title . ' - Detail Kegiatan Volunteer')

@section('content')
<div class="mx-auto w-full max-w-4xl space-y-6">
    <!-- Navigasi Kembali -->
    <div>
        <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-navy-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
            <svg aria-hidden="true" class="h-4 w-4 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/>
            </svg>
            Kembali ke Daftar Kegiatan
        </a>
    </div>

    <!-- Banner Penuh Responsif -->
    @if($event->banner_image)
        <div class="relative w-full overflow-hidden rounded-3xl border border-slate-200 bg-slate-900 shadow-sm dark:border-slate-800">
            <!-- Background blur fill for any letterbox / irregular aspect ratios -->
            <div class="absolute inset-0 z-0 bg-cover bg-center blur-2xl opacity-40 scale-110 pointer-events-none" style="background-image: url('{{ asset('storage/' . $event->banner_image) }}');"></div>
            
            <!-- Main image: flex center, max height responsive, fills nicely without being distorted -->
            <div class="relative z-10 flex w-full items-center justify-center min-h-[220px] max-h-[520px] py-2 sm:py-4">
                <img src="{{ asset('storage/' . $event->banner_image) }}" alt="Banner {{ $event->title }}" class="max-h-[500px] w-auto max-w-full rounded-2xl object-contain drop-shadow-md">
            </div>
        </div>
    @endif

    <!-- Header & Info Utama Event -->
    <article class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-5 dark:border-slate-800">
            <div class="space-y-1">
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-400">Detail Kegiatan</p>
                <h1 class="text-2xl font-black text-navy-900 sm:text-3xl dark:text-white">{{ $event->title }}</h1>
            </div>

            <div>
                <span class="inline-flex items-center rounded-full px-3.5 py-1.5 text-xs font-bold {{ $application ? 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' : ($registrationStatus === 'open' ? 'bg-teal-50 text-teal-700 ring-1 ring-teal-600/20 dark:bg-teal-950/60 dark:text-teal-300 dark:ring-teal-500/30' : ($registrationStatus === 'upcoming' ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20 dark:bg-amber-950/60 dark:text-amber-300 dark:ring-amber-500/30' : 'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20 dark:bg-rose-950/60 dark:text-rose-300 dark:ring-rose-500/30')) }}">
                    {{ $application ? 'Sudah Terdaftar' : match($registrationStatus) { 'upcoming' => 'Segera Dibuka', 'closed' => 'Pendaftaran Ditutup', default => 'Pendaftaran Dibuka' } }}
                </span>
            </div>
        </div>

        <!-- Deskripsi Lengkap -->
        <div>
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">Tentang Kegiatan</h2>
            <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700 sm:text-base dark:text-slate-300">
                {{ $event->description ?: 'Deskripsi kegiatan belum tersedia.' }}
            </div>
        </div>

        <!-- Grid Ringkasan Periode & Kuota -->
        <dl class="grid grid-cols-1 gap-4 rounded-2xl bg-softbg p-5 sm:grid-cols-3 dark:bg-slate-950/60">
            <div class="space-y-1">
                <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Periode Pendaftaran</dt>
                <dd class="text-sm font-bold text-navy-900 dark:text-white">
                    {{ $event->registration_start->format('d M Y') }} – {{ $event->registration_end->format('d M Y') }}
                </dd>
            </div>

            <div class="space-y-1">
                <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Jadwal Pelaksanaan</dt>
                <dd class="text-sm font-bold text-navy-900 dark:text-white">
                    @if($event->event_start && $event->event_end)
                        {{ $event->event_start->format('d M Y H:i') }} – {{ $event->event_end->format('d M Y H:i') }}
                    @else
                        Akan diumumkan
                    @endif
                </dd>
            </div>

            <div class="space-y-1">
                <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Target Kuota</dt>
                <dd class="text-sm font-bold text-navy-900 dark:text-white">{{ $event->target_quota }} orang</dd>
            </div>
        </dl>

        <!-- Divisi yang Dibutuhkan -->
        <div class="space-y-3">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">Divisi yang Tersedia ({{ $event->divisions->count() }})</h2>
            @if($event->divisions->isNotEmpty())
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach($event->divisions as $division)
                        <div class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50/70 p-3.5 dark:border-slate-800 dark:bg-slate-800/60">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-xs font-bold text-teal-800 dark:bg-teal-950 dark:text-teal-300">
                                {{ $loop->iteration }}
                            </span>
                            <span class="text-sm font-bold text-navy-900 dark:text-white">{{ $division->name }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-200 p-4 text-center text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                    Belum ada divisi yang dicantumkan untuk kegiatan ini.
                </div>
            @endif
        </div>

        <!-- Tombol Aksi / Pendaftaran -->
        <div class="border-t border-slate-100 pt-6 dark:border-slate-800">
            @if($application)
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-teal-200 bg-teal-50/50 p-4 dark:border-teal-900/60 dark:bg-teal-950/30">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-teal-800 dark:text-teal-300">Status Pendaftaran Kamu</p>
                        <p class="mt-0.5 text-sm font-semibold text-slate-700 dark:text-slate-300">Kamu sudah mendaftar pada kegiatan ini.</p>
                    </div>
                    <a href="{{ route('mahasiswa.status') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-teal-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-600">
                        Lihat Status & Hasil
                        <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            @elseif($registrationStatus === 'open' && $event->divisions->isNotEmpty())
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Tertarik bergabung?</p>
                        <p class="text-sm font-bold text-navy-900 dark:text-white">Siapkan berkas dan daftar sekarang sebelum kuota penuh.</p>
                    </div>
                    <a href="{{ route('mahasiswa.register', ['event' => $event->slug]) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-teal-600/20 transition hover:bg-teal-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600">
                        Daftar Volunteer Sekarang
                        <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"/></svg>
                    </a>
                </div>
            @elseif($registrationStatus === 'upcoming')
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-center dark:border-amber-900/60 dark:bg-amber-950/40">
                    <p class="text-sm font-bold text-amber-900 dark:text-amber-300">Pendaftaran Belum Dibuka</p>
                    <p class="mt-1 text-xs text-amber-700 dark:text-amber-400">Pendaftaran akan dibuka pada {{ $event->registration_start->format('d M Y H:i') }}. Pantau terus halaman ini.</p>
                </div>
            @elseif($registrationStatus === 'closed')
                <div class="rounded-2xl border border-slate-200 bg-slate-100 p-4 text-center dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm font-bold text-slate-700 dark:text-slate-300">Pendaftaran Telah Ditutup</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Masa pendaftaran untuk kegiatan ini telah berakhir pada {{ $event->registration_end->format('d M Y') }}.</p>
                </div>
            @else
                <div class="rounded-2xl border border-slate-200 bg-slate-100 p-4 text-center dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-sm font-bold text-slate-700 dark:text-slate-300">Pendaftaran Belum Tersedia</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Informasi divisi atau pendaftaran kegiatan sedang dipersiapkan oleh panitia.</p>
                </div>
            @endif
        </div>
    </article>
</div>
@endsection
