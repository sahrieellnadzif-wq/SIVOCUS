@extends('layouts.app')

@section('title', 'Kelola Kegiatan')

@section('content')
<div class="mx-auto w-full max-w-7xl space-y-6">
    <header class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6 dark:border-slate-800 dark:bg-slate-900">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">Kembali ke panel seleksi</a>
            <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 dark:text-white">Kelola Kegiatan</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Atur jadwal pendaftaran, pelaksanaan, dan divisi volunteer.</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-indigo-700">
            Tambah Kegiatan
        </a>
    </header>

    <section aria-labelledby="event-list-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-slate-800">
            <div>
                <h2 id="event-list-heading" class="text-lg font-bold text-slate-900 dark:text-white">Daftar Kegiatan</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola jadwal dan pantau pendaftar setiap kegiatan.</p>
            </div>
            <a href="{{ route('admin.events.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700">
                Tambah Kegiatan
            </a>
        </div>

        <div data-mobile-event-list class="divide-y divide-slate-100 dark:divide-slate-800 xl:hidden">
            @forelse($events as $event)
                @php($registrationStatus = $event->is_active ? $event->registrationStatus() : 'inactive')
                <article class="space-y-4 p-5">
                    <div class="flex items-start gap-3">
                        @if($event->banner_image)
                            <img src="{{ asset('storage/' . $event->banner_image) }}" alt="Foto {{ $event->title }}" class="h-14 w-14 shrink-0 rounded-xl object-cover">
                        @endif
                        <div class="min-w-0 flex-1">
                            <h3 class="break-words text-base font-bold text-slate-900 dark:text-white">{{ $event->title }}</h3>
                            <p data-mobile-event-description class="mt-1 break-words text-sm leading-6 text-slate-600 dark:text-slate-400">{{ $event->description }}</p>
                            @if($event->creator)
                                <p class="mt-1.5 text-xs font-medium text-slate-400 dark:text-slate-500">Dibuat oleh: <span class="font-semibold text-slate-600 dark:text-slate-300">{{ $event->creator->name }}</span></p>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-3 text-xs dark:bg-slate-800/60">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-400">Kuota</p>
                            <p class="mt-1 font-bold text-slate-700 dark:text-slate-200">{{ $event->target_quota }} orang</p>
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-400">Divisi</p>
                            <p class="mt-1 font-bold text-slate-700 dark:text-slate-200">{{ $event->divisions_count }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-400">Pendaftar</p>
                            <p class="mt-1 font-bold text-slate-700 dark:text-slate-200">{{ $event->applications_count }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-400">Status</p>
                            <span @class([
                                'mt-1 inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-bold',
                                'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' => $registrationStatus === 'open',
                                'bg-amber-50 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300' => $registrationStatus === 'upcoming',
                                'bg-slate-200 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => in_array($registrationStatus, ['closed', 'inactive']),
                            ])>
                                {{ match($registrationStatus) { 'upcoming' => 'Segera dibuka', 'closed' => 'Ditutup', 'inactive' => 'Nonaktif', default => 'Dibuka' } }}
                            </span>
                        </div>
                        <div class="col-span-2 min-w-0">
                            <p class="font-semibold text-slate-400">Pendaftaran</p>
                            <p class="mt-1 break-words font-medium text-slate-700 dark:text-slate-300">{{ $event->registration_start->format('d M Y, H:i') }} – {{ $event->registration_end->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="col-span-2 min-w-0">
                            <p class="font-semibold text-slate-400">Pelaksanaan</p>
                            @if($event->event_start && $event->event_end)
                                <p class="mt-1 break-words font-medium text-slate-700 dark:text-slate-300">{{ $event->event_start->format('d M Y, H:i') }} – {{ $event->event_end->format('d M Y, H:i') }}</p>
                            @else
                                <p class="mt-1 text-slate-500 dark:text-slate-400">Belum diatur</p>
                            @endif
                        </div>
                    </div>

                    @php($canManageEvent = $event->isOwnedBy(auth()->user()))
                    <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                        <a href="{{ route('admin.dashboard', ['event_id' => $event->id]) }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-indigo-200 px-3 py-2 text-sm font-bold text-indigo-700 transition hover:bg-indigo-50 dark:border-indigo-900/60 dark:bg-indigo-950/40 dark:text-indigo-300">
                            Lihat pendaftar
                        </a>
                        @if($canManageEvent)
                            <a href="{{ route('admin.events.edit', $event) }}" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-teal-200 px-3 py-2 text-sm font-bold text-teal-700 transition hover:bg-teal-50 dark:border-teal-900/60 dark:bg-teal-950/40 dark:text-teal-300">
                                Edit
                            </a>
                            @if($event->applications_count === 0)
                                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" data-confirm-title="Hapus kegiatan?" data-confirm-message="Data kegiatan dan divisinya akan dihapus permanen." data-confirm-ok="Ya, Hapus" data-confirm-tone="danger">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-rose-200 px-3 py-2 text-sm font-bold text-rose-700 transition hover:bg-rose-50 sm:w-auto dark:border-rose-900/60 dark:text-rose-400 dark:hover:bg-rose-950/40">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <p class="self-center text-xs text-slate-400">Tidak bisa dihapus: sudah ada pendaftar</p>
                            @endif
                        @else
                            <span class="inline-flex items-center rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                Dikelola oleh {{ $event->creator?->name ?? 'Admin lain' }}
                            </span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="px-5 py-12 text-center">
                    <p class="font-bold text-slate-800 dark:text-white">Belum ada kegiatan</p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tambahkan kegiatan agar mahasiswa dapat melihat jadwal dan mendaftar.</p>
                </div>
            @endforelse
        </div>

        <div data-desktop-event-table class="hidden overflow-x-auto xl:block">
            <table class="w-full min-w-[920px] border-collapse text-left text-sm">
                <caption class="sr-only">Daftar kegiatan volunteer beserta jadwal dan jumlah pendaftar</caption>
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-600 dark:border-slate-800 dark:bg-slate-800/80 dark:text-slate-300">
                        <th scope="col" class="px-5 py-3.5">Kegiatan</th>
                        <th scope="col" class="px-5 py-3.5">Pendaftaran</th>
                        <th scope="col" class="px-5 py-3.5">Pelaksanaan</th>
                        <th scope="col" class="px-5 py-3.5 text-center">Divisi</th>
                        <th scope="col" class="px-5 py-3.5 text-center">Pendaftar</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($events as $event)
                        @php($registrationStatus = $event->is_active ? $event->registrationStatus() : 'inactive')
                        <tr class="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/50">
                            <th scope="row" class="px-5 py-4 align-top">
                                <span class="flex items-start gap-3">
                                    @if($event->banner_image)
                                        <img src="{{ asset('storage/' . $event->banner_image) }}" alt="Foto {{ $event->title }}" class="h-12 w-12 shrink-0 rounded-lg object-cover">
                                    @endif
                                    <span class="min-w-0">
                                        <span class="block font-bold text-slate-900 dark:text-white">{{ $event->title }}</span>
                                        <span class="mt-1 block max-w-xs truncate text-xs font-normal text-slate-500 dark:text-slate-400">{{ $event->description }}</span>
                                        <span class="mt-1 block text-xs font-medium text-slate-500 dark:text-slate-400">Kuota {{ $event->target_quota }} orang @if($event->creator) · Dibuat oleh {{ $event->creator->name }} @endif</span>
                                    </span>
                                </span>
                            </th>
                            <td class="whitespace-nowrap px-5 py-4 align-top text-xs text-slate-600 dark:text-slate-300">
                                <span class="block">{{ $event->registration_start->format('d M Y H:i') }}</span>
                                <span class="mt-1 block text-slate-400">sampai {{ $event->registration_end->format('d M Y H:i') }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-top text-xs text-slate-600 dark:text-slate-300">
                                @if($event->event_start && $event->event_end)
                                    <span class="block">{{ $event->event_start->format('d M Y H:i') }}</span>
                                    <span class="mt-1 block text-slate-400">sampai {{ $event->event_end->format('d M Y H:i') }}</span>
                                @else
                                    <span class="text-slate-400">Belum diatur</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center align-top font-semibold text-slate-700 dark:text-slate-300">{{ $event->divisions_count }}</td>
                            <td class="px-5 py-4 text-center align-top font-semibold text-slate-700 dark:text-slate-300">{{ $event->applications_count }}</td>
                            <td class="px-5 py-4 align-top">
                                <span @class([
                                    'inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold',
                                    'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' => $registrationStatus === 'open',
                                    'bg-amber-50 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300' => $registrationStatus === 'upcoming',
                                    'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => in_array($registrationStatus, ['closed', 'inactive']),
                                ])>
                                    {{ match($registrationStatus) { 'upcoming' => 'Segera dibuka', 'closed' => 'Ditutup', 'inactive' => 'Nonaktif', default => 'Dibuka' } }}
                                </span>
                            </td>
                            <td class="px-5 py-4 align-top">
                                @php($canManageEvent = $event->isOwnedBy(auth()->user()))
                                <div class="flex flex-col items-stretch justify-end gap-2 sm:flex-row sm:items-center">
                                    <a href="{{ route('admin.dashboard', ['event_id' => $event->id]) }}" class="inline-flex justify-center whitespace-nowrap rounded-lg border border-indigo-200 px-3 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-50 dark:border-indigo-900/60 dark:bg-indigo-950/40 dark:text-indigo-300">
                                        Lihat pendaftar
                                    </a>
                                    @if($canManageEvent)
                                        <a href="{{ route('admin.events.edit', $event) }}" class="inline-flex justify-center whitespace-nowrap rounded-lg border border-teal-200 px-3 py-2 text-xs font-bold text-teal-700 transition hover:bg-teal-50 dark:border-teal-900/60 dark:bg-teal-950/40 dark:text-teal-300">
                                            Edit
                                        </a>
                                        @if($event->applications_count === 0)
                                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" data-confirm-title="Hapus kegiatan?" data-confirm-message="Data kegiatan dan divisinya akan dihapus permanen." data-confirm-ok="Ya, Hapus" data-confirm-tone="danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex w-full justify-center whitespace-nowrap rounded-lg border border-rose-200 px-3 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-50 sm:w-auto dark:border-rose-900/60 dark:text-rose-400 dark:hover:bg-rose-950/40">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-right text-xs text-slate-400">Tidak bisa dihapus: sudah ada pendaftar</span>
                                        @endif
                                    @else
                                        <span class="whitespace-nowrap rounded-lg bg-slate-100 px-2.5 py-1.5 text-[11px] font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                            Dikelola {{ $event->creator?->name ?? 'Admin lain' }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-bold text-slate-800 dark:text-white">Belum ada kegiatan</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tambahkan kegiatan agar mahasiswa dapat melihat jadwal dan mendaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
