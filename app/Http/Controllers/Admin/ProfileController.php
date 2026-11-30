<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('admin.profile', ['user' => $request->user()]);
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'profile_photo.required' => 'Pilih foto profil terlebih dahulu.',
            'profile_photo.image' => 'File yang diunggah harus berupa gambar.',
            'profile_photo.mimes' => 'Foto profil harus berformat JPG, PNG, atau WebP.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $user = $request->user();
        $previousPhotoPath = $user->profile_photo_path;
        $photoPath = $validated['profile_photo']->store('profile-photos', 'public');

        if (! $photoPath) {
            throw new RuntimeException('Foto profil gagal disimpan. Silakan coba lagi.');
        }

        $user->update(['profile_photo_path' => $photoPath]);

        if ($previousPhotoPath
            && Storage::disk('public')->exists($previousPhotoPath)
            && ! Storage::disk('public')->delete($previousPhotoPath)) {
            throw new RuntimeException('Foto profil diperbarui, tetapi foto sebelumnya gagal dihapus.');
        }

        return redirect()->route('admin.profile')->with('success', 'Foto profil berhasil diperbarui.');
    }
}
