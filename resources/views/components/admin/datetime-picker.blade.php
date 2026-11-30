@props([
    'name',
    'label',
    'value' => '',
    'required' => false,
    'accent' => 'indigo',
])

@php
    $inputId = 'datetime-'.$name;
    $accentStyles = match($accent) {
        'purple' => [
            'border' => 'border-purple-200 dark:border-purple-900/60',
            'focus' => 'focus:border-purple-500 focus:ring-purple-500/15',
            'button' => 'bg-purple-50 text-purple-700 hover:bg-purple-100 dark:bg-purple-950/60 dark:text-purple-300 dark:hover:bg-purple-900',
        ],
        'teal' => [
            'border' => 'border-slate-200 dark:border-slate-700',
            'focus' => 'focus:border-teal-500 focus:ring-teal-500/15',
            'button' => 'bg-teal-50 text-teal-700 hover:bg-teal-100 dark:bg-teal-950/60 dark:text-teal-300 dark:hover:bg-teal-900',
        ],
        default => [
            'border' => 'border-indigo-200 dark:border-slate-700',
            'focus' => 'focus:border-indigo-500 focus:ring-indigo-500/15',
            'button' => 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-950/60 dark:text-indigo-300 dark:hover:bg-indigo-900',
        ],
    };
@endphp

<div class="relative min-w-0" data-datetime-picker data-accent="{{ $accent }}">
    <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">
        {{ $label }}
        @if($required)
            <span class="text-rose-600">*</span>
        @else
            <span class="font-normal text-slate-500 dark:text-slate-400">(opsional)</span>
        @endif
    </label>

    <div class="flex rounded-lg border {{ $accentStyles['border'] }} bg-white shadow-sm transition focus-within:ring-4 {{ $accentStyles['focus'] }} dark:bg-slate-800">
        <input
            id="{{ $inputId }}"
            type="text"
            value=""
            placeholder="Pilih tanggal dan waktu"
            readonly
            @required($required)
            aria-haspopup="dialog"
            aria-expanded="false"
            aria-controls="{{ $inputId }}-panel"
            data-datetime-display
            class="min-w-0 flex-1 cursor-pointer rounded-l-lg border-0 bg-transparent px-3 py-3 text-sm font-semibold tabular-nums text-slate-800 placeholder:font-normal placeholder:text-slate-400 focus:outline-none focus:ring-0 dark:text-slate-100 dark:placeholder:text-slate-500"
        >
        <input type="hidden" name="{{ $name }}" value="{{ $value }}" data-datetime-value>
        <button
            type="button"
            aria-label="Buka kalender untuk {{ $label }}"
            aria-expanded="false"
            aria-controls="{{ $inputId }}-panel"
            data-datetime-toggle
            class="flex w-12 shrink-0 items-center justify-center rounded-r-lg {{ $accentStyles['button'] }} transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
        >
            <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v3m8-3v3M4.5 9.5h15M6 5.5h12A1.5 1.5 0 0 1 19.5 7v12A1.5 1.5 0 0 1 18 20.5H6A1.5 1.5 0 0 1 4.5 19V7A1.5 1.5 0 0 1 6 5.5Z"/>
            </svg>
        </button>
    </div>

    <div
        id="{{ $inputId }}-panel"
        role="dialog"
        aria-label="Pilih tanggal dan waktu {{ $label }}"
        data-datetime-panel
        data-selected="{{ $value }}"
        hidden
        class="absolute left-0 top-full z-50 mt-2 w-full max-w-[22rem] overflow-hidden rounded-2xl border border-teal-200 bg-white shadow-xl shadow-slate-900/15 dark:border-slate-700 dark:bg-slate-900 dark:shadow-slate-950/80"
    >
        <div class="flex items-center justify-between border-b border-teal-100 bg-teal-50/70 px-4 py-3 dark:border-slate-800 dark:bg-slate-800/80">
            <button type="button" aria-label="Bulan sebelumnya" data-month-previous class="flex h-9 w-9 items-center justify-center rounded-lg border border-teal-100 bg-white text-slate-600 transition hover:border-teal-300 hover:bg-teal-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/></svg>
            </button>
            <h3 data-month-title class="text-sm font-bold text-slate-800 dark:text-white"></h3>
            <button type="button" aria-label="Bulan berikutnya" data-month-next class="flex h-9 w-9 items-center justify-center rounded-lg border border-teal-100 bg-white text-slate-600 transition hover:border-teal-300 hover:bg-teal-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>

        <div class="grid grid-cols-7 gap-1 px-3 pt-3 text-center text-[11px] font-bold uppercase text-slate-400 dark:text-slate-500" aria-hidden="true">
            <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
        </div>
        <div data-calendar-days class="grid grid-cols-7 gap-1 p-3 pt-2"></div>

        <div class="flex items-end gap-3 border-t border-teal-100 bg-slate-50/80 px-4 py-3 dark:border-slate-800 dark:bg-slate-800/50">
            <div class="min-w-0 flex-1">
                <span class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Waktu</span>
                <div class="grid grid-cols-2 gap-2">
                    <label for="{{ $inputId }}-hour" class="space-y-1">
                        <span class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Jam</span>
                        <select id="{{ $inputId }}-hour" data-time-hour aria-label="Jam" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-2.5 text-sm font-semibold tabular-nums text-slate-800 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/10 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                            @foreach(range(0, 23) as $hour)
                                <option value="{{ sprintf('%02d', $hour) }}">{{ sprintf('%02d', $hour) }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label for="{{ $inputId }}-minute" class="space-y-1">
                        <span class="block text-[10px] font-semibold uppercase tracking-wide text-slate-400">Menit</span>
                        <select id="{{ $inputId }}-minute" data-time-minute aria-label="Menit" class="w-full rounded-lg border border-slate-200 bg-white px-2 py-2.5 text-sm font-semibold tabular-nums text-slate-800 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/10 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                            @foreach(range(0, 59) as $minute)
                                <option value="{{ sprintf('%02d', $minute) }}">{{ sprintf('%02d', $minute) }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </div>
            <button type="button" data-datetime-today class="rounded-lg border border-teal-200 bg-white px-3 py-2.5 text-xs font-bold text-teal-700 transition hover:bg-teal-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-600 dark:border-slate-700 dark:bg-slate-800 dark:text-teal-400 dark:hover:bg-slate-700">Hari ini</button>
        </div>
        <div class="flex items-center justify-between gap-3 border-t border-slate-100 px-4 py-3 dark:border-slate-800">
            <button type="button" data-datetime-clear class="rounded-lg px-3 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">Hapus</button>
            <button type="button" data-datetime-done class="rounded-lg bg-teal-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-teal-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600">Selesai</button>
        </div>
    </div>

    @error($name)
        <p class="mt-1 text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>
    @enderror
</div>
