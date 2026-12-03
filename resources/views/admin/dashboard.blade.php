@extends('layouts.app')

@section('title', 'Panel Admin - Seleksi Volunteer')

@section('content')
<div class="space-y-6">
    <!-- Header Admin -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div>
            <span class="px-2.5 py-0.5 bg-slate-100 text-slate-700 rounded-md text-xs font-bold uppercase dark:bg-slate-800 dark:text-slate-300">Panel Panitia</span>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1 dark:text-white">{{ $event?->title ?? 'Semua Kegiatan' }}</h1>
            <p class="text-xs text-slate-500 mt-0.5 dark:text-slate-400">Pantau & kelola 2 tahap seleksi: Seleksi Berkas dan Wawancara</p>
        </div>
        <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
            <a href="{{ route('admin.events.index') }}" class="flex w-full items-center justify-center rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 sm:w-auto">
                Kelola Kegiatan
            </a>
            <a href="{{ route('admin.events.create') }}" class="flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-indigo-700 sm:w-auto">
                Buat Kegiatan
            </a>
            <a href="{{ route('admin.export.csv', request()->filled('event_id') ? ['event_id' => $event?->id] : []) }}" class="flex w-full items-center justify-center space-x-1.5 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700 sm:w-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Export Rekap CSV / Excel</span>
            </a>
        </div>
    </div>

    <!-- Statistik Card Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3.5">
        <div class="bg-white p-4 rounded-xl border border-slate-200 dark:border-slate-800 dark:bg-slate-900">
            <div class="text-xs text-slate-500 font-semibold dark:text-slate-400">Total Pendaftar</div>
            <div class="text-2xl font-black text-slate-900 mt-1 dark:text-white">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-amber-50/50 p-4 rounded-xl border border-amber-200 dark:border-amber-900/60 dark:bg-amber-950/30">
            <div class="text-xs text-amber-700 font-semibold dark:text-amber-400">Menunggu Berkas</div>
            <div class="text-2xl font-black text-amber-800 mt-1 dark:text-amber-300">{{ $stats['menunggu_berkas'] }}</div>
        </div>
        <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-200 dark:border-blue-900/60 dark:bg-blue-950/30">
            <div class="text-xs text-blue-700 font-semibold dark:text-blue-400">Lolos Berkas</div>
            <div class="text-2xl font-black text-blue-800 mt-1 dark:text-blue-300">{{ $stats['lolos_berkas'] }}</div>
        </div>
        <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-200 dark:border-emerald-900/60 dark:bg-emerald-950/30">
            <div class="text-xs text-emerald-700 font-semibold dark:text-emerald-400">Lolos Final (Diterima)</div>
            <div class="text-2xl font-black text-emerald-800 mt-1 dark:text-emerald-300">{{ $stats['lolos_wawancara'] }}</div>
        </div>
        <div class="bg-rose-50/50 p-4 rounded-xl border border-rose-200 dark:border-rose-900/60 dark:bg-rose-950/30">
            <div class="text-xs text-rose-700 font-semibold dark:text-rose-400">Tidak Lolos</div>
            <div class="text-2xl font-black text-rose-800 mt-1 dark:text-rose-300">{{ $stats['ditolak'] }}</div>
        </div>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900" aria-labelledby="application-status-chart-title">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 id="application-status-chart-title" class="text-base font-bold text-slate-900 dark:text-white">Distribusi Status Pendaftar</h2>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Sebaran tahap seleksi untuk {{ $event?->title ?? 'semua kegiatan' }}.</p>
            </div>
            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $stats['total'] }} pendaftar</span>
        </div>

        @if($stats['total'] > 0)
            <div class="mt-5 grid gap-5 md:grid-cols-2">
                @foreach($stageStats as $stage)
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="font-semibold text-slate-700">{{ $stage['label'] }}</span>
                            <span class="shrink-0 text-slate-500">{{ $stage['count'] }} <span class="text-slate-400">({{ $stage['percentage'] }}%)</span></span>
                        </div>
                        <div
                            class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100"
                            role="progressbar"
                            aria-label="{{ $stage['label'] }}"
                            aria-valuenow="{{ $stage['percentage'] }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                        >
                            <div class="h-full rounded-full {{ $stage['color'] }}" style="width: {{ $stage['percentage'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-5 rounded-xl bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">Belum ada data pendaftar untuk ditampilkan.</p>
        @endif
    </section>

    <!-- Filter Bar -->
    <div class="min-w-0 bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-wrap items-center gap-3 dark:border-slate-800 dark:bg-slate-900">
        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex w-full min-w-0 flex-col items-stretch gap-3 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
            <select name="event_id" onchange="this.form.submit()" class="sivocus-select w-full min-w-0 max-w-full rounded-xl border border-slate-200 border-l-[3px] border-l-teal-500 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-xs hover:border-slate-300 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20 sm:w-auto dark:border-slate-700 dark:border-l-teal-400 dark:bg-slate-800/90 dark:text-slate-100">
                <option value="" {{ ! $event ? 'selected' : '' }}>-- Semua Kegiatan --</option>
                @foreach($events as $availableEvent)
                    <option value="{{ $availableEvent->id }}" {{ $event?->id === $availableEvent->id ? 'selected' : '' }}>{{ $availableEvent->title }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()" class="sivocus-select w-full min-w-0 max-w-full rounded-xl border border-slate-200 border-l-[3px] border-l-teal-500 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-xs hover:border-slate-300 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20 sm:w-auto dark:border-slate-700 dark:border-l-teal-400 dark:bg-slate-800/90 dark:text-slate-100">
                <option value="">-- Semua Status --</option>
                <option value="menunggu_berkas" {{ request('status') == 'menunggu_berkas' ? 'selected' : '' }}>Menunggu Review Berkas</option>
                <option value="lolos_berkas" {{ request('status') == 'lolos_berkas' ? 'selected' : '' }}>Lolos Berkas</option>
                <option value="tidak_lolos_berkas" {{ request('status') == 'tidak_lolos_berkas' ? 'selected' : '' }}>Tidak Lolos Berkas</option>
                <option value="menunggu_wawancara" {{ request('status') == 'menunggu_wawancara' ? 'selected' : '' }}>Dijadwalkan Wawancara</option>
                <option value="lolos_wawancara" {{ request('status') == 'lolos_wawancara' ? 'selected' : '' }}>Diterima Final</option>
                <option value="tidak_lolos_wawancara" {{ request('status') == 'tidak_lolos_wawancara' ? 'selected' : '' }}>Tidak Lolos Wawancara</option>
            </select>

            <select name="division_id" onchange="this.form.submit()" class="sivocus-select w-full min-w-0 max-w-full rounded-xl border border-slate-200 border-l-[3px] border-l-teal-500 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-xs hover:border-slate-300 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20 sm:w-auto dark:border-slate-700 dark:border-l-teal-400 dark:bg-slate-800/90 dark:text-slate-100">
                <option value="">-- Semua Divisi --</option>
                @foreach($events as $availableEvent)
                    @if(! $event || $event->id === $availableEvent->id)
                        @foreach($availableEvent->divisions as $div)
                            <option value="{{ $div->id }}" {{ request('division_id') == $div->id ? 'selected' : '' }}>{{ $event ? $div->name : $availableEvent->title.' · '.$div->name }}</option>
                        @endforeach
                    @endif
                @endforeach
            </select>

            @if(request()->hasAny(['status', 'division_id']))
                <a href="{{ route('admin.dashboard', request()->filled('event_id') ? ['event_id' => $event?->id] : []) }}" class="text-xs text-red-600 hover:underline dark:text-red-400">Reset Filter</a>
            @endif
        </form>
    </div>

    <!-- Tabel Data Pendaftar -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden dark:border-slate-800 dark:bg-slate-900">
        <div class="divide-y divide-slate-100 dark:divide-slate-800 xl:hidden">
            @forelse($applications as $app)
                @php $badge = $app->status_badge; @endphp
                <article class="space-y-3 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="break-words text-sm font-bold text-slate-800 dark:text-white">{{ $app->user->name }}</h2>
                            <p class="mt-0.5 break-words font-mono text-xs text-slate-500 dark:text-slate-400">NIM {{ $app->user->nim }} · {{ $app->user->phone ?? '-' }}</p>
                        </div>
                        <span class="shrink-0 rounded-md border px-2 py-1 text-[10px] font-bold {{ $badge['class'] }}">
                            {{ $badge['label'] }}
                        </span>
                    </div>

                    <div class="flex flex-col gap-1 text-[11px] text-slate-500 dark:text-slate-400">
                        <span class="break-all font-mono font-semibold text-indigo-700 dark:text-indigo-400">{{ $app->registration_number }}</span>
                        <span>{{ $app->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-3 text-xs dark:border dark:border-slate-800 dark:bg-slate-800/60">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400 dark:text-slate-400">Prodi / Semester</p>
                            <p class="mt-1 break-words font-medium text-slate-700 dark:text-slate-200">{{ $app->study_program }} · {{ $app->current_semester }}</p>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400 dark:text-slate-400">Pilihan Divisi</p>
                            <p class="mt-1 break-words font-medium text-slate-700 dark:text-slate-200">1. {{ $app->firstChoiceDivision->name }}</p>
                            <p class="break-words text-slate-500 dark:text-slate-400">2. {{ $app->secondChoiceDivision->name ?? '-' }}</p>
                        </div>
                        <div class="col-span-2 min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400 dark:text-slate-400">Fakultas</p>
                            <p class="mt-1 break-words font-medium text-slate-700 dark:text-slate-200">{{ $app->faculty ?: 'Fakultas belum diisi' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0 text-xs">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400 dark:text-slate-400">Wawancara</p>
                            @if($app->interview)
                                <p class="mt-1 font-semibold text-slate-800 dark:text-slate-200">{{ $app->interview->scheduled_at->format('d M, H:i') }}</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Nilai: <span class="font-bold {{ $app->interview->score >= 75 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-800 dark:text-slate-200' }}">{{ $app->interview->score ?? 'Belum Dinilai' }}</span></p>
                            @else
                                <p class="mt-1 text-slate-400 dark:text-slate-500">Belum dijadwalkan</p>
                            @endif
                        </div>
                        <a href="{{ route('admin.detail', $app->id) }}" class="shrink-0 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-100 dark:border-indigo-800/60 dark:bg-indigo-950/60 dark:text-indigo-300 dark:hover:bg-indigo-900">
                            Proses Seleksi
                        </a>
                    </div>
                </article>
            @empty
                <p class="px-4 py-8 text-center text-sm text-slate-400">Belum ada berkas pendaftaran yang masuk.</p>
            @endforelse
        </div>

        <div class="hidden overflow-x-auto xl:block">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider dark:border-slate-800 dark:bg-slate-800/80 dark:text-slate-300">
                        <th class="py-3 px-4">No. Reg / Waktu</th>
                        <th class="py-3 px-4">Mahasiswa (NIM)</th>
                        <th class="py-3 px-4">Prodi / Smt</th>
                        <th class="py-3 px-4">Pilihan Divisi</th>
                        <th class="py-3 px-4">Status Tahap</th>
                        <th class="py-3 px-4">Wawancara</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($applications as $app)
                        <tr class="hover:bg-slate-50/80 transition dark:hover:bg-slate-800/50">
                            <td class="py-3.5 px-4">
                                <div class="font-mono font-bold text-indigo-700 dark:text-indigo-400">{{ $app->registration_number }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $app->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800 text-sm dark:text-white">{{ $app->user->name }}</div>
                                <div class="text-slate-500 font-mono dark:text-slate-400">{{ $app->user->nim }} · {{ $app->user->phone ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                                <span class="text-xs text-slate-500 dark:text-slate-400">{{ $app->faculty ?: 'Fakultas belum diisi' }}</span><br>
                                {{ $app->study_program }} <br>
                                <span class="text-slate-400">Semester {{ $app->current_semester }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-800 block dark:text-slate-200">1. {{ $app->firstChoiceDivision->name }}</span>
                                <span class="text-slate-400 block text-[11px]">2. {{ $app->secondChoiceDivision->name ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                @php $badge = $app->status_badge; @endphp
                                <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-bold border {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($app->interview)
                                    <div class="text-slate-800 font-semibold dark:text-slate-200">{{ $app->interview->scheduled_at->format('d M, H:i') }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400">Nilai: <span class="font-bold {{ $app->interview->score >= 75 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-800 dark:text-slate-200' }}">{{ $app->interview->score ?? 'Belum Dinilai' }}</span></div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('admin.detail', $app->id) }}" class="inline-block px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold rounded-lg transition border border-indigo-200 dark:border-indigo-900/60 dark:bg-indigo-950/40 dark:text-indigo-300">
                                    Proses Seleksi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 dark:text-slate-500">
                                Belum ada berkas pendaftaran yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            {{ $applications->links() }}
        </div>
    </div>
</div>
@endsection
