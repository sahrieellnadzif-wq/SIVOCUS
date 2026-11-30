<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Event;
use App\Models\EventDivision;
use App\Models\User;
use App\Notifications\VolunteerNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_notifications_page(): void
    {
        $this->get(route('notifications.index'))
            ->assertRedirect(route('login'));
    }

    public function test_student_registration_notifies_admins_and_admin_can_open_notification(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'nim' => 'ADMIN01',
            'name' => 'Admin Panitia',
            'email' => 'admin01@example.test',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);
        $student = User::create([
            'nim' => '2388010099',
            'name' => 'Mahasiswa Uji',
            'email' => 'mhs01@example.test',
            'role' => 'mahasiswa',
            'password' => bcrypt('password'),
        ]);

        $event = Event::create([
            'title' => 'Dies Natalis Informatika',
            'slug' => 'dies-natalis-informatika',
            'description' => 'Kegiatan volunteer kampus.',
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDays(5),
            'event_start' => now()->addDays(10),
            'event_end' => now()->addDays(11),
            'target_quota' => 50,
            'is_active' => true,
        ]);

        $division = EventDivision::create([
            'event_id' => $event->id,
            'name' => 'Divisi Acara',
            'target_quota' => 20,
        ]);

        $this->actingAs($student)
            ->post(route('mahasiswa.register.store', $event), [
                'phone' => '081234567890',
                'faculty' => 'Fakultas Ilmu Tarbiyah dan Keguruan',
                'study_program' => 'Informatika',
                'current_semester' => 5,
                'division_first_choice_id' => $division->id,
                'motivation' => 'Saya ingin berkontribusi aktif sebagai panitia acara kampus.',
                'ktm_file' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
                'krs_file' => UploadedFile::fake()->create('krs.pdf', 100, 'application/pdf'),
                'photo_file' => UploadedFile::fake()->create('foto.jpg', 50, 'image/jpeg'),
            ])
            ->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertSame(1, $admin->fresh()->unreadNotifications()->count());

        $notification = $admin->notifications()->first();
        $this->assertNotNull($notification);
        $this->assertSame('Pendaftaran Baru Masuk', $notification->data['title']);

        $this->actingAs($admin)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Pusat Notifikasi')
            ->assertSee('Pendaftaran Baru Masuk');

        $this->actingAs($admin)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect($notification->data['action_url']);

        $this->assertSame(0, $admin->fresh()->unreadNotifications()->count());
    }

    public function test_admin_selection_steps_notify_student_and_support_filter_read_all_and_delete(): void
    {
        $admin = User::create([
            'nim' => 'ADMIN02',
            'name' => 'Admin Seleksi',
            'email' => 'admin02@example.test',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);
        $student = User::create([
            'nim' => '2388010088',
            'name' => 'Mahasiswa Seleksi',
            'email' => 'mhs02@example.test',
            'role' => 'mahasiswa',
            'password' => bcrypt('password'),
        ]);
        $otherStudent = User::create([
            'nim' => '2388010077',
            'name' => 'Mahasiswa Lain',
            'email' => 'mhs03@example.test',
            'role' => 'mahasiswa',
            'password' => bcrypt('password'),
        ]);

        $event = Event::create([
            'title' => 'Seminar Nasional Siber',
            'slug' => 'seminar-nasional-siber',
            'description' => 'Seminar teknologi kampus.',
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDays(5),
            'event_start' => now()->addDays(10),
            'event_end' => now()->addDays(11),
            'target_quota' => 30,
            'is_active' => true,
        ]);

        $division = EventDivision::create([
            'event_id' => $event->id,
            'name' => 'Divisi Humas',
            'target_quota' => 10,
        ]);

        $application = Application::create([
            'registration_number' => 'REG-SEM-202612-0001',
            'user_id' => $student->id,
            'event_id' => $event->id,
            'division_first_choice_id' => $division->id,
            'current_semester' => 5,
            'study_program' => 'Informatika',
            'faculty' => 'Fakultas Ilmu Tarbiyah dan Keguruan',
            'motivation' => 'Ingin belajar manajemen acara kampus secara langsung.',
            'ktm_file_path' => 'berkas/ktm/sample.pdf',
            'krs_file_path' => 'berkas/krs/sample.pdf',
            'photo_file_path' => 'berkas/foto/sample.jpg',
            'status' => 'menunggu_berkas',
        ]);

        // 1. Review Berkas -> Lolos
        $this->actingAs($admin)
            ->post(route('admin.review.berkas', $application->id), [
                'status' => 'lolos_berkas',
                'notes' => 'Berkas lengkap.',
            ])
            ->assertRedirect();

        // 2. Schedule Interview
        $this->actingAs($admin)
            ->post(route('admin.schedule.interview', $application->id), [
                'scheduled_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
                'method' => 'offline',
                'location_details' => 'Ruang Rapat Gedung FITK',
            ])
            ->assertRedirect();

        // 3. Grade Interview -> Diterima Final
        $this->actingAs($admin)
            ->post(route('admin.grade.interview', $application->id), [
                'score' => 90,
                'notes' => 'Komunikasi sangat baik.',
                'final_decision' => 'lolos_wawancara',
            ])
            ->assertRedirect();

        $this->assertSame(3, $student->fresh()->unreadNotifications()->count());

        // Filter unread works
        $this->actingAs($student)
            ->get(route('notifications.index', ['filter' => 'unread']))
            ->assertOk()
            ->assertSee('Selamat! Anda Diterima Final')
            ->assertSee('Jadwal Wawancara Ditetapkan')
            ->assertSee('Lolos Seleksi Berkas');

        $firstNotif = $student->notifications()->first();

        // Other student cannot read or delete this notification
        $this->actingAs($otherStudent)
            ->post(route('notifications.read', $firstNotif->id))
            ->assertNotFound();

        $this->actingAs($otherStudent)
            ->delete(route('notifications.destroy', $firstNotif->id))
            ->assertNotFound();

        // Mark all as read
        $this->actingAs($student)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertSame(0, $student->fresh()->unreadNotifications()->count());

        // Delete one notification
        $this->actingAs($student)
            ->delete(route('notifications.destroy', $firstNotif->id))
            ->assertRedirect();

        $this->assertSame(2, $student->fresh()->notifications()->count());
    }

    public function test_notification_bell_badge_renders_in_navbar(): void
    {
        $student = User::create([
            'nim' => '2388010066',
            'name' => 'Mahasiswa Bell',
            'email' => 'mhs04@example.test',
            'role' => 'mahasiswa',
            'password' => bcrypt('password'),
        ]);
        $student->notify(new VolunteerNotification(
            title: 'Tes Notifikasi',
            message: 'Ini adalah pesan uji notifikasi.',
            category: 'event_baru',
            actionUrl: '/mahasiswa/dashboard',
        ));

        $this->actingAs($student)
            ->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee(route('notifications.index'))
            ->assertSee('Notifikasi (1 belum dibaca)');
    }
}
