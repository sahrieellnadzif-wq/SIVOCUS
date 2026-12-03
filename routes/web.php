<?php

use App\Http\Controllers\Admin\AdminDashboardController as AdminDashboard;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Http\Controllers\NotificationController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Fallback penyajian file unggahan (agar foto profil, banner, dan berkas tampil di shared hosting tanpa symlink)
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim($path, '/');

    abort_if(
        $cleanPath === ''
        || str_contains($cleanPath, '..')
        || str_contains($cleanPath, "\0")
        || ! Storage::disk('public')->exists($cleanPath),
        404
    );

    return Storage::disk('public')->response($cleanPath, null, [
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->where('path', '.*')->name('storage.fallback');

// Halaman Utama (Landing Page SIVOCUS)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Pusat Notifikasi (Mahasiswa & Admin)
Route::middleware(['auth', PreventBackHistory::class])->prefix('notifikasi')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/baca-semua', [NotificationController::class, 'markAllAsRead'])->name('read-all');
    Route::post('/{id}/baca', [NotificationController::class, 'markAsRead'])->name('read');
    Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
});

// Area Mahasiswa (Wajib Login)
Route::middleware(['auth', PreventBackHistory::class])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaDashboard::class, 'index'])->name('dashboard');
    Route::get('/status', [MahasiswaDashboard::class, 'status'])->name('status');
    Route::get('/jadwal', [MahasiswaDashboard::class, 'schedule'])->name('schedule');
    Route::get('/kegiatan/{event:slug}', [MahasiswaDashboard::class, 'showEvent'])->name('events.show');
    Route::get('/daftar/{event:slug}', [MahasiswaDashboard::class, 'showRegistrationForm'])->name('register');
    Route::post('/daftar/{event:slug}', [MahasiswaDashboard::class, 'storeRegistration'])->name('register.store');
    Route::get('/profil', [MahasiswaDashboard::class, 'profile'])->name('profile');
    Route::post('/profil/foto', [MahasiswaDashboard::class, 'updateProfilePhoto'])->name('profile.photo');
    Route::get('/bantuan', [MahasiswaDashboard::class, 'help'])->name('help');
});

// Area Admin / Panitia (Wajib Login & Role Admin)
Route::middleware(['auth', EnsureAdmin::class, PreventBackHistory::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/profil', [AdminProfileController::class, 'show'])->name('profile');
    Route::post('/profil/foto', [AdminProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::get('/kegiatan', [AdminEventController::class, 'index'])->name('events.index');
    Route::get('/kegiatan/buat', [AdminEventController::class, 'create'])->name('events.create');
    Route::post('/kegiatan', [AdminEventController::class, 'store'])->name('events.store');
    Route::get('/kegiatan/{event}/edit', [AdminEventController::class, 'edit'])->name('events.edit');
    Route::put('/kegiatan/{event}', [AdminEventController::class, 'update'])->name('events.update');
    Route::delete('/kegiatan/{event}', [AdminEventController::class, 'destroy'])->name('events.destroy');
    Route::get('/pendaftar/{id}', [AdminDashboard::class, 'detailApplication'])->name('detail');
    Route::post('/pendaftar/{id}/review-berkas', [AdminDashboard::class, 'reviewBerkas'])->name('review.berkas');
    Route::post('/pendaftar/{id}/jadwal-wawancara', [AdminDashboard::class, 'scheduleInterview'])->name('schedule.interview');
    Route::post('/pendaftar/{id}/nilai-wawancara', [AdminDashboard::class, 'gradeInterview'])->name('grade.interview');
    Route::get('/export-csv', [AdminDashboard::class, 'exportCsv'])->name('export.csv');
});
