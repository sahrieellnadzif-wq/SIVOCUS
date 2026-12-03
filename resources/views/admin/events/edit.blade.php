@extends('layouts.app')

@section('title', 'Edit Kegiatan - ' . $event->title)

@section('content')
<div class="mx-auto w-full max-w-5xl space-y-5">
    <header>
        <a href="{{ route('admin.events.index') }}" class="mb-2 inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-700 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">
            <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/></svg>
            Kembali ke Kelola Kegiatan
        </a>
        <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-400">Manajemen kegiatan</p>
        <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-900 dark:text-white">Edit Kegiatan</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Perbarui informasi, jadwal, foto, atau daftar divisi untuk kegiatan ini.</p>
    </header>

    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" data-confirm-title="Simpan perubahan?" data-confirm-message="Apakah Anda yakin ingin menyimpan perubahan kegiatan ini?" data-confirm-ok="Ya, Simpan" data-confirm-tone="primary" class="space-y-5">
        @csrf
        @method('PUT')

        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="border-b border-slate-100 pb-3 text-base font-bold text-slate-900 dark:border-slate-800 dark:text-white">Informasi kegiatan</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Nama kegiatan <span class="text-rose-600">*</span></label>
                    <input id="title" name="title" type="text" value="{{ old('title', $event->title) }}" required maxlength="255" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:border-indigo-400">
                    @error('title')<p class="mt-1 text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Deskripsi <span class="text-rose-600">*</span></label>
                    <textarea id="description" name="description" rows="3" required maxlength="2000" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:border-indigo-400">{{ old('description', $event->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="banner_image" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Ganti foto kegiatan <span class="font-normal text-slate-500 dark:text-slate-400">(opsional — biarkan kosong jika tidak ingin mengganti)</span></label>
                    <input id="banner_image" name="banner_image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-slate-300 bg-white text-sm text-slate-700 file:mr-4 file:border-0 file:bg-indigo-50 file:px-4 file:py-3 file:text-sm file:font-bold file:text-indigo-700 hover:file:bg-indigo-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:file:bg-indigo-950 dark:file:text-indigo-300 dark:hover:file:bg-indigo-900">
                    <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">Format JPG, PNG, atau WebP. Ukuran maksimal 5 MB.</p>
                    @error('banner_image')<p class="mt-1 text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>@enderror

                    <div id="banner-preview-container" class="relative mt-3 {{ $event->banner_image ? '' : 'hidden' }} w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-900 shadow-sm dark:border-slate-800">
                        <div id="banner-preview-bg" class="pointer-events-none absolute inset-0 z-0 scale-110 bg-cover bg-center opacity-30 blur-xl" @if($event->banner_image) style="background-image: url('{{ asset('storage/' . $event->banner_image) }}')" @endif></div>
                        <div class="relative z-10 flex min-h-[160px] max-h-[360px] w-full items-center justify-center py-2">
                            <img id="banner-preview" @if($event->banner_image) src="{{ asset('storage/' . $event->banner_image) }}" @endif alt="Pratinjau foto kegiatan" class="max-h-[340px] w-auto max-w-full rounded-lg object-contain">
                        </div>
                    </div>
                </div>
                <div>
                    <label for="target_quota" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Total kuota volunteer <span class="text-rose-600">*</span></label>
                    <input id="target_quota" name="target_quota" type="number" value="{{ old('target_quota', $event->target_quota) }}" required min="1" max="10000" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:border-indigo-400">
                    @error('target_quota')<p class="mt-1 text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>@enderror
                </div>
            </div>
        </section>

        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Jadwal</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">Periode pendaftaran menentukan kapan tombol daftar mahasiswa dibuka dan ditutup.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.datetime-picker name="registration_start" label="Pendaftaran dibuka" :value="old('registration_start', $event->registration_start?->format('Y-m-d\TH:i'))" required />
                <x-admin.datetime-picker name="registration_end" label="Pendaftaran ditutup" :value="old('registration_end', $event->registration_end?->format('Y-m-d\TH:i'))" required />
                <x-admin.datetime-picker name="event_start" label="Pelaksanaan dimulai" :value="old('event_start', $event->event_start?->format('Y-m-d\TH:i'))" required />
                <x-admin.datetime-picker name="event_end" label="Pelaksanaan selesai" :value="old('event_end', $event->event_end?->format('Y-m-d\TH:i'))" required />
                <div class="sm:col-span-2">
                    <x-admin.datetime-picker name="announcement_date" label="Pengumuman hasil" :value="old('announcement_date', $event->announcement_date?->format('Y-m-d\TH:i'))" />
                </div>
            </div>
        </section>

        @php
            $existingDivisions = $event->divisions->map(fn ($d) => [
                'id' => $d->id,
                'name' => $d->name,
                'target_quota' => $d->target_quota,
                'job_description' => $d->job_description,
                'special_requirements' => $d->special_requirements,
            ])->all();
            $divisionRows = old('divisions', ! empty($existingDivisions) ? $existingDivisions : [['name' => '', 'target_quota' => 10, 'job_description' => '', 'special_requirements' => '']]);
        @endphp

        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Divisi volunteer</h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Ubah detail divisi atau tambahkan divisi baru. Divisi yang sudah dipilih pendaftar tetap dipertahankan agar data aman.</p>
                </div>
                <button id="add-division" type="button" class="rounded-xl border border-indigo-200 px-4 py-2.5 text-sm font-bold text-indigo-700 transition hover:bg-indigo-50 dark:border-indigo-800 dark:text-indigo-300 dark:hover:bg-indigo-950">Tambah Divisi</button>
            </div>

            @error('divisions')<p class="text-xs text-rose-700 dark:text-rose-400">{{ $message }}</p>@enderror
            <div id="division-list" class="space-y-4" data-next-index="{{ count($divisionRows) }}">
                @foreach($divisionRows as $index => $division)
                    @php
                        $divId = isset($division['id']) ? (int) $division['id'] : null;
                        $isUsed = $divId !== null && in_array($divId, $usedDivisionIds, true);
                    @endphp
                    <fieldset data-division-row class="space-y-3 rounded-xl border border-slate-200 p-4 dark:border-slate-800 dark:bg-slate-800/40">
                        @if($divId)
                            <input type="hidden" name="divisions[{{ $index }}][id]" value="{{ $divId }}">
                        @endif
                        <div class="flex items-center justify-between gap-3">
                            <legend class="text-sm font-bold text-slate-800 dark:text-white">
                                Divisi <span data-division-number>{{ $index + 1 }}</span>
                                @if($isUsed)
                                    <span class="ml-2 inline-flex rounded-full bg-teal-50 px-2 py-0.5 text-[10px] font-semibold text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">Sudah ada pendaftar</span>
                                @endif
                            </legend>
                            @if($index > 0 && ! $isUsed)
                                <button type="button" data-remove-division class="text-xs font-semibold text-rose-700 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300">Hapus</button>
                            @endif
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="division-name-{{ $index }}" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-300">Nama divisi <span class="text-rose-600">*</span></label>
                                <input id="division-name-{{ $index }}" name="divisions[{{ $index }}][name]" type="text" value="{{ $division['name'] ?? '' }}" required maxlength="255" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                            </div>
                            <div>
                                <label for="division-quota-{{ $index }}" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-300">Kuota divisi <span class="text-rose-600">*</span></label>
                                <input id="division-quota-{{ $index }}" name="divisions[{{ $index }}][target_quota]" type="number" value="{{ $division['target_quota'] ?? 10 }}" required min="1" max="10000" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="division-job-{{ $index }}" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-300">Deskripsi tugas <span class="font-normal text-slate-500 dark:text-slate-400">(opsional)</span></label>
                                <textarea id="division-job-{{ $index }}" name="divisions[{{ $index }}][job_description]" rows="2" maxlength="2000" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">{{ $division['job_description'] ?? '' }}</textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="division-req-{{ $index }}" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-300">Kualifikasi khusus <span class="font-normal text-slate-500 dark:text-slate-400">(opsional)</span></label>
                                <textarea id="division-req-{{ $index }}" name="divisions[{{ $index }}][special_requirements]" rows="2" maxlength="2000" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">{{ $division['special_requirements'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </fieldset>
                @endforeach
            </div>
        </section>

        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.events.index') }}" class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">Batal</a>
            <button type="submit" class="rounded-xl bg-teal-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-teal-600/20 transition hover:bg-teal-700">Simpan Perubahan</button>
        </div>
    </form>
