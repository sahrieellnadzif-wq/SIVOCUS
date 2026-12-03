@extends('layouts.app')

@section('title', 'Formulir Pendaftaran Volunteer')

@section('content')
<div class="mx-auto w-full max-w-5xl space-y-5">
    <header>
        <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-2 rounded-lg py-1 text-sm font-semibold text-teal-700 transition hover:text-teal-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-600 dark:text-teal-400 dark:hover:text-teal-300">
            <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 18-6-6 6-6"/></svg>
            Kembali ke beranda
        </a>
        @if($event->banner_image)
            <div class="relative mt-4 w-full overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 shadow-sm dark:border-slate-800">
                <div class="absolute inset-0 z-0 bg-cover bg-center blur-2xl opacity-40 scale-110 pointer-events-none" style="background-image: url('{{ asset('storage/' . $event->banner_image) }}');"></div>
                <div class="relative z-10 flex w-full items-center justify-center min-h-[180px] max-h-[360px] py-2">
                    <img src="{{ asset('storage/' . $event->banner_image) }}" alt="Foto {{ $event->title }}" class="max-h-[340px] w-auto max-w-full rounded-xl object-contain drop-shadow-md">
                </div>
            </div>
        @endif
        <p class="mt-4 text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-400">Pendaftaran Volunteer</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-navy-900 dark:text-white">Formulir Pendaftaran</h1>
        <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-400">{{ $event->title }}</p>
        <ol aria-label="Langkah pendaftaran" class="mt-5 grid grid-cols-3 gap-2">
            <li><a href="#data-diri" class="block rounded-xl bg-teal-600 px-2 py-2.5 text-center text-xs font-bold text-white">1. Data diri</a></li>
            <li><a href="#pilihan-divisi" class="block rounded-xl bg-teal-50 px-2 py-2.5 text-center text-xs font-semibold text-teal-800 dark:bg-teal-950/60 dark:text-teal-300">2. Pilihan</a></li>
            <li><a href="#berkas-persyaratan" class="block rounded-xl bg-teal-50 px-2 py-2.5 text-center text-xs font-semibold text-teal-800 dark:bg-teal-950/60 dark:text-teal-300">3. Berkas</a></li>
        </ol>
    </header>

    <form action="{{ route('mahasiswa.register.store', ['event' => $event->slug]) }}" method="POST" enctype="multipart/form-data" data-confirm-title="Kirim pendaftaran?" data-confirm-message="Pastikan data dan berkas Anda sudah benar sebelum dikirim." data-confirm-ok="Ya, Kirim" data-confirm-tone="primary" class="space-y-4">
        @csrf

        <!-- 1. DATA IDENTITAS MAHASISWA -->
        <div id="data-diri" class="scroll-mt-24 space-y-4 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="flex items-center gap-2 border-b border-slate-100 pb-3 text-base font-extrabold text-navy-900 dark:border-slate-800 dark:text-white">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-teal-100 text-xs font-extrabold text-teal-700 dark:bg-teal-950 dark:text-teal-300">1</span>
                <span>Data Diri Mahasiswa</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="student-name" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Nama lengkap</label>
                    <input id="student-name" type="text" value="{{ $user->name }}" readonly class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm font-semibold text-slate-600 dark:border-slate-800 dark:bg-slate-800/80 dark:text-slate-400">
                </div>

                <div>
                    <label for="student-nim" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">NIM</label>
                    <input id="student-nim" type="text" value="{{ $user->nim }}" readonly class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 font-mono text-sm font-semibold text-slate-600 dark:border-slate-800 dark:bg-slate-800/80 dark:text-slate-400">
                </div>

                <div class="min-w-0">
                    <label id="faculty-label" for="faculty-display" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Fakultas <span class="text-rose-600">*</span></label>
                    <div class="relative min-w-0" data-responsive-select>
                        <select id="faculty" name="faculty" required autocomplete="organization" data-responsive-select-native class="sivocus-select block w-full min-w-0 max-w-full rounded-2xl border border-slate-200 border-l-[3px] border-l-teal-500 bg-inputbg px-4 py-3 text-sm font-medium text-navy-900 shadow-xs focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:border-l-teal-400 dark:bg-slate-800/80 dark:text-slate-100">
                            <option value="">-- Pilih Fakultas --</option>
                            @foreach($faculties as $faculty)
                                <option value="{{ $faculty }}" {{ old('faculty') === $faculty ? 'selected' : '' }}>{{ $faculty }}</option>
                            @endforeach
                        </select>
                        <button id="faculty-display" type="button" aria-labelledby="faculty-label faculty-current" aria-haspopup="listbox" aria-expanded="false" data-responsive-select-trigger hidden class="flex w-full min-w-0 items-center gap-3 rounded-xl border border-slate-200 bg-inputbg px-4 py-3 text-left text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-100">
                            <span id="faculty-current" data-responsive-select-label class="min-w-0 flex-1 truncate">-- Pilih Fakultas --</span>
                            <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <ul aria-labelledby="faculty-label" role="listbox" data-responsive-select-menu hidden class="absolute inset-x-0 top-full z-50 mt-2 max-h-60 min-w-0 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl dark:border-slate-800 dark:bg-slate-900">
                            <li role="option" tabindex="-1" data-responsive-option class="cursor-pointer rounded-lg px-3 py-2 text-sm text-slate-500 outline-none hover:bg-teal-50 focus:bg-teal-50 dark:text-slate-400 dark:hover:bg-slate-800 dark:focus:bg-slate-800">-- Pilih Fakultas --</li>
                            @foreach($faculties as $faculty)
                                <li role="option" tabindex="-1" data-responsive-option class="cursor-pointer rounded-lg px-3 py-2 text-sm text-navy-900 outline-none hover:bg-teal-50 focus:bg-teal-50 dark:text-slate-200 dark:hover:bg-slate-800 dark:focus:bg-slate-800">{{ $faculty }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div>
                    <label for="study-program" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Program studi <span class="text-rose-600">*</span></label>
                    <input id="study-program" type="text" name="study_program" value="{{ old('study_program', 'Informatika') }}" required class="w-full rounded-xl border border-slate-200 bg-inputbg px-4 py-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-100">
                </div>

                <div>
                    <label for="current-semester" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Semester berjalan <span class="text-rose-600">*</span></label>
                    <input id="current-semester" type="number" name="current_semester" value="{{ old('current_semester', 3) }}" min="1" max="14" required class="w-full rounded-xl border border-slate-200 bg-inputbg px-4 py-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-100">
                </div>

                <div>
                    <label for="portfolio-link" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Link portofolio <span class="font-normal text-slate-500 dark:text-slate-400">(opsional)</span></label>
                    <input id="portfolio-link" type="url" name="portfolio_link" value="{{ old('portfolio_link') }}" placeholder="https://..." class="w-full rounded-xl border border-slate-200 bg-inputbg px-4 py-3 text-sm text-navy-900 placeholder:text-slate-500 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-100 dark:placeholder:text-slate-400">
                </div>
            </div>
        </div>

        <!-- 2. PILIHAN DIVISI & MOTIVASI -->
        <div id="pilihan-divisi" class="scroll-mt-24 space-y-4 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="flex items-center gap-2 border-b border-slate-100 pb-3 text-base font-extrabold text-navy-900 dark:border-slate-800 dark:text-white">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-teal-100 text-xs font-extrabold text-teal-700 dark:bg-teal-950 dark:text-teal-300">2</span>
                <span>Peminatan Divisi & Esai</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="division-first-choice" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Divisi pilihan utama <span class="text-rose-600">*</span></label>
                    <select id="division-first-choice" name="division_first_choice_id" required class="sivocus-select w-full rounded-2xl border border-slate-200 border-l-[3px] border-l-teal-500 bg-inputbg px-4 py-3 text-sm font-medium text-navy-900 shadow-xs focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:border-l-teal-400 dark:bg-slate-800/80 dark:text-slate-100">
                        <option value="">-- Pilih Divisi Utama --</option>
                        @foreach($event->divisions as $div)
                            <option value="{{ $div->id }}" {{ old('division_first_choice_id') == $div->id ? 'selected' : '' }}>
                                {{ $div->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="division-second-choice" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Divisi pilihan cadangan <span class="font-normal text-slate-500 dark:text-slate-400">(opsional)</span></label>
                    <select id="division-second-choice" name="division_second_choice_id" class="sivocus-select w-full rounded-2xl border border-slate-200 border-l-[3px] border-l-teal-500 bg-inputbg px-4 py-3 text-sm font-medium text-navy-900 shadow-xs focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:border-l-teal-400 dark:bg-slate-800/80 dark:text-slate-100">
                        <option value="">-- Boleh Dikosongkan --</option>
                        @foreach($event->divisions as $div)
                            <option value="{{ $div->id }}" {{ old('division_second_choice_id') == $div->id ? 'selected' : '' }}>
                                {{ $div->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="motivation" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Motivasi mengikuti kegiatan <span class="text-rose-600">*</span></label>
                <textarea id="motivation" name="motivation" rows="4" required placeholder="Ceritakan alasan dan kontribusi yang ingin kamu berikan..." class="w-full rounded-xl border border-slate-200 bg-inputbg px-4 py-3 text-sm text-navy-900 placeholder:text-slate-500 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-100 dark:placeholder:text-slate-400">{{ old('motivation') }}</textarea>
            </div>

            <div>
                <label for="organizational-experience" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Pengalaman organisasi <span class="font-normal text-slate-500 dark:text-slate-400">(opsional)</span></label>
                <textarea id="organizational-experience" name="organizational_experience" rows="3" placeholder="Nama kegiatan, peran, dan tahun jika ada..." class="w-full rounded-xl border border-slate-200 bg-inputbg px-4 py-3 text-sm text-navy-900 placeholder:text-slate-500 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-100 dark:placeholder:text-slate-400">{{ old('organizational_experience') }}</textarea>
            </div>
        </div>

        <!-- 3. UPLOAD BERKAS MANUAL (TAHAP 1) -->
        <div id="berkas-persyaratan" class="scroll-mt-24 space-y-4 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="flex items-center gap-2 border-b border-slate-100 pb-3 text-base font-extrabold text-navy-900 dark:border-slate-800 dark:text-white">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-teal-100 text-xs font-extrabold text-teal-700 dark:bg-teal-950 dark:text-teal-300">3</span>
                <span>Upload Berkas Persyaratan Administrasi</span>
            </h2>
            <p class="rounded-xl bg-softbg p-3 text-xs leading-5 text-slate-600 dark:bg-slate-950/60 dark:text-slate-400">Format PDF, JPG, atau PNG. Maksimal <strong>10 MB per file</strong>. Pastikan dokumen terbaca jelas dan isi nomor WhatsApp yang aktif saat ini.</p>

            <div class="space-y-2 rounded-2xl border border-teal-200/80 bg-teal-50/40 p-4 dark:border-teal-900/60 dark:bg-teal-950/20">
                <label for="phone" class="block text-sm font-bold text-navy-900 dark:text-white">Nomor WhatsApp Aktif <span class="text-rose-600">*</span></label>
                <p class="text-xs leading-5 text-slate-600 dark:text-slate-400">Wajib diisi ulang dengan nomor WhatsApp yang aktif saat ini untuk koordinasi seleksi berkas dan jadwal wawancara.</p>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" inputmode="tel" placeholder="Contoh: 081234567890" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-navy-900 placeholder:text-slate-500 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-400">
                @error('phone')
                    <p class="text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-3 pt-1 sm:grid-cols-2">
                <div class="space-y-2 rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-800/50">
                    <label for="ktm-file" class="block text-sm font-bold text-navy-900 dark:text-white">Kartu Tanda Mahasiswa <span class="text-rose-600">*</span></label>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Scan atau foto KTM aktif. Maksimal 10 MB.</p>
                    <input id="ktm-file" type="file" name="ktm_file" required accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-teal-800 hover:file:bg-teal-100 dark:text-slate-300 dark:file:bg-teal-950 dark:file:text-teal-300 dark:hover:file:bg-teal-900">
                </div>

                <div class="space-y-2 rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-800/50">
                    <label for="krs-file" class="block text-sm font-bold text-navy-900 dark:text-white">KRS / KHS aktif <span class="text-rose-600">*</span></label>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Dokumen semester berjalan. Maksimal 10 MB.</p>
                    <input id="krs-file" type="file" name="krs_file" required accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-teal-800 hover:file:bg-teal-100 dark:text-slate-300 dark:file:bg-teal-950 dark:file:text-teal-300 dark:hover:file:bg-teal-900">
                </div>

                <div class="space-y-2 rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-800/50">
                    <label for="photo-file" class="block text-sm font-bold text-navy-900 dark:text-white">Pas foto terbaru <span class="text-rose-600">*</span></label>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Foto formal dan terlihat jelas. Maksimal 10 MB.</p>
                    <input id="photo-file" type="file" name="photo_file" required accept=".jpg,.jpeg,.png" class="w-full text-xs text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-teal-800 hover:file:bg-teal-100 dark:text-slate-300 dark:file:bg-teal-950 dark:file:text-teal-300 dark:hover:file:bg-teal-900">
                </div>

                <div class="space-y-2 rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-800/50">
                    <label for="commitment-letter" class="block text-sm font-bold text-navy-900 dark:text-white">Surat pernyataan <span class="font-medium text-slate-500 dark:text-slate-400">(opsional)</span></label>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Surat kesediaan bermaterai, jika tersedia. Maksimal 10 MB.</p>
                    <input id="commitment-letter" type="file" name="commitment_letter" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-teal-800 hover:file:bg-teal-100 dark:text-slate-300 dark:file:bg-teal-950 dark:file:text-teal-300 dark:hover:file:bg-teal-900">
                </div>
            </div>
        </div>

        <div class="sticky bottom-20 z-20 -mx-4 border-t border-slate-200 bg-softbg/95 px-4 py-3 backdrop-blur dark:border-slate-800 dark:bg-slate-950/95">
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-teal-600/20 transition hover:bg-teal-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600">
                Kirim pendaftaran
                <svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"/></svg>
            </button>
        </div>
    </form>
</div>
@endsection
