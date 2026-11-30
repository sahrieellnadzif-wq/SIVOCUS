<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Event;
use App\Models\Interview;
use App\Notifications\VolunteerNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with('divisions')->where('is_active', true)->orderBy('id')->get();
        $event = $request->filled('event_id')
            ? $events->firstWhere('id', $request->integer('event_id'))
            : null;

        $query = Application::with(['user', 'firstChoiceDivision', 'secondChoiceDivision', 'interview'])
            ->whereIn('event_id', $event ? [$event->id] : $events->modelKeys());

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter divisi
        if ($request->filled('division_id')) {
            $query->where('division_first_choice_id', $request->division_id);
        }

        $applications = $query->latest()->paginate(15);

        // Ringkasan Statistik
        $applicationQuery = Application::whereIn('event_id', $event ? [$event->id] : $events->modelKeys());
        $statusCounts = (clone $applicationQuery)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->map(fn ($count) => (int) $count);

        $stats = [
            'total' => (int) $statusCounts->sum(),
            'menunggu_berkas' => $statusCounts->get('menunggu_berkas', 0),
            'lolos_berkas' => $statusCounts->get('lolos_berkas', 0) + $statusCounts->get('menunggu_wawancara', 0),
            'lolos_wawancara' => $statusCounts->get('lolos_wawancara', 0),
            'ditolak' => $statusCounts->get('tidak_lolos_berkas', 0) + $statusCounts->get('tidak_lolos_wawancara', 0),
        ];

        $stageStats = [
            ['label' => 'Menunggu Berkas', 'count' => $stats['menunggu_berkas'], 'color' => 'bg-amber-500'],
            ['label' => 'Lolos Berkas', 'count' => $statusCounts->get('lolos_berkas', 0), 'color' => 'bg-blue-500'],
            ['label' => 'Dijadwalkan Wawancara', 'count' => $statusCounts->get('menunggu_wawancara', 0), 'color' => 'bg-violet-500'],
            ['label' => 'Diterima Final', 'count' => $stats['lolos_wawancara'], 'color' => 'bg-emerald-500'],
            ['label' => 'Tidak Lolos Berkas', 'count' => $statusCounts->get('tidak_lolos_berkas', 0), 'color' => 'bg-rose-500'],
            ['label' => 'Tidak Lolos Wawancara', 'count' => $statusCounts->get('tidak_lolos_wawancara', 0), 'color' => 'bg-slate-500'],
        ];
        $stageStats = array_map(
            fn (array $stage): array => [
                ...$stage,
                'percentage' => $stats['total'] > 0
                    ? (int) round($stage['count'] / $stats['total'] * 100)
                    : 0,
            ],
            $stageStats
        );

        return view('admin.dashboard', compact('events', 'event', 'applications', 'stats', 'stageStats'));
    }

    public function detailApplication($id)
    {
        $application = Application::with(['user', 'firstChoiceDivision', 'secondChoiceDivision', 'interview.interviewer', 'reviewer'])
            ->findOrFail($id);

        return view('admin.detail', compact('application'));
    }

    /**
     * TAHAP 1: Seleksi Berkas
     */
    public function reviewBerkas(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:lolos_berkas,tidak_lolos_berkas',
            'notes' => 'required_if:status,tidak_lolos_berkas|nullable|string|max:2000',
        ], [
            'status.required' => 'Pilih hasil seleksi berkas.',
            'status.in' => 'Hasil seleksi berkas tidak valid.',
            'notes.required_if' => 'Alasan wajib diisi saat menolak berkas.',
            'notes.max' => 'Alasan maksimal 2000 karakter.',
        ], [
            'status' => 'hasil seleksi berkas',
            'notes' => 'alasan',
        ]);

        $application->update([
            'status' => $validated['status'],
            'berkas_reviewer_id' => Auth::id(),
            'berkas_review_notes' => $validated['notes'] ?? null,
            'berkas_reviewed_at' => now(),
        ]);

        $application->loadMissing(['user', 'event']);
        $eventTitle = $application->event?->title ?? 'Kegiatan Volunteer';

        if ($application->user) {
            if ($validated['status'] === 'lolos_berkas') {
                $noteSuffix = ! empty($validated['notes']) ? " Catatan panitia: {$validated['notes']}" : '';
                $application->user->notify(new VolunteerNotification(
                    title: 'Lolos Seleksi Berkas',
                    message: "Selamat! Berkas pendaftaran Anda untuk {$eventTitle} dinyatakan lolos. Pantau jadwal wawancara Anda secara berkala.{$noteSuffix}",
                    category: 'berkas_lolos',
                    actionUrl: route('mahasiswa.status', [], false),
                    actionLabel: 'Lihat Status Seleksi',
                    meta: [
                        'event' => $eventTitle,
                        'reg_number' => $application->registration_number,
                    ],
                ));
            } else {
                $noteSuffix = ! empty($validated['notes']) ? " Alasan: {$validated['notes']}" : '';
                $application->user->notify(new VolunteerNotification(
                    title: 'Hasil Seleksi Berkas',
                    message: "Mohon maaf, berkas pendaftaran Anda untuk {$eventTitle} belum lolos seleksi berkas.{$noteSuffix}",
                    category: 'berkas_ditolak',
                    actionUrl: route('mahasiswa.status', [], false),
                    actionLabel: 'Lihat Detail Status',
                    meta: [
                        'event' => $eventTitle,
                        'reg_number' => $application->registration_number,
                    ],
                ));
            }
        }

        $pesan = $validated['status'] === 'lolos_berkas'
            ? 'Pendaftar dinyatakan LOLOS Seleksi Berkas dan dapat dijadwalkan wawancara.'
            : 'Pendaftar dinyatakan TIDAK LOLOS Seleksi Berkas.';

        return back()->with('success', $pesan);
    }

    /**
     * TAHAP 2: Jadwalkan Wawancara
     */
    public function scheduleInterview(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        $validated = $request->validate([
            'scheduled_at' => 'required|date',
            'method' => 'required|in:offline,online',
            'location_details' => 'required|string|max:255',
        ], [
            'scheduled_at.required' => 'Tanggal dan waktu wawancara wajib diisi.',
            'scheduled_at.date' => 'Tanggal dan waktu wawancara tidak valid.',
            'method.required' => 'Pilih metode wawancara.',
            'method.in' => 'Metode wawancara tidak valid.',
            'location_details.required' => 'Lokasi atau tautan wawancara wajib diisi.',
            'location_details.string' => 'Lokasi atau tautan wawancara harus berupa teks.',
            'location_details.max' => 'Lokasi atau tautan wawancara maksimal 255 karakter.',
        ]);

        Interview::updateOrCreate(
            ['application_id' => $application->id],
            [
                'interviewer_id' => Auth::id(),
                'scheduled_at' => $validated['scheduled_at'],
                'method' => $validated['method'],
                'location_details' => $validated['location_details'],
            ]
        );

        $application->update(['status' => 'menunggu_wawancara']);

        $application->loadMissing(['user', 'event']);
        if ($application->user) {
            $eventTitle = $application->event?->title ?? 'Kegiatan Volunteer';
            $scheduleFormatted = Carbon::parse($validated['scheduled_at'])->translatedFormat('d M Y, H:i').' WIB';
            $methodLabel = $validated['method'] === 'online' ? 'Online' : 'Offline';

            $application->user->notify(new VolunteerNotification(
                title: 'Jadwal Wawancara Ditetapkan',
                message: "Wawancara untuk {$eventTitle} dijadwalkan pada {$scheduleFormatted} ({$methodLabel}) di {$validated['location_details']}.",
                category: 'wawancara_jadwal',
                actionUrl: route('mahasiswa.schedule', [], false),
                actionLabel: 'Buka Jadwal Wawancara',
                meta: [
                    'event' => $eventTitle,
                    'reg_number' => $application->registration_number,
                ],
            ));
        }

        return back()->with('success', 'Jadwal wawancara berhasil ditetapkan dan muncul di akun mahasiswa.');
    }

    /**
     * TAHAP 2: Input Penilaian Wawancara & Keputusan Final
     */
    public function gradeInterview(Request $request, $id)
    {
        $application = Application::with('interview')->findOrFail($id);

        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string',
            'final_decision' => 'required|in:lolos_wawancara,tidak_lolos_wawancara',
        ], [
            'score.required' => 'Nilai wawancara wajib diisi.',
            'score.integer' => 'Nilai wawancara harus berupa angka bulat.',
            'score.min' => 'Nilai wawancara minimal 0.',
            'score.max' => 'Nilai wawancara maksimal 100.',
            'notes.string' => 'Catatan wawancara harus berupa teks.',
            'final_decision.required' => 'Pilih keputusan akhir wawancara.',
            'final_decision.in' => 'Keputusan akhir wawancara tidak valid.',
        ]);

        if ($application->interview) {
            $application->interview->update([
                'score' => $validated['score'],
                'notes' => $validated['notes'] ?? null,
                'is_conducted' => true,
                'interviewer_id' => Auth::id(),
            ]);
        }

        $application->update([
            'status' => $validated['final_decision'],
        ]);

        $application->loadMissing(['user', 'event']);
        if ($application->user) {
            $eventTitle = $application->event?->title ?? 'Kegiatan Volunteer';
            $noteSuffix = ! empty($validated['notes']) ? " Catatan: {$validated['notes']}" : '';

            if ($validated['final_decision'] === 'lolos_wawancara') {
                $application->user->notify(new VolunteerNotification(
                    title: 'Selamat! Anda Diterima Final',
                    message: "Anda resmi dinyatakan DITERIMA sebagai volunteer untuk {$eventTitle}.{$noteSuffix}",
                    category: 'hasil_diterima',
                    actionUrl: route('mahasiswa.status', [], false),
                    actionLabel: 'Lihat Pengumuman Final',
                    meta: [
                        'event' => $eventTitle,
                        'reg_number' => $application->registration_number,
                    ],
                ));
            } else {
                $application->user->notify(new VolunteerNotification(
                    title: 'Hasil Akhir Seleksi Wawancara',
                    message: "Terima kasih telah mengikuti wawancara {$eventTitle}. Mohon maaf, Anda belum terpilih pada periode ini.{$noteSuffix}",
                    category: 'hasil_ditolak',
                    actionUrl: route('mahasiswa.status', [], false),
                    actionLabel: 'Lihat Detail Status',
                    meta: [
                        'event' => $eventTitle,
                        'reg_number' => $application->registration_number,
                    ],
                ));
            }
        }

        $statusText = $validated['final_decision'] === 'lolos_wawancara' ? 'DITERIMA FINAL' : 'TIDAK LOLOS WAWANCARA';

        return back()->with('success', "Penilaian wawancara tersimpan. Status pendaftar kini: {$statusText}.");
    }

    /**
     * Rekap Data (Export CSV)
     */
    public function exportCsv(Request $request)
    {
        $event = $request->filled('event_id')
            ? Event::where('is_active', true)->find($request->integer('event_id'))
            : null;
        $applications = Application::with(['user', 'firstChoiceDivision', 'interview'])
            ->whereIn('event_id', $event ? [$event->id] : Event::where('is_active', true)->pluck('id'))
            ->get();

        $filename = 'rekap_volunteer_'.($event?->slug ?? 'semua-kegiatan').'_'.date('Ymd_His').'.csv';

        $headers = [
            'Content-type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['No Pendaftaran', 'NIM', 'Nama Mahasiswa', 'Fakultas', 'Prodi', 'Semester', 'No WA', 'Divisi Pilihan', 'Status Tahap', 'Nilai Wawancara', 'Waktu Daftar'];

        $callback = function () use ($applications, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($applications as $app) {
                fputcsv($file, [
                    $app->registration_number,
                    $app->user->nim,
                    $app->user->name,
                    $app->faculty,
                    $app->study_program,
                    $app->current_semester,
                    $app->user->phone,
                    $app->firstChoiceDivision->name ?? '-',
                    $app->status,
                    $app->interview ? $app->interview->score : '-',
                    $app->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