</div>

<template id="division-template">
    <fieldset data-division-row class="space-y-3 rounded-xl border border-slate-200 p-4 dark:border-slate-800 dark:bg-slate-800/40">
        <div class="flex items-center justify-between gap-3">
            <legend class="text-sm font-bold text-slate-800 dark:text-white">Divisi <span data-division-number></span></legend>
            <button type="button" data-remove-division class="text-xs font-semibold text-rose-700 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300">Hapus</button>
        </div>
        <div class="grid gap-3 sm:grid-cols-2">
            <div>
                <label for="division-name-__INDEX__" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-300">Nama divisi <span class="text-rose-600">*</span></label>
                <input id="division-name-__INDEX__" name="divisions[__INDEX__][name]" required maxlength="255" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            </div>
            <div>
                <label for="division-quota-__INDEX__" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-300">Kuota divisi <span class="text-rose-600">*</span></label>
                <input id="division-quota-__INDEX__" name="divisions[__INDEX__][target_quota]" type="number" value="10" required min="1" max="10000" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            </div>
            <div class="sm:col-span-2">
                <label for="division-description-__INDEX__" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-300">Deskripsi tugas <span class="font-normal text-slate-500 dark:text-slate-400">(opsional)</span></label>
                <textarea id="division-description-__INDEX__" name="divisions[__INDEX__][job_description]" rows="2" maxlength="2000" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"></textarea>
            </div>
            <div class="sm:col-span-2">
                <label for="division-requirements-__INDEX__" class="mb-1 block text-xs font-semibold text-slate-700 dark:text-slate-300">Kualifikasi khusus <span class="font-normal text-slate-500 dark:text-slate-400">(opsional)</span></label>
                <textarea id="division-requirements-__INDEX__" name="divisions[__INDEX__][special_requirements]" rows="2" maxlength="2000" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"></textarea>
            </div>
        </div>
    </fieldset>
