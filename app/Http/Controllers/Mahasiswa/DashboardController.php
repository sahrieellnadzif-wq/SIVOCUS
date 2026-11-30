<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Event;
use App\Models\User;
use App\Notifications\VolunteerNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class DashboardController extends Controller
{
    private const FACULTIES = [
        'Fakultas Ilmu Tarbiyah dan Keguruan',
        'Fakultas Ekonomi dan Bisnis Islam',
        'Fakultas Ushuluddin dan Adab',
        'Fakultas Dakwah dan Komunikasi Islam',
        'Fakultas Syariah',
    ];

    public function index()
    {
        $user = Auth::user();
        $events = Event::with('divisions')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();
        $openRegistrationCount = $events
            ->filter(fn (Event $event): bool => $event->registrationStatus() === 'open')
            ->count();
        $applications = $user->applications()
            ->with(['event', 'firstChoiceDivision', 'secondChoiceDivision', 'interview'])
            ->whereIn('event_id', $events->modelKeys())
            ->get()
            ->keyBy('event_id');
        $totalApplicants = Application::whereIn('event_id', $events->modelKeys())->count();

        return view('mahasiswa.dashboard', compact('user', 'events', 'applications', 'totalApplicants', 'openRegistrationCount') + [
            'page' => 'home',
        ]);
    }

    public function status(): View
    {
        return $this->applicationPage('status');
    }

    public function schedule(): View
    {
        return $this->applicationPage('schedule');
    }

    public function showEvent(Event $event): View
    {
        $user = Auth::user();
        abort_unless($event->is_active, 404);

        $event->load('divisions');
        $application = $user->applications()
            ->with(['event', 'firstChoiceDivision', 'secondChoiceDivision', 'interview'])
            ->where('event_id', $event->id)
            ->first();

        return view('mahasiswa.events.show', [
            'user' => $user,
            'event' => $event,
            'application' => $application,
            'registrationStatus' => $event->registrationStatus(),
        ]);
    }

    private function applicationPage(string $page): View
    {
        $user = Auth::user();
        $applications = $user->applications()
            ->with(['event', 'firstChoiceDivision', 'secondChoiceDivision', 'interview'])
            ->latest()
            ->get();

        return view('mahasiswa.dashboard', compact('user', 'applications', 'page'));
    }

    public function showRegistrationForm(Event $event): View|RedirectResponse
    {
        $user = Auth::user();
        abort_unless($event->is_active, 404);

        $existing = $user->applications()->where('event_id', $event->id)->exists();
        if ($existing) {
            return redirect()->route('mahasiswa.dashboard')->with('info', 'Anda sudah mengajukan pendaftaran.');
        }

        if ($event->registrationStatus() !== 'open') {
            return redirect()->route('mahasiswa.dashboard')
                ->with('info', $this->registrationAvailabilityMessage($event));
        }

        $event->load('divisions');

        return view('mahasiswa.register', [
            'user' => $user,
            'event' => $event,
            'faculties' => self::FACULTIES,
        ]);
    }

    public function storeRegistration(Request $request, Event $event): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($event->is_active, 404);
        if ($user->applications()->where('event_id', $event->id)->exists()) {
            return redirect()->route('mahasiswa.dashboard')->with('info', 'Anda sudah mengajukan pendaftaran untuk kegiatan ini.');
        }

        if ($event->registrationStatus() !== 'open') {
            return redirect()->route('mahasiswa.dashboard')
                ->with('info', $this->registrationAvailabilityMessage($event));
        }

        $request->validate([
            'phone' => ['required', 'string', 'min:10', 'max:20', 'regex:/^(\+62|62|0)8[0-9]{8,15}$/'],
            'faculty' => ['required', 'string', 'max:150', Rule::in(self::FACULTIES)],
            'study_program' => 'required|string|max:100',
            'current_semester' => 'required|integer|min:1|max:14',
            'division_first_choice_id' => ['required', Rule::exists('event_divisions', 'id')->where('event_id', $event->id)],
            'division_second_choice_id' => ['nullable', 'different:division_first_choice_id', Rule::exists('event_divisions', 'id')->where('event_id', $event->id)],
            'motivation' => 'required|string|min:20',
            'organizational_experience' => 'nullable|string',
            'portfolio_link' => 'nullable|url',
            // File berkas manual (PDF/JPG/PNG max 10 MB)
            'ktm_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'krs_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'photo_file' => 'required|file|mimes:jpg,jpeg,png|max:10240',
            'commitment_letter' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'phone.required' => 'Nomor WhatsApp aktif wajib diisi pada proses pemberkasan.',
            'phone.min' => 'Nomor WhatsApp minimal 10 digit.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid. Gunakan awalan 08 atau 628 (contoh: 081234567890).',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'integer' => ':attribute harus berupa angka.',
            'min.numeric' => ':attribute minimal :min.',
            'max.numeric' => ':attribute maksimal :max.',
            'different' => ':attribute harus berbeda dari pilihan utama.',
            'exists' => ':attribute yang dipilih tidak tersedia untuk kegiatan ini.',
            'url' => ':attribute harus berupa tautan yang valid.',
            'file' => ':attribute harus berupa berkas yang valid.',
            'mimes' => 'Format :attribute harus PDF, JPG, JPEG, atau PNG.',
            'ktm_file.required' => 'Scan KTM wajib diunggah.',
            'krs_file.required' => 'Scan KRS / KHS aktif wajib diunggah.',
            'photo_file.required' => 'Pas foto terbaru wajib diunggah.',
            'ktm_file.max' => 'Ukuran file KTM maksimal 10 MB.',
            'krs_file.max' => 'Ukuran file KRS / KHS maksimal 10 MB.',
            'photo_file.max' => 'Ukuran pas foto maksimal 10 MB.',
            'commitment_letter.max' => 'Ukuran surat pernyataan maksimal 10 MB.',
            'ktm_file.uploaded' => 'File KTM gagal diunggah. Pastikan ukuran file tidak lebih dari 10 MB.',
            'krs_file.uploaded' => 'File KRS / KHS gagal diunggah. Pastikan ukuran file tidak lebih dari 10 MB.',
            'photo_file.uploaded' => 'Pas foto gagal diunggah. Pastikan ukuran file tidak lebih dari 10 MB.',
            'commitment_letter.uploaded' => 'Surat pernyataan gagal diunggah. Pastikan ukuran file tidak lebih dari 10 MB.',
            'motivation.min' => 'Motivasi minimal 20 karakter.',
            'faculty.in' => 'Pilih fakultas yang tersedia.',
            'current_semester.min' => 'Semester berjalan minimal semester 1.',
            'current_semester.max' => 'Semester berjalan maksimal semester 14.',
        ], [
            'phone' => 'Nomor WhatsApp',
            'faculty' => 'Fakultas',
            'study_program' => 'Program studi',
            'current_semester' => 'Semester berjalan',
            'division_first_choice_id' => 'Divisi pilihan utama',
            'division_second_choice_id' => 'Divisi pilihan cadangan',
            'motivation' => 'Motivasi',
            'organizational_experience' => 'Pengalaman organisasi',
            'portfolio_link' => 'Tautan portofolio',
            'ktm_file' => 'Berkas KTM',
            'krs_file' => 'Berkas KRS / KHS',
            'photo_file' => 'Pas foto',
            'commitment_letter' => 'Surat pernyataan',
        ]);

        // Simpan file berkas ke storage
        $ktmPath = $request->file('ktm_file')->store('berkas/ktm', 'public');
        $krsPath = $request->file('krs_file')->store('berkas/krs', 'public');
        $photoPath = $request->file('photo_file')->store('berkas/foto', 'public');
        $commitmentPath = $request->file('commitment_letter')?->store('berkas/surat', 'public');

        // Update nomor telepon user jika baru
        $user->update(['phone' => $request->phone]);

        // Generate Nomor Pendaftaran unik: REG-DIES1-YYYYMM-ID
        $count = Application::where('event_id', $event->id)->count() + 1;
        $regNumber = sprintf('REG-%s-%s-%04d', $event->slug, now()->format('Ym'), $count);

        $application = Application::create([
            'registration_number' => $regNumber,
            'user_id' => $user->id,
            'event_id' => $event->id,
            'division_first_choice_id' => $request->division_first_choice_id,
            'division_second_choice_id' => $request->division_second_choice_id,
            'current_semester' => $request->current_semester,
            'study_program' => $request->study_program,
            'faculty' => $request->faculty,
            'motivation' => $request->motivation,
            'organizational_experience' => $request->organizational_experience,
            'portfolio_link' => $request->portfolio_link,
            'ktm_file_path' => $ktmPath,
            'krs_file_path' => $krsPath,
            'photo_file_path' => $photoPath,
            'commitment_letter_path' => $commitmentPath,
            'status' => 'menunggu_berkas',
        ]);

        $application->loadMissing('firstChoiceDivision');
        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            $divisionName = $application->firstChoiceDivision?->name ?? 'Divisi Utama';
            Notification::send($admins, new VolunteerNotification(
                title: 'Pendaftaran Baru Masuk',
                message: "{$user->name} ({$user->nim}) mendaftar ke {$event->title} pada divisi {$divisionName}.",
                category: 'registration',
                actionUrl: route('admin.detail', $application->id, false),
                actionLabel: 'Periksa Berkas Pendaftar',
                meta: [
                    'event' => $event->title,
                    'reg_number' => $regNumber,
                    'division' => $divisionName,
                ],
            ));
        }

        return redirect()->route('mahasiswa.dashboard')->with('success', "Pendaftaran {$event->title} dan upload berkas berhasil dikirim! Silakan pantau tahapan seleksi.");
    }

    public function profile(): View
    {
        return view('mahasiswa.profile', ['user' => Auth::user()]);
    }

    public function updateProfilePhoto(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'profile_photo.required' => 'Pilih foto profil terlebih dahulu.',
            'profile_photo.image' => 'File yang diunggah harus berupa gambar.',
            'profile_photo.mimes' => 'Foto profil harus berformat JPG, PNG, atau WebP.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $user = Auth::user();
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

        return redirect()->route('mahasiswa.profile')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function help(): View
    {
        return view('mahasiswa.help');
    }

    private function registrationAvailabilityMessage(Event $event): string
    {
        return match ($event->registrationStatus()) {
            'upcoming' => 'Pendaftaran '.$event->title.' dibuka pada '.$event->registration_start->format('d M Y H:i').'.',
            'closed' => 'Pendaftaran '.$event->title.' sudah ditutup.',
            default => 'Pendaftaran '.$event->title.' belum tersedia.',
        };
    }
}
