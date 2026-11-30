@extends('layouts.app')

@section('title', match($page) {
    'status' => 'Status Pendaftaran',
    'schedule' => 'Jadwal Wawancara',
    default => 'Beranda Mahasiswa',
})

@section('content')
<div class="mx-auto w-full max-w-7xl space-y-8">
    @if($page === 'home')
    <header class="relative overflow-hidden rounded-3xl bg-navy-900 p-5 text-white shadow-lg shadow-navy-900/10 sm:p-6">
        <div aria-hidden="true" class="absolute -right-10 -top-12 h-40 w-40 rounded-full bg-teal-500/10"></div>
        <div class="relative flex items-center justify-between gap-4">
            <div class="min-w-0">
                <p class="text-sm font-medium text-slate-300">Selamat datang kembali</p>
                <h1 class="mt-1 truncate text-2xl font-extrabold tracking-tight">{{ $user->name }}</h1>
                <p class="mt-1 text-sm text-slate-300">{{ $user->nim }}</p>
            </div>
            <x-profile-avatar :user="$user" size="h-12 w-12" fallback-class="bg-teal-500 text-base font-extrabold text-white" />
        </div>
        <div class="relative mt-5 grid grid-cols-2 gap-3 sm:max-w-lg">
            <div class="rounded-2xl bg-white/10 p-3.5">
                <p class="text-xs font-medium text-slate-300">Pendaftaran kamu</p>
                <p class="mt-1 text-lg font-extrabold">{{ $applications->count() }} kegiatan</p>
            </div>
            <div class="rounded-2xl bg-white/10 p-3.5">
                <p class="text-xs font-medium text-slate-300">Total pendaftar</p>
                <p class="mt-1 text-lg font-extrabold">{{ $totalApplicants }} <span class="text-sm font-medium text-slate-300">orang</span></p>
            </div>
        </div>
    </header>

    <section aria-labelledby="event-heading">
        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-400">Kesempatan terbaru</p>
                <h2 id="event-heading" class="mt-1 text-xl font-extrabold text-navy-900 dark:text-white">Kegiatan Volunteer</h2>
            </div>
            <span class="shrink-0 text-xs font-medium text-slate-500 dark:text-slate-400">{{ $openRegistrationCount }} pendaftaran dibuka</span>
        </div>

        @if($events->isNotEmpty())
            <div class="space-y-3">
                @foreach($events as $event)
                    @php
                        $application = $applications->get($event->id);
                        $registrationStatus = $event->registrationStatus();
                    @endphp
                    <article class="group rounded-2xl border border-slate-200 bg-white transition duration-200 hover:border-teal-500/50 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-500/50">
                        <a href="{{ route('mahasiswa.events.show', ['event' => $event->slug]) }}" class="flex items-center justify-between gap-4 p-4 sm:px-5">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-bold text-navy-900 group-hover:text-teal-700 sm:text-base dark:text-white dark:group-hover:text-teal-400">{{ $event->title }}</span>
                                <span class="mt-1 block truncate text-xs text-slate-500 dark:text-slate-400">
                                    {{ $event->registration_start->format('d M Y') }} – {{ $event->registration_end->format('d M Y') }}
                                    · {{ $event->target_quota }} orang · {{ $event->divisions->count() }} divisi
                                </span>
                            </span>
                            <span class="flex shrink-0 items-center gap-2.5">
                                <span class="rounded-full {{ $application ? 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' : ($registrationStatus === 'open' ? 'bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300') }} px-2.5 py-1 text-[10px] font-bold sm:text-xs">
                                    {{ $application ? 'Terdaftar' : match($registrationStatus) { 'upcoming' => 'Segera dibuka', 'closed' => 'Ditutup', default => 'Dibuka' } }}
                                </span>
                                <svg aria-hidden="true" class="h-4 w-4 text-slate-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-teal-600 dark:text-slate-500 dark:group-hover:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border border-slate-200 bg-white px-5 py-8 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h3 class="font-bold text-navy-900 dark:text-white">Belum ada kegiatan dibuka</h3>
                <p class="mt-1 text-sm leading-6 text-slate-500 dark:text-slate-400">Kegiatan volunteer baru akan muncul di sini saat pendaftaran dibuka.</p>
            </div>
        @endif
    </section>
    @endif

    @if($page === 'status')
    <section id="status" aria-labelledby="status-heading" class="scroll-mt-24 space-y-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-400">Pantau prosesmu</p>
            <h2 id="status-heading" class="mt-1 text-xl font-extrabold text-navy-900 dark:text-white">Status Pendaftaran</h2>
        </div>

        @forelse($applications as $application)
            @php
                $badge = $application->status_badge;
                $berkasSelesai = in_array($application->status, ['lolos_berkas', 'menunggu_wawancara', 'lolos_wawancara', 'tidak_lolos_wawancara']);
                $wawancaraSelesai = in_array($application->status, ['menunggu_wawancara', 'lolos_wawancara', 'tidak_lolos_wawancara']);
            @endphp
            <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-start dark:border-slate-800">
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ $application->event->title }}</p>
                        <h3 class="mt-1 text-base font-extrabold text-navy-900 dark:text-white">Nomor pendaftaran</h3>
                        <p class="mt-1 break-all font-mono text-sm font-bold text-teal-700 dark:text-teal-400">{{ $application->registration_number }}</p>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Dikirim {{ $application->created_at->format('d M Y, H:i') }} WIB</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $application->faculty ?: 'Fakultas belum diisi' }} · {{ $application->study_program }}</p>
                    </div>
                    <span class="w-fit rounded-full border px-3 py-1.5 text-xs font-bold {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                </div>

                <ol class="mt-5 grid gap-5 md:grid-cols-3">
                    <li class="flex gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700 dark:bg-emerald-950/80 dark:text-emerald-300">✓</span>
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-navy-900 dark:text-white">Pendaftaran terkirim</h4>
                            <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">Pilihan utama: {{ $application->firstChoiceDivision->name }}@if($application->secondChoiceDivision) · Cadangan: {{ $application->secondChoiceDivision->name }}@endif</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span @class(['flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold', 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/80 dark:text-emerald-300' => $berkasSelesai, 'bg-rose-100 text-rose-700 dark:bg-rose-950/80 dark:text-rose-300' => $application->status === 'tidak_lolos_berkas', 'bg-amber-100 text-amber-700 dark:bg-amber-950/80 dark:text-amber-300' => ! $berkasSelesai && $application->status !== 'tidak_lolos_berkas'])>
                            {{ $berkasSelesai ? '✓' : ($application->status === 'tidak_lolos_berkas' ? '!' : '02') }}
                        </span>
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-navy-900 dark:text-white">Seleksi berkas</h4>
                            @if($application->status === 'menunggu_berkas')
                                <p class="mt-1 text-xs leading-5 text-slate-600 dark:text-slate-400">Berkas kamu sedang diperiksa oleh panitia.</p>
                            @elseif($application->status === 'tidak_lolos_berkas')
                                <p class="mt-1 text-xs leading-5 text-rose-700 dark:text-rose-400">Berkas belum memenuhi kriteria seleksi.</p>
                                @if($application->berkas_review_notes)
                                    <p class="mt-2 rounded-xl bg-rose-50 p-3 text-xs leading-5 text-rose-800 dark:bg-rose-950/40 dark:text-rose-300"><strong>Catatan panitia:</strong> {{ $application->berkas_review_notes }}</p>
                                @endif
                            @else
                                <p class="mt-1 text-xs leading-5 text-emerald-700 dark:text-emerald-400">Kamu lolos seleksi berkas.</p>
                            @endif
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span @class(['flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-bold', 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/80 dark:text-emerald-300' => $application->status === 'lolos_wawancara', 'bg-teal-100 text-teal-700 dark:bg-teal-950/80 dark:text-teal-300' => $wawancaraSelesai && $application->status === 'menunggu_wawancara', 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' => in_array($application->status, ['tidak_lolos_berkas', 'tidak_lolos_wawancara']) || ! $wawancaraSelesai])>
                            {{ $application->status === 'lolos_wawancara' ? '✓' : ($application->status === 'tidak_lolos_wawancara' ? '—' : '03') }}
                        </span>
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-navy-900 dark:text-white">Tahap wawancara</h4>
                            @if($application->status === 'menunggu_wawancara')
                                <p class="mt-1 text-xs leading-5 text-slate-600 dark:text-slate-400">Kamu lolos berkas. Silakan cek informasi jadwal di bawah.</p>
                            @elseif($application->status === 'lolos_wawancara')
                                <p class="mt-1 text-xs leading-5 text-emerald-700 dark:text-emerald-400">Selamat, kamu diterima di {{ $application->firstChoiceDivision->name }}.</p>
                            @elseif($application->status === 'tidak_lolos_wawancara')
                                <p class="mt-1 text-xs leading-5 text-slate-600 dark:text-slate-400">Terima kasih sudah mengikuti proses seleksi.</p>
                            @else
                                <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">Informasi wawancara tersedia setelah seleksi berkas.</p>
                            @endif
                        </div>
                    </li>
                </ol>
            </article>
        @empty
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm font-bold text-navy-900 dark:text-white">Belum ada pendaftaran</p>
                <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-400">Daftar kegiatan yang kamu minati. Status seleksi akan ditampilkan di bagian ini.</p>
            </div>
        @endforelse
    </section>
    @endif

    @if($page === 'schedule')
    <section id="jadwal" aria-labelledby="schedule-heading" class="scroll-mt-24 space-y-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-400">Tahap berikutnya</p>
            <h2 id="schedule-heading" class="mt-1 text-xl font-extrabold text-navy-900 dark:text-white">Jadwal Interview</h2>
        </div>

        @php
            $scheduledApplications = $applications->filter(fn ($application) => $application->interview);
        @endphp
        @forelse($scheduledApplications as $application)
            <article class="rounded-3xl bg-navy-900 p-5 text-white shadow-lg shadow-navy-900/10 sm:p-6 dark:bg-navy-950 dark:border dark:border-slate-800">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-slate-300">{{ $application->event->title }}</p>
                        <h3 class="mt-1 text-base font-extrabold">Wawancara Volunteer</h3>
                    </div>
                    <span class="shrink-0 rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-teal-300">{{ ucfirst($application->interview->method) }}</span>
                </div>
                <dl class="mt-5 grid gap-3 sm:grid-cols-2">
                    <div class="flex gap-3 rounded-2xl bg-white/10 p-3.5">
                        <dt class="w-16 shrink-0 text-xs text-slate-300">Waktu</dt>
                        <dd class="text-sm font-semibold">{{ $application->interview->scheduled_at->format('l, d M Y · H:i') }} WIB</dd>
                    </div>
                    <div class="flex gap-3 rounded-2xl bg-white/10 p-3.5">
                        <dt class="w-16 shrink-0 text-xs text-slate-300">Lokasi</dt>
                        <dd class="break-words text-sm font-semibold">{{ $application->interview->location_details }}</dd>
                    </div>
                </dl>
                <p class="mt-4 text-xs leading-5 text-slate-300">Datang 15 menit lebih awal dan siapkan diri untuk sesi wawancara.</p>
            </article>
        @empty
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm font-bold text-navy-900 dark:text-white">Belum ada jadwal</p>
                <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-400">Jadwal wawancara akan muncul di sini setelah ditentukan oleh panitia.</p>
            </div>
        @endforelse
    </section>
    @endif
</div>
@endsection
