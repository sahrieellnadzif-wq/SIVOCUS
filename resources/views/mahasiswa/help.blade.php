@extends('layouts.app')

@section('title', 'Bantuan Pengguna')

@section('content')
<div class="mx-auto w-full max-w-3xl space-y-6">
    <header>
        <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-400">Pusat informasi</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-navy-900 dark:text-white">Bantuan Pengguna</h1>
        <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-400">Panduan singkat menggunakan portal pendaftaran volunteer.</p>
    </header>

    <section aria-label="Panduan penggunaan" class="space-y-3">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-extrabold text-navy-900 dark:text-white">Bagaimana cara mendaftar?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">Pilih kegiatan pada bagian Beranda, tekan “Lihat detail & daftar”, lengkapi data dan pilihan divisi, lalu unggah berkas persyaratan sebelum mengirim formulir. Surat pernyataan bersifat opsional.</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-extrabold text-navy-900 dark:text-white">Berkas apa saja yang perlu disiapkan?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">Siapkan scan KTM, KRS/KHS aktif, dan pas foto. Surat pernyataan bersifat opsional. Berkas diterima dalam format PDF atau gambar sesuai petunjuk di formulir; setiap berkas maksimal 10 MB.</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-extrabold text-navy-900 dark:text-white">Di mana saya bisa melihat status seleksi?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">Buka menu Status untuk melihat nomor pendaftaran, pilihan divisi, catatan seleksi berkas, dan perkembangan wawancara.</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="font-extrabold text-navy-900 dark:text-white">Di mana jadwal wawancara muncul?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">Jika panitia sudah menetapkan jadwal, informasi waktu, metode, dan lokasi akan muncul di bagian Jadwal.</p>
        </article>
    </section>

    <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-2 rounded-lg py-2 text-sm font-semibold text-teal-700 transition hover:text-teal-800 dark:text-teal-400 dark:hover:text-teal-300">
        <span aria-hidden="true">←</span> Kembali ke beranda
    </a>
</div>
@endsection
