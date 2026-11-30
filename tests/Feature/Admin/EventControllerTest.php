<?php

namespace Tests\Feature\Admin;

use App\Models\Application;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_an_event_with_its_schedule_and_divisions(): void
    {
        $this->travelTo('2026-11-06 20:00:00');
        $admin = $this->createUser('admin', 'admin');
        $payload = $this->eventPayload();
        $payload['slug'] = 'untrusted-slug';
        $payload['is_active'] = false;

        $response = $this->actingAs($admin)->post(route('admin.events.store'), $payload);

        $response->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('events', [
            'title' => 'Festival Teknologi Kampus',
            'slug' => 'festival-teknologi-kampus',
            'registration_start' => '2026-11-17 09:00:00',
            'registration_end' => '2026-11-22 17:00:00',
            'event_start' => '2026-11-26 09:00:00',
            'event_end' => '2026-11-27 17:00:00',
            'announcement_date' => '2026-11-24 12:00:00',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('event_divisions', [
            'name' => 'Acara',
            'target_quota' => 12,
            'job_description' => 'Menyiapkan alur kegiatan.',
        ]);
        $this->assertDatabaseHas('event_divisions', [
            'name' => 'Publikasi',
            'target_quota' => 8,
            'special_requirements' => 'Teliti dan komunikatif.',
        ]);
    }

    public function test_admin_can_view_event_management_and_creation_forms(): void
    {
        $admin = $this->createUser('admin', 'admin');

        $this->actingAs($admin)->get(route('admin.events.index'))
            ->assertOk()
            ->assertSee('Kelola Kegiatan')
            ->assertSee('Tambah Kegiatan')
            ->assertSee('<table', false);
        $this->get(route('admin.events.create'))
            ->assertOk()
            ->assertSee('Pendaftaran dibuka')
            ->assertSee('data-datetime-picker', false)
            ->assertSee('name="registration_start"', false)
            ->assertSee('data-calendar-days', false)
            ->assertSee('data-time-hour', false)
            ->assertDontSee('type="datetime-local"', false)
            ->assertSee('Pelaksanaan dimulai')
            ->assertSeeInOrder(['Tambah Divisi', 'Kembali ke Kelola Kegiatan', 'Simpan Kegiatan'])
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('Foto kegiatan');
    }

    public function test_admin_can_upload_an_event_photo_that_appears_on_student_dashboard(): void
    {
        Storage::fake('public');
        $this->travelTo('2026-11-06 20:00:00');
        $admin = $this->createUser('admin', 'admin');
        $payload = $this->eventPayload();
        $payload['banner_image'] = UploadedFile::fake()->image('festival.png');

        $this->actingAs($admin)->post(route('admin.events.store'), $payload)
            ->assertRedirect(route('admin.events.index'));

        $event = Event::where('slug', 'festival-teknologi-kampus')->firstOrFail();
        $event->update([
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDays(5),
        ]);
        Storage::disk('public')->assertExists($event->banner_image);
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'banner_image' => $event->banner_image,
        ]);

        $student = $this->createUser('student', 'mahasiswa');
        $this->actingAs($student)->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee(route('mahasiswa.events.show', ['event' => $event->slug]));
        $this->get(route('mahasiswa.events.show', ['event' => $event->slug]))
            ->assertOk()
            ->assertSee(asset('storage/'.$event->banner_image), false)
            ->assertSee('alt="Banner Festival Teknologi Kampus"', false);
        $this->get(route('mahasiswa.register', ['event' => $event->slug]))
            ->assertOk()
            ->assertSee(asset('storage/'.$event->banner_image), false)
            ->assertSee('alt="Foto Festival Teknologi Kampus"', false);
    }

    public function test_admin_cannot_upload_a_non_image_as_an_event_photo(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('admin', 'admin');
        $payload = $this->eventPayload();
        $payload['banner_image'] = UploadedFile::fake()->create('agenda.pdf', 100, 'application/pdf');

        $response = $this->actingAs($admin)->from(route('admin.events.create'))
            ->followingRedirects()
            ->post(route('admin.events.store'), $payload);

        $response->assertOk()
            ->assertSee('Peringatan: ada isian yang belum lengkap atau belum sesuai.')
            ->assertSee('Foto kegiatan harus berformat JPG, PNG, atau WebP.')
            ->assertDontSee('The banner image must be an image.');
        $this->assertDatabaseCount('events', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('event-banners'));
    }

    public function test_admin_can_delete_an_event_without_applications_and_its_photo(): void
    {
        Storage::fake('public');
        $this->travelTo('2026-11-06 20:00:00');
        $admin = $this->createUser('admin', 'admin');
        $payload = $this->eventPayload();
        $payload['banner_image'] = UploadedFile::fake()->image('festival.png');

        $this->actingAs($admin)->post(route('admin.events.store'), $payload)
            ->assertRedirect(route('admin.events.index'));

        $event = Event::where('slug', 'festival-teknologi-kampus')->firstOrFail();
        $division = $event->divisions()->firstOrFail();
        Storage::disk('public')->assertExists($event->banner_image);

        $response = $this->delete(route('admin.events.destroy', $event));

        $response->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success', 'Kegiatan dan seluruh divisinya berhasil dihapus.');
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
        $this->assertDatabaseMissing('event_divisions', ['id' => $division->id]);
        Storage::disk('public')->assertMissing($event->banner_image);
    }

    public function test_admin_cannot_delete_an_event_with_applications_or_its_photo(): void
    {
        Storage::fake('public');
        $this->travelTo('2026-11-06 20:00:00');
        $admin = $this->createUser('admin', 'admin');
        $payload = $this->eventPayload();
        $payload['banner_image'] = UploadedFile::fake()->image('festival.png');

        $this->actingAs($admin)->post(route('admin.events.store'), $payload)
            ->assertRedirect(route('admin.events.index'));

        $event = Event::where('slug', 'festival-teknologi-kampus')->firstOrFail();
        $division = $event->divisions()->firstOrFail();
        $student = $this->createUser('student', 'mahasiswa');
        $application = Application::create([
            'registration_number' => 'REG-FESTIVAL-001',
            'user_id' => $student->id,
            'event_id' => $event->id,
            'division_first_choice_id' => $division->id,
            'current_semester' => 3,
            'study_program' => 'Informatika',
            'motivation' => 'Saya ingin berkontribusi pada kegiatan kampus.',
            'ktm_file_path' => 'ktm.pdf',
            'krs_file_path' => 'krs.pdf',
            'photo_file_path' => 'photo.jpg',
            'commitment_letter_path' => 'surat.pdf',
            'status' => 'menunggu_berkas',
        ]);
        Storage::disk('public')->assertExists($event->banner_image);

        $response = $this->delete(route('admin.events.destroy', $event));

        $response->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('error', 'Kegiatan tidak bisa dihapus karena sudah memiliki pendaftar. Riwayat pendaftaran dan seleksi tetap disimpan.');
        $this->assertModelExists($event);
        $this->assertModelExists($application);
        Storage::disk('public')->assertExists($event->banner_image);

        $this->get(route('admin.events.index'))
            ->assertOk()
            ->assertSee('Tidak bisa dihapus: sudah ada pendaftar')
            ->assertDontSee('>Hapus</button>', false);
    }

    public function test_student_cannot_delete_an_event(): void
    {
        $student = $this->createUser('student', 'mahasiswa');
        $event = Event::create([
            'title' => 'Festival Teknologi',
            'slug' => 'festival-teknologi',
            'description' => 'Kegiatan kampus untuk teknologi.',
            'registration_start' => now()->addDay(),
            'registration_end' => now()->addDays(3),
            'event_start' => now()->addDays(5),
            'event_end' => now()->addDays(6),
            'target_quota' => 20,
            'is_active' => true,
        ]);

        $response = $this->actingAs($student)->delete(route('admin.events.destroy', $event));

        $response->assertRedirect(route('login'));
        $this->assertModelExists($event);
    }

    public function test_admin_event_table_shows_registration_and_event_schedules(): void
    {
        $this->travelTo('2026-11-06 20:00:00');
        $admin = $this->createUser('admin', 'admin');

        $this->actingAs($admin)->post(route('admin.events.store'), $this->eventPayload())
            ->assertRedirect(route('admin.events.index'));

        $this->get(route('admin.events.index'))
            ->assertOk()
            ->assertSee('Daftar Kegiatan')
            ->assertSee('data-mobile-event-list', false)
            ->assertSee('data-desktop-event-table', false)
            ->assertSeeInOrder([
                'data-mobile-event-description',
                'Kegiatan kampus untuk teknologi dan kreativitas mahasiswa.',
            ], false)
            ->assertSee('Pendaftaran')
            ->assertSee('Pelaksanaan')
            ->assertSee('Festival Teknologi Kampus')
            ->assertSee('17 Nov 2026 09:00')
            ->assertSee('22 Nov 2026 17:00')
            ->assertSee('26 Nov 2026 09:00')
            ->assertSee('27 Nov 2026 17:00')
            ->assertSee('Lihat pendaftar')
            ->assertSee('Hapus');
    }

    public function test_admin_cannot_create_an_event_with_an_invalid_schedule(): void
    {
        $admin = $this->createUser('admin', 'admin');
        $payload = $this->eventPayload();
        $payload['event_end'] = '2026-11-25T17:00';

        $response = $this->actingAs($admin)->from(route('admin.events.create'))
            ->post(route('admin.events.store'), $payload);

        $response->assertRedirect(route('admin.events.create'))
            ->assertSessionHasErrors(['event_end']);
        $this->assertDatabaseCount('events', 0);
        $this->assertDatabaseCount('event_divisions', 0);
    }

    public function test_student_cannot_access_event_management(): void
    {
        $student = $this->createUser('student', 'mahasiswa');

        $this->actingAs($student)->get(route('admin.events.index'))
            ->assertRedirect(route('login'));
        $this->post(route('admin.events.store'), $this->eventPayload())
            ->assertRedirect(route('login'));
        $this->assertDatabaseCount('events', 0);
    }

    public function test_admin_gets_a_unique_slug_when_an_event_title_is_reused(): void
    {
        $admin = $this->createUser('admin', 'admin');

        $this->actingAs($admin)->post(route('admin.events.store'), $this->eventPayload())
            ->assertRedirect(route('admin.events.index'));
        $this->post(route('admin.events.store'), $this->eventPayload())
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('events', ['slug' => 'festival-teknologi-kampus']);
        $this->assertDatabaseHas('events', ['slug' => 'festival-teknologi-kampus-2']);
        $this->assertDatabaseCount('events', 2);
    }

    public function test_student_dashboard_escapes_admin_provided_event_content(): void
    {
        $this->travelTo('2026-11-06 20:00:00');
        $admin = $this->createUser('admin', 'admin');
        $payload = $this->eventPayload();
        $payload['title'] = '<script>alert(1)</script>';
        $payload['description'] = '<img src=x onerror=alert(1)>';

        $this->actingAs($admin)->post(route('admin.events.store'), $payload)
            ->assertRedirect(route('admin.events.index'));

        $student = $this->createUser('student', 'mahasiswa');
        $this->actingAs($student)->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false);

        $event = Event::where('title', '<script>alert(1)</script>')->firstOrFail();
        $this->actingAs($student)->get(route('mahasiswa.events.show', ['event' => $event->slug]))
            ->assertOk()
            ->assertSee('<img src=x onerror=alert(1)>')
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    private function createUser(string $nim, string $role): User
    {
        return User::create([
            'nim' => $nim,
            'name' => $role === 'admin' ? 'Panitia' : 'Mahasiswa',
            'email' => $nim.'@example.test',
            'role' => $role,
        ]);
    }

    private function eventPayload(): array
    {
        return [
            'title' => 'Festival Teknologi Kampus',
            'description' => 'Kegiatan kampus untuk teknologi dan kreativitas mahasiswa.',
            'registration_start' => '2026-11-17T09:00',
            'registration_end' => '2026-11-22T17:00',
            'event_start' => '2026-11-26T09:00',
            'event_end' => '2026-11-27T17:00',
            'announcement_date' => '2026-11-24T12:00',
            'target_quota' => 20,
            'divisions' => [
                [
                    'name' => 'Acara',
                    'target_quota' => 12,
                    'job_description' => 'Menyiapkan alur kegiatan.',
                    'special_requirements' => '',
                ],
                [
                    'name' => 'Publikasi',
                    'target_quota' => 8,
                    'job_description' => '',
                    'special_requirements' => 'Teliti dan komunikatif.',
                ],
            ],
        ];
    }
}
