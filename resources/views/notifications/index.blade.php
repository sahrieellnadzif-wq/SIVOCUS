@extends('layouts.app')

@section('title', 'Pusat Notifikasi - SIVOCUS')

@section('content')
@php
    $dashboardRoute = $user->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard');
    $roleLabel = $user->isAdmin() ? 'Administrator / Panitia' : 'Mahasiswa';

    $categoryStyles = [
        'registration' => [
            'bg' => 'bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800/70',
            'label' => 'Pendaftaran Baru',
        ],
        'berkas_lolos' => [
            'bg' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800/70',
            'label' => 'Seleksi Berkas',
        ],
        'berkas_ditolak' => [
            'bg' => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800/70',
            'label' => 'Seleksi Berkas',
        ],
        'wawancara_jadwal' => [
            'bg' => 'bg-violet-50 text-violet-700 border-violet-200 dark:bg-violet-950/60 dark:text-violet-300 dark:border-violet-800/70',
            'label' => 'Jadwal Wawancara',
        ],
        'hasil_diterima' => [
            'bg' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800/70',
            'label' => 'Keputusan Final',
        ],
        'hasil_ditolak' => [
            'bg' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
            'label' => 'Keputusan Final',
        ],
        'event_baru' => [
            'bg' => 'bg-teal-50 text-teal-700 border-teal-200 dark:bg-teal-950/60 dark:text-teal-300 dark:border-teal-800/70',
            'label' => 'Kegiatan Baru',
        ],
    ];
@endphp