</template>

<script>
    const bannerInput = document.querySelector('#banner_image');
    const bannerPreview = document.querySelector('#banner-preview');
    const bannerPreviewContainer = document.querySelector('#banner-preview-container');
    const bannerPreviewBg = document.querySelector('#banner-preview-bg');

    bannerInput.addEventListener('change', () => {
        const [image] = bannerInput.files;
        if (!image) return;

        const objectUrl = URL.createObjectURL(image);
        bannerPreview.src = objectUrl;
        bannerPreviewBg.style.backgroundImage = `url('${objectUrl}')`;
        bannerPreviewContainer.classList.remove('hidden');
    });

    const divisionList = document.querySelector('#division-list');
    const divisionTemplate = document.querySelector('#division-template');
    const addDivisionButton = document.querySelector('#add-division');
    let nextDivisionIndex = Number(divisionList.dataset.nextIndex);

    addDivisionButton.addEventListener('click', () => {
        const divisionMarkup = divisionTemplate.innerHTML.replaceAll('__INDEX__', String(nextDivisionIndex));
        divisionList.insertAdjacentHTML('beforeend', divisionMarkup);
        nextDivisionIndex++;
        divisionList.dataset.nextIndex = String(nextDivisionIndex);
        divisionList.querySelectorAll('[data-division-number]').forEach((number, index) => {
            number.textContent = String(index + 1);
        });
    });

    divisionList.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-remove-division]');

        if (removeButton && divisionList.querySelectorAll('[data-division-row]').length > 1) {
            removeButton.closest('[data-division-row]').remove();
            divisionList.querySelectorAll('[data-division-number]').forEach((number, index) => {
                number.textContent = String(index + 1);
            });
        }
    });
</script>
@endsection
