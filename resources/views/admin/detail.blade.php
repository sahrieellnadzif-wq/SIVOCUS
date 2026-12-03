@extends('layouts.app')

@section('title', 'Detail Seleksi Pendaftar')

@section('content')
<div class="mx-auto my-4 w-full max-w-7xl space-y-6">
    <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 flex items-center space-x-1 mb-1">
                <span>← Kembali ke Panel Admin</span>
            </a>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight dark:text-white">Detail Berkas & Proses Seleksi 2 Tahap</h1>
        </div>
        <div>
            @php $badge = $application->status_badge; @endphp
            <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold border {{ $badge['class'] }}">
                {{ $badge['label'] }}
            </span>
        </div>
    </div>

    <!-- Informasi Profil & Isian Manual Mahasiswa -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 dark:border-slate-800 dark:bg-slate-900">
            <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-2 dark:border-slate-800 dark:text-white">Identitas Mahasiswa</h3>
            <div>
                <div class="text-[11px] text-slate-400 font-bold uppercase dark:text-slate-500">Nama Lengkap</div>
                <div class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $application->user->name }}</div>
            </div>
            <div>
                <div class="text-[11px] text-slate-400 font-bold uppercase dark:text-slate-500">NIM</div>
                <div class="text-sm font-mono font-semibold text-slate-800 dark:text-slate-200">{{ $application->user->nim }}</div>
            </div>
            <div>
                <div class="text-[11px] text-slate-400 font-bold uppercase dark:text-slate-500">Fakultas</div>
                <div class="text-sm text-slate-700 dark:text-slate-300">{{ $application->faculty ?: '-' }}</div>
            </div>
            <div>
                <div class="text-[11px] text-slate-400 font-bold uppercase dark:text-slate-500">Prodi / Semester</div>
                <div class="text-sm text-slate-700 dark:text-slate-300">{{ $application->study_program }} (Semester {{ $application->current_semester }})</div>
            </div>
            <div>
                <div class="text-[11px] text-slate-400 font-bold uppercase dark:text-slate-500">WhatsApp</div>
                <div class="text-sm font-semibold text-emerald-700 dark:text-emerald-400">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $application->user->phone) }}" target="_blank" class="hover:underline">
                        {{ $application->user->phone }} ↗
                    </a>
                </div>
            </div>
            <div>
                <div class="text-[11px] text-slate-400 font-bold uppercase dark:text-slate-500">Divisi Utama</div>
                <div class="text-xs font-bold text-indigo-700 bg-indigo-50 p-2 rounded-lg mt-1 dark:bg-indigo-950/50 dark:text-indigo-300">
                    1. {{ $application->firstChoiceDivision->name }}
                </div>
            </div>
            <div>
                <div class="text-[11px] text-slate-400 font-bold uppercase dark:text-slate-500">Divisi Cadangan</div>
                <div class="text-xs font-medium text-slate-600 bg-slate-50 p-2 rounded-lg mt-1 dark:bg-slate-800/80 dark:text-slate-300">
                    2. {{ $application->secondChoiceDivision->name ?? '-' }}
                </div>
            </div>
            @if($application->portfolio_link)
                <div>
                    <div class="text-[11px] text-slate-400 font-bold uppercase dark:text-slate-500">Portofolio</div>
                    <a href="{{ $application->portfolio_link }}" target="_blank" class="text-xs text-blue-600 font-bold hover:underline break-all dark:text-blue-400">
                        {{ $application->portfolio_link }}
                    </a>
                </div>
            @endif
        </div>

        <div class="md:col-span-2 space-y-6">
            <!-- Esai Motivasi & Pengalaman -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 dark:border-slate-800 dark:bg-slate-900">
                <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-2 dark:border-slate-800 dark:text-white">Motivasi & Pengalaman</h3>
                <div>
                    <div class="text-xs font-bold text-slate-600 uppercase mb-1 dark:text-slate-400">Motivasi Bergabung:</div>
                    <p class="text-xs text-slate-700 leading-relaxed bg-slate-50 p-3.5 rounded-xl border border-slate-100 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">{{ $application->motivation }}</p>
                </div>
                <div>
                    <div class="text-xs font-bold text-slate-600 uppercase mb-1 dark:text-slate-400">Pengalaman Organisasi:</div>
                    <p class="text-xs text-slate-700 leading-relaxed bg-slate-50 p-3.5 rounded-xl border border-slate-100 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">{{ $application->organizational_experience ?: 'Belum ada pengalaman tercatat.' }}</p>
                </div>
            </div>

            <!-- Dokumen Berkas Fisik Upload -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 dark:border-slate-800 dark:bg-slate-900">
                <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-2 dark:border-slate-800 dark:text-white">Dokumen Berkas Persyaratan (Manual)</h3>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <a href="{{ asset('storage/' . $application->ktm_file_path) }}" target="_blank" class="p-3 border rounded-xl hover:bg-slate-50 transition text-xs flex items-center justify-between dark:border-slate-800 dark:hover:bg-slate-800/70">
                        <span class="font-bold text-slate-700 dark:text-slate-300">Scan KTM</span>
                        <span class="font-bold text-indigo-600 dark:text-indigo-400">Lihat file</span>
                    </a>
                    <a href="{{ asset('storage/' . $application->krs_file_path) }}" target="_blank" class="p-3 border rounded-xl hover:bg-slate-50 transition text-xs flex items-center justify-between dark:border-slate-800 dark:hover:bg-slate-800/70">
                        <span class="font-bold text-slate-700 dark:text-slate-300">KRS / KHS Aktif</span>
                        <span class="font-bold text-indigo-600 dark:text-indigo-400">Lihat file</span>
                    </a>
                    <a href="{{ asset('storage/' . $application->photo_file_path) }}" target="_blank" class="p-3 border rounded-xl hover:bg-slate-50 transition text-xs flex items-center justify-between dark:border-slate-800 dark:hover:bg-slate-800/70">
                        <span class="font-bold text-slate-700 dark:text-slate-300">Pas Foto</span>
                        <span class="font-bold text-indigo-600 dark:text-indigo-400">Lihat file</span>
                    </a>
                    @if($application->commitment_letter_path)
                    <a href="{{ asset('storage/' . $application->commitment_letter_path) }}" target="_blank" class="p-3 border rounded-xl hover:bg-slate-50 transition text-xs flex items-center justify-between dark:border-slate-800 dark:hover:bg-slate-800/70">
                        <span class="font-bold text-slate-700 dark:text-slate-300">Surat Komitmen</span>
                        <span class="font-bold text-indigo-600 dark:text-indigo-400">Lihat file</span>
                    </a>
                    @else
                    <div class="p-3 border rounded-xl text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                        <span class="font-bold text-slate-700 dark:text-slate-300">Surat Komitmen</span>
                        <span class="ml-2">Tidak diunggah (opsional)</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- PANEL AKSI PROSES SELEKSI BERTAHAP -->
    <div class="space-y-6 pt-2">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- TAHAP 1: Seleksi Berkas -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center space-x-2 border-b border-slate-100 pb-3 dark:border-slate-800">
                    <span class="w-6 h-6 rounded-lg bg-teal-600 text-white flex items-center justify-center text-xs font-black">1</span>
                    <h3 class="font-bold text-slate-900 text-sm dark:text-white">Tahap 1: Seleksi Administrasi & Berkas</h3>
                </div>

                <form action="{{ route('admin.review.berkas', $application->id) }}" method="POST" data-confirm-title="Simpan hasil seleksi berkas?" data-confirm-message="Status berkas pendaftar akan diperbarui dan dikirim ke notifikasi mahasiswa." data-confirm-ok="Ya, Simpan" data-confirm-tone="primary" class="space-y-3">
                    @csrf
                    <div>
                        <label for="review-notes" class="block text-xs font-bold text-slate-700 mb-1 dark:text-slate-300">Catatan / alasan (wajib jika berkas ditolak)</label>
                        <textarea id="review-notes" name="notes" rows="2" maxlength="2000" placeholder="Contoh: Scan KRS tidak terbaca, silakan unggah dokumen yang jelas." class="w-full text-xs p-2.5 rounded-lg border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:bg-slate-800">{{ old('notes', $application->berkas_review_notes) }}</textarea>
                        @error('notes')
                            <p role="alert" class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" name="status" value="lolos_berkas" data-confirm-title="Loloskan berkas pendaftar?" data-confirm-message="Pendaftar akan dinyatakan lolos seleksi berkas." data-confirm-ok="Ya, Loloskan" data-confirm-tone="primary" class="flex-1 py-2 px-3 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-lg text-xs transition">
                            Loloskan Berkas
                        </button>
                        <button type="submit" name="status" value="tidak_lolos_berkas" data-confirm-title="Tolak berkas pendaftar?" data-confirm-message="Pendaftar akan dinyatakan tidak lolos seleksi berkas." data-confirm-ok="Ya, Tolak" data-confirm-tone="danger" class="flex-1 py-2 px-3 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-lg text-xs transition">
                            Tolak Berkas
                        </button>
                    </div>
                </form>
            </div>

            <!-- TAHAP 2: Penjadwalan Wawancara -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center space-x-2 border-b border-slate-100 pb-3 dark:border-slate-800">
                    <span class="w-6 h-6 rounded-lg bg-teal-600 text-white flex items-center justify-center text-xs font-black">2</span>
                    <h3 class="font-bold text-slate-900 text-sm dark:text-white">Tahap 2: Jadwal Wawancara</h3>
                </div>

                @if(in_array($application->status, ['menunggu_berkas', 'tidak_lolos_berkas']))
                    <div class="bg-slate-50 p-4 rounded-xl text-center text-xs text-slate-400 dark:bg-slate-800/60 dark:text-slate-400">
                        Pendaftar harus dinyatakan <strong>Lolos Berkas</strong> terlebih dahulu sebelum dapat dijadwalkan wawancara.
                    </div>
                @else
                    <!-- Form Penjadwalan Wawancara -->
                    <form action="{{ route('admin.schedule.interview', $application->id) }}" method="POST" data-confirm-title="Simpan jadwal wawancara?" data-confirm-message="Jadwal wawancara akan langsung tampil di akun mahasiswa." data-confirm-ok="Ya, Simpan" data-confirm-tone="primary" class="space-y-3">
                        @csrf
                        <div class="text-xs font-bold text-slate-700 dark:text-slate-300">Atur / Ubah Jadwal Wawancara:</div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <x-admin.datetime-picker
                                name="scheduled_at"
                                label="Tanggal dan waktu wawancara"
                                :value="$application->interview?->scheduled_at?->format('Y-m-d\TH:i')"
                                accent="teal"
                                required
                            />
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Metode Wawancara <span class="text-rose-600">*</span></label>
                                <select name="method" class="sivocus-select w-full min-w-0 rounded-xl border border-slate-200 border-l-[3px] border-l-teal-500 bg-white px-3.5 py-3 text-sm font-semibold text-slate-700 shadow-xs focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-teal-500/10 dark:border-slate-700 dark:border-l-teal-400 dark:bg-slate-800 dark:text-slate-100 dark:focus:border-teal-400 dark:focus:bg-slate-800">
                                    <option value="offline" class="bg-white text-slate-800 dark:bg-slate-800 dark:text-slate-100" {{ ($application->interview && $application->interview->method === 'offline') ? 'selected' : '' }}>Offline (Tatap Muka)</option>
                                    <option value="online" class="bg-white text-slate-800 dark:bg-slate-800 dark:text-slate-100" {{ ($application->interview && $application->interview->method === 'online') ? 'selected' : '' }}>Online (GMeet / Zoom)</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-300">Ruangan / Tautan Wawancara <span class="text-rose-600">*</span></label>
                            <input type="text" name="location_details" required placeholder="Ruangan / Link Meet (contoh: Gedung Siber Lt. 8 / https://meet.google.com/...)"
                                value="{{ $application->interview ? $application->interview->location_details : '' }}"
                                class="w-full text-xs p-2.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-teal-400 dark:focus:bg-slate-800">
                        </div>
                        <button type="submit" class="w-full py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-lg text-xs transition">
                            Simpan Jadwal Wawancara
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- TAHAP 3: Penilaian & Keputusan Akhir Wawancara (Tabel Terpisah & Rapi) -->
        @if($application->interview && $application->interview->scheduled_at)
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 dark:border-slate-800">
                    <div class="flex items-center space-x-2">
                        <span class="w-6 h-6 rounded-lg bg-navy-900 text-white flex items-center justify-center text-xs font-black dark:bg-teal-600">3</span>
                        <h3 class="font-bold text-slate-900 text-sm dark:text-white">Tahap 3: Hasil & Penilaian Wawancara</h3>
                    </div>
                    @if($application->interview->scheduled_at->isPast())
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:border-emerald-900/60 dark:bg-emerald-950/40 dark:text-emerald-300">
                            Wawancara Selesai Dilaksanakan ({{ $application->interview->scheduled_at->format('d M Y, H:i') }})
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 dark:border-amber-900/60 dark:bg-amber-950/40 dark:text-amber-300">
                            Jadwal: {{ $application->interview->scheduled_at->format('d M Y, H:i') }} (Menunggu Pelaksanaan)
                        </span>
                    @endif
                </div>

                <form action="{{ route('admin.grade.interview', $application->id) }}" method="POST" data-confirm-title="Simpan keputusan wawancara?" data-confirm-message="Nilai dan keputusan akhir akan dikirim ke akun mahasiswa." data-confirm-ok="Ya, Simpan" data-confirm-tone="primary" class="space-y-4 pt-1">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1 dark:text-slate-300">Skor Wawancara (0-100):</label>
                            <input type="number" name="score" min="0" max="100" required 
                                value="{{ $application->interview ? $application->interview->score : '' }}"
                                placeholder="85" class="w-full text-xs p-2.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 font-bold dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-teal-400 dark:focus:bg-slate-800">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1 dark:text-slate-300">Keputusan Akhir Seleksi:</label>
                            <select name="final_decision" required class="sivocus-select w-full rounded-xl border border-slate-200 border-l-[3px] border-l-teal-500 bg-slate-50 p-2.5 text-xs font-bold text-slate-800 shadow-xs focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 dark:border-slate-700 dark:border-l-teal-400 dark:bg-slate-800 dark:text-slate-100 dark:focus:border-teal-400 dark:focus:bg-slate-800">
                                <option value="lolos_wawancara" class="bg-white text-slate-800 dark:bg-slate-800 dark:text-slate-100" {{ $application->status === 'lolos_wawancara' ? 'selected' : '' }}>LOLOS (DITERIMA FINAL)</option>
                                <option value="tidak_lolos_wawancara" class="bg-white text-slate-800 dark:bg-slate-800 dark:text-slate-100" {{ $application->status === 'tidak_lolos_wawancara' ? 'selected' : '' }}>TIDAK LOLOS</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1 dark:text-slate-300">Catatan Evaluasi Pewawancara:</label>
                        <textarea name="notes" rows="3" placeholder="Catatan pewawancara mengenai komitmen, kemampuan komunikasi, dan kesesuaian divisi pendaftar..." 
                            class="w-full text-xs p-2.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-400 dark:focus:border-teal-400 dark:focus:bg-slate-800">{{ $application->interview ? $application->interview->notes : '' }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 bg-navy-900 hover:bg-navy-800 text-white font-bold rounded-xl text-xs transition shadow-sm dark:bg-teal-600 dark:hover:bg-teal-700">
                        Simpan Penilaian & Putuskan Kelulusan
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
