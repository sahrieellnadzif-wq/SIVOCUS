<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Event;
use App\Models\User;
use App\Notifications\VolunteerNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with('creator')
            ->withCount(['applications', 'divisions'])
            ->latest()
            ->get();

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEventRequest($request);

        $bannerImagePath = null;
        if ($request->hasFile('banner_image')) {
            $bannerImagePath = $request->file('banner_image')->store('event-banners', 'public');

            if (! $bannerImagePath) {
                throw new RuntimeException('Foto kegiatan gagal disimpan. Silakan coba lagi.');
            }
        }

        try {
            $event = DB::transaction(function () use ($validated, $bannerImagePath): Event {
                $divisionData = $validated['divisions'];
                unset($validated['divisions'], $validated['banner_image']);

                $baseSlug = Str::slug($validated['title']) ?: 'event';
                $slug = $baseSlug;
                $suffix = 2;

                while (Event::where('slug', $slug)->exists()) {
                    $slug = "{$baseSlug}-{$suffix}";
                    $suffix++;
                }

                $event = Event::create([
                    ...$validated,
                    'created_by' => Auth::id(),
                    'slug' => $slug,
                    'banner_image' => $bannerImagePath,
                    'is_active' => true,
                ]);

                $event->divisions()->createMany($divisionData);

                return $event;
            });
        } catch (Throwable $exception) {
            if ($bannerImagePath && ! Storage::disk('public')->delete($bannerImagePath)) {
                report(new RuntimeException('Foto kegiatan gagal dibersihkan setelah pembuatan kegiatan dibatalkan.'));
            }

            throw $exception;
        }

        $students = User::where('role', 'mahasiswa')->get();
        if ($students->isNotEmpty()) {
            Notification::send($students, new VolunteerNotification(
                title: 'Kegiatan Volunteer Baru Dibuka',
                message: "Kegiatan \"{$event->title}\" kini tersedia dengan total kuota {$event->target_quota} volunteer. Cek detail dan divisi yang tersedia.",
                category: 'event_baru',
                actionUrl: route('mahasiswa.events.show', $event, false),
                actionLabel: 'Lihat Detail Kegiatan',
                meta: [
                    'event' => $event->title,
                ],
            ));
        }

        return redirect()->route('admin.events.index')
            ->with('success', "Kegiatan {$event->title} berhasil dibuat dan siap ditampilkan sesuai jadwal pendaftaran.");
    }

    public function edit(Event $event): View
    {
        abort_unless($event->isOwnedBy(Auth::user()), 403, 'Hanya admin pembuat kegiatan yang dapat mengedit kegiatan ini.');

        $event->load('divisions');
        $usedDivisionIds = $this->usedDivisionIdsForEvent($event);

        return view('admin.events.edit', compact('event', 'usedDivisionIds'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        abort_unless($event->isOwnedBy(Auth::user()), 403, 'Hanya admin pembuat kegiatan yang dapat mengubah kegiatan ini.');

        $validated = $this->validateEventRequest($request, allowDivisionIds: true);

        $newBannerPath = null;
        $previousBannerPath = $event->banner_image;

        if ($request->hasFile('banner_image')) {
            $newBannerPath = $request->file('banner_image')->store('event-banners', 'public');

            if (! $newBannerPath) {
                throw new RuntimeException('Foto kegiatan baru gagal disimpan. Silakan coba lagi.');
            }
        }

        try {
            DB::transaction(function () use ($event, $validated, $newBannerPath): void {
                $divisionRows = $validated['divisions'];
                unset($validated['divisions'], $validated['banner_image']);

                $updateData = [...$validated];
                if ($newBannerPath !== null) {
                    $updateData['banner_image'] = $newBannerPath;
                }

                $event->update($updateData);

                $existingDivisions = $event->divisions()->get()->keyBy('id');
                $usedDivisionIds = $this->usedDivisionIdsForEvent($event);
                $keptIds = [];

                foreach ($divisionRows as $row) {
                    $divisionId = isset($row['id']) ? (int) $row['id'] : null;
                    $payload = [
                        'name' => $row['name'],
                        'target_quota' => $row['target_quota'],
                        'job_description' => $row['job_description'] ?? null,
                        'special_requirements' => $row['special_requirements'] ?? null,
                    ];

                    if ($divisionId && $existingDivisions->has($divisionId)) {
                        $existingDivisions->get($divisionId)->update($payload);
                        $keptIds[] = $divisionId;
                    } else {
                        $created = $event->divisions()->create($payload);
                        $keptIds[] = $created->id;
                    }
                }

                $deletableIds = $existingDivisions->keys()
                    ->diff($keptIds)
                    ->diff($usedDivisionIds)
                    ->all();

                if (! empty($deletableIds)) {
                    $event->divisions()->whereIn('id', $deletableIds)->delete();
                }
            });
        } catch (Throwable $exception) {
            if ($newBannerPath && Storage::disk('public')->exists($newBannerPath)) {
                Storage::disk('public')->delete($newBannerPath);
            }

            throw $exception;
        }

        if ($newBannerPath && $previousBannerPath && Storage::disk('public')->exists($previousBannerPath)) {
            Storage::disk('public')->delete($previousBannerPath);
        }

        return redirect()->route('admin.events.index')
            ->with('success', "Perubahan pada kegiatan {$event->title} berhasil disimpan.");
    }

    public function destroy(Event $event): RedirectResponse
    {
        abort_unless($event->isOwnedBy(Auth::user()), 403, 'Hanya admin pembuat kegiatan yang dapat menghapus kegiatan ini.');

        $bannerImagePath = $event->banner_image;

        $deleted = DB::transaction(function () use ($event): bool {
            $event = Event::query()->lockForUpdate()->findOrFail($event->id);

            if ($event->applications()->exists()) {
                return false;
            }

            $event->delete();

            return true;
        });

        if (! $deleted) {
            return redirect()->route('admin.events.index')
                ->with('error', 'Kegiatan tidak bisa dihapus karena sudah memiliki pendaftar. Riwayat pendaftaran dan seleksi tetap disimpan.');
        }

        if ($bannerImagePath
            && Storage::disk('public')->exists($bannerImagePath)
            && ! Storage::disk('public')->delete($bannerImagePath)) {
            throw new RuntimeException('Kegiatan berhasil dihapus, tetapi foto kegiatan gagal dibersihkan.');
        }

        return redirect()->route('admin.events.index')
            ->with('success', 'Kegiatan dan seluruh divisinya berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEventRequest(Request $request, bool $allowDivisionIds = false): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'registration_start' => ['required', 'date'],
            'registration_end' => ['required', 'date', 'after:registration_start'],
            'event_start' => ['required', 'date'],
            'event_end' => ['required', 'date', 'after:event_start'],
            'announcement_date' => ['nullable', 'date', 'after:registration_end'],
            'target_quota' => ['required', 'integer', 'min:1', 'max:10000'],
            'divisions' => ['required', 'array', 'min:1'],
            'divisions.*.name' => ['required', 'string', 'max:255'],
            'divisions.*.target_quota' => ['required', 'integer', 'min:1', 'max:10000'],
            'divisions.*.job_description' => ['nullable', 'string', 'max:2000'],
            'divisions.*.special_requirements' => ['nullable', 'string', 'max:2000'],
        ];

        if ($allowDivisionIds) {
            $rules['divisions.*.id'] = ['nullable', 'integer'];
        }

        return $request->validate($rules, [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'integer' => ':attribute harus berupa angka.',
            'min.numeric' => ':attribute minimal :min.',
            'max.numeric' => ':attribute maksimal :max.',
            'date' => ':attribute harus berupa tanggal dan waktu yang valid.',
            'after' => ':attribute harus setelah :date.',
            'array' => ':attribute harus berupa daftar yang valid.',
            'min.array' => 'Tambahkan minimal :min :attribute.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => 'Format :attribute harus JPG, PNG, atau WebP.',
            'banner_image.image' => 'Foto kegiatan harus berupa gambar.',
            'banner_image.mimes' => 'Foto kegiatan harus berformat JPG, PNG, atau WebP.',
            'banner_image.max' => 'Ukuran foto kegiatan maksimal 5 MB.',
            'banner_image.uploaded' => 'Foto kegiatan gagal diunggah. Pastikan ukuran file tidak lebih dari 5 MB.',
            'registration_end.after' => 'Tanggal tutup pendaftaran harus setelah tanggal buka.',
            'event_end.after' => 'Tanggal selesai kegiatan harus setelah tanggal mulai.',
            'announcement_date.after' => 'Tanggal pengumuman harus setelah pendaftaran ditutup.',
            'divisions.required' => 'Tambahkan minimal satu divisi untuk kegiatan ini.',
            'divisions.min' => 'Tambahkan minimal satu divisi untuk kegiatan ini.',
            'divisions.*.name.required' => 'Nama setiap divisi wajib diisi.',
            'divisions.*.target_quota.required' => 'Kuota setiap divisi wajib diisi.',
        ], [
            'title' => 'Nama kegiatan',
            'description' => 'Deskripsi',
            'banner_image' => 'Foto kegiatan',
            'registration_start' => 'Waktu buka pendaftaran',
            'registration_end' => 'Waktu tutup pendaftaran',
            'event_start' => 'Waktu mulai kegiatan',
            'event_end' => 'Waktu selesai kegiatan',
            'announcement_date' => 'Waktu pengumuman hasil',
            'target_quota' => 'Total kuota volunteer',
            'divisions' => 'divisi',
            'divisions.*.name' => 'Nama divisi',
            'divisions.*.target_quota' => 'Kuota divisi',
            'divisions.*.job_description' => 'Deskripsi tugas divisi',
            'divisions.*.special_requirements' => 'Persyaratan khusus divisi',
        ]);
    }

    /**
     * @return array<int, int>
     */
    private function usedDivisionIdsForEvent(Event $event): array
    {
        $firstChoice = Application::where('event_id', $event->id)
            ->whereNotNull('division_first_choice_id')
            ->pluck('division_first_choice_id');

        $secondChoice = Application::where('event_id', $event->id)
            ->whereNotNull('division_second_choice_id')
            ->pluck('division_second_choice_id');

        return $firstChoice->merge($secondChoice)->unique()->map(fn ($id) => (int) $id)->values()->all();
    }
}
