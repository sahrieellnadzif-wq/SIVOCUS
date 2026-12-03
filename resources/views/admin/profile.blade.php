@extends('layouts.app')

@section('title', 'Profil Administrator')

@section('content')
<div class="mx-auto w-full max-w-3xl space-y-6">
    <header>
        <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-400">Akun panitia</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Profil Administrator</h1>
        <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-400">Informasi akun administrator dan foto profil.</p>
    </header>

    <section aria-label="Informasi akun administrator" class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center gap-4 border-b border-slate-100 pb-5 dark:border-slate-800">
            <x-profile-avatar :user="$user" size="h-14 w-14" />
            <div class="min-w-0">
                <h2 class="truncate text-lg font-extrabold text-slate-900 dark:text-white">{{ $user->name }}</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Administrator · {{ $user->nim }}</p>
            </div>
        </div>

        <form action="{{ route('admin.profile.photo') }}" method="POST" enctype="multipart/form-data" data-confirm-title="Simpan foto profil?" data-confirm-message="Foto profil administrator akan diperbarui." data-confirm-ok="Ya, Simpan" data-confirm-tone="primary" class="space-y-3 border-b border-slate-100 py-5 dark:border-slate-800">
            @csrf
            <div>
                <label for="profile-photo" class="block text-sm font-bold text-slate-900 dark:text-white">Foto profil</label>
                <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">Pilih foto JPG, PNG, atau WebP dengan ukuran maksimal 2 MB.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <input id="profile-photo" type="file" name="profile_photo" accept=".jpg,.jpeg,.png,.webp" required class="w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-teal-800 hover:file:bg-teal-100 dark:text-slate-300 dark:file:bg-teal-950 dark:file:text-teal-300 dark:hover:file:bg-teal-900">
                <button type="submit" class="shrink-0 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-teal-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-600">
                    Simpan foto
                </button>
            </div>
        </form>

        <dl class="mt-5 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/60">
                <dt class="text-xs font-semibold text-slate-500 dark:text-slate-400">Nama lengkap</dt>
                <dd class="mt-1 break-words text-sm font-bold text-slate-900 dark:text-white">{{ $user->name }}</dd>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/60">
                <dt class="text-xs font-semibold text-slate-500 dark:text-slate-400">Username / NIM</dt>
                <dd class="mt-1 text-sm font-bold text-slate-900 dark:text-white">{{ $user->nim }}</dd>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/60">
                <dt class="text-xs font-semibold text-slate-500 dark:text-slate-400">Email</dt>
                <dd class="mt-1 break-words text-sm font-bold text-slate-900 dark:text-white">{{ $user->email ?: 'Belum diisi' }}</dd>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/60">
                <dt class="text-xs font-semibold text-slate-500 dark:text-slate-400">Nomor WhatsApp</dt>
                <dd class="mt-1 text-sm font-bold text-slate-900 dark:text-white">{{ $user->phone ?: 'Belum diisi' }}</dd>
            </div>
        </dl>
    </section>

    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-lg py-2 text-sm font-semibold text-teal-700 transition hover:text-teal-800 dark:text-teal-400 dark:hover:text-teal-300">
        <span aria-hidden="true">←</span> Kembali ke panel seleksi
    </a>
</div>
@endsection