<div class="mx-auto w-full max-w-4xl space-y-5 sm:space-y-6">
    <!-- Top Header -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0 space-y-1.5">
                <a href="{{ $dashboardRoute }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-700 transition hover:text-teal-800 dark:text-teal-400 dark:hover:text-teal-300">
                    <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Dashboard
                </a>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-extrabold tracking-tight text-navy-900 dark:text-white sm:text-2xl">
                        Pusat Notifikasi
                    </h1>
                    @if($unreadCount > 0)
                        <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-bold text-rose-700 dark:bg-rose-950/70 dark:text-rose-300">
                            {{ $unreadCount }} belum dibaca
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
                            Semua sudah dibaca
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 sm:text-sm">
                    Pembaruan aktivitas dan status seleksi untuk akun <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $roleLabel }}</span>.
                </p>
            </div>

            @if($unreadCount > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-teal-200 bg-teal-50 px-4 py-2.5 text-xs font-bold text-teal-800 transition hover:bg-teal-100 dark:border-teal-800/80 dark:bg-teal-950/50 dark:text-teal-300 dark:hover:bg-teal-900/50 sm:w-auto">
                        <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        <!-- Filter Tabs (Responsive for Mobile & Desktop) -->
        <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4 dark:border-slate-800">
            <a href="{{ route('notifications.index', ['filter' => 'all']) }}"
               @class([
                   'inline-flex flex-1 items-center justify-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition sm:flex-none sm:text-sm',
                   'bg-navy-900 text-white shadow-sm dark:bg-teal-600 dark:text-white' => $filter === 'all',
                   'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700' => $filter !== 'all',
               ])>
                <span>Semua</span>
                <span @class([
                    'rounded-full px-2 py-0.5 text-[11px] font-extrabold',
                    'bg-white/20 text-white' => $filter === 'all',
                    'bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200' => $filter !== 'all',
                ])>{{ $totalCount }}</span>
            </a>

            <a href="{{ route('notifications.index', ['filter' => 'unread']) }}"
               @class([
                   'inline-flex flex-1 items-center justify-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition sm:flex-none sm:text-sm',
                   'bg-navy-900 text-white shadow-sm dark:bg-teal-600 dark:text-white' => $filter === 'unread',
                   'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700' => $filter !== 'unread',
               ])>
                <span>Belum Dibaca</span>
                <span @class([
                    'rounded-full px-2 py-0.5 text-[11px] font-extrabold',
                    'bg-white/20 text-white' => $filter === 'unread',
                    'bg-rose-100 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300' => $filter !== 'unread' && $unreadCount > 0,
                    'bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200' => $filter !== 'unread' && $unreadCount === 0,
                ])>{{ $unreadCount }}</span>
            </a>
        </div>
    </div>

    <!-- Notification List -->
    @if($notifications->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900 sm:py-16">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                <svg aria-hidden="true" class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
            </div>
            <h2 class="mt-4 text-base font-bold text-navy-900 dark:text-white sm:text-lg">
                {{ $filter === 'unread' ? 'Tidak ada notifikasi yang belum dibaca' : 'Belum ada notifikasi saat ini' }}
            </h2>
            <p class="mx-auto mt-1.5 max-w-md text-xs text-slate-500 dark:text-slate-400 sm:text-sm">
                @if($filter === 'unread')
                    Semua pembaruan sudah Anda baca. Anda tetap dapat melihat riwayat lengkap di tab Semua.
                @elseif($user->isAdmin())
                    Notifikasi akan muncul otomatis setiap kali ada pendaftar volunteer baru yang mengirim berkas.
                @else
                    Notifikasi akan muncul otomatis saat ada kegiatan baru, hasil seleksi berkas, jadwal wawancara, atau pengumuman akhir.
                @endif
            </p>
            <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5">
                @if($filter === 'unread' && $totalCount > 0)
                    <a href="{{ route('notifications.index', ['filter' => 'all']) }}" class="inline-flex items-center rounded-xl bg-navy-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-navy-800 dark:bg-teal-600 dark:hover:bg-teal-500">
                        Lihat Semua Notifikasi
                    </a>
                @endif
                <a href="{{ $dashboardRoute }}" class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    @else
        <div class="space-y-3">
            @foreach($notifications as $notification)
                @php
                    $data = $notification->data;
                    $isUnread = $notification->unread();
                    $category = $data['category'] ?? 'event_baru';
                    $style = $categoryStyles[$category] ?? $categoryStyles['event_baru'];
                    $meta = is_array($data['meta'] ?? null) ? $data['meta'] : [];
                @endphp

                <article @class([
                    'group relative overflow-hidden rounded-2xl border p-4 shadow-sm transition sm:p-5',
                    'border-teal-200 border-l-4 border-l-teal-500 bg-teal-50/40 dark:border-teal-900/70 dark:border-l-teal-400 dark:bg-teal-950/20' => $isUnread,
                    'border-slate-200 bg-white hover:border-slate-300 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700' => ! $isUnread,
                ])>
                    <div class="flex items-start gap-3.5 sm:gap-4">
                        <!-- Category Icon -->
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border {{ $style['bg'] }} sm:h-11 sm:w-11">
                            @switch($category)
                                @case('registration')
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" /></svg>
                                    @break
                                @case('berkas_lolos')
                                @case('hasil_diterima')
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                    @break
                                @case('berkas_ditolak')
                                @case('hasil_ditolak')
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                                    @break
                                @case('wawancara_jadwal')
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                    @break
                                @default
                                    <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" /></svg>
                            @endswitch
                        </div>

                        <!-- Body -->
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $style['bg'] }}">
                                        {{ $style['label'] }}
                                    </span>
                                    @if($isUnread)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-teal-700 dark:text-teal-300">
                                            <span class="h-1.5 w-1.5 rounded-full bg-teal-500"></span>
                                            Baru
                                        </span>
                                    @endif
                                </div>
                                <time datetime="{{ $notification->created_at->toIso8601String() }}" class="shrink-0 text-[11px] font-medium text-slate-400 dark:text-slate-500">
                                    {{ $notification->created_at->diffForHumans() }} · {{ $notification->created_at->format('d/m/Y H:i') }}
                                </time>
                            </div>

                            <h2 class="mt-1.5 text-sm font-bold text-navy-900 dark:text-white sm:text-base">
                                {{ $data['title'] ?? 'Pembaruan Sistem' }}
                            </h2>

                            <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300 sm:text-sm">
                                {{ $data['message'] ?? '' }}
                            </p>

                            @if(! empty($meta))
                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                    @if(! empty($meta['event']))
                                        <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                            {{ $meta['event'] }}
                                        </span>
                                    @endif
                                    @if(! empty($meta['division']))
                                        <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                            Divisi: {{ $meta['division'] }}
                                        </span>
                                    @endif
                                    @if(! empty($meta['reg_number']))
                                        <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-[11px] font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                            {{ $meta['reg_number'] }}
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <!-- Action Row (Touch-friendly on Mobile, Compact on Desktop) -->
                            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3 dark:border-slate-800/80">
                                @if(! empty($data['action_url']))
                                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-navy-900 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-navy-800 dark:bg-teal-600 dark:hover:bg-teal-500">
                                            <span>{{ $data['action_label'] ?? 'Lihat Detail' }}</span>
                                            <svg aria-hidden="true" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif

                                @if($isUnread)
                                    <form action="{{ route('notifications.read', ['id' => $notification->id, 'stay' => 1]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="ml-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 rounded-xl px-2.5 py-2 text-xs font-semibold text-slate-400 transition hover:bg-rose-50 hover:text-rose-600 dark:text-slate-500 dark:hover:bg-rose-950/50 dark:hover:text-rose-400" title="Hapus notifikasi">
                                        <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                        <span class="hidden sm:inline">Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($notifications->hasPages())
            <div class="pt-2">
                {{ $notifications->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
