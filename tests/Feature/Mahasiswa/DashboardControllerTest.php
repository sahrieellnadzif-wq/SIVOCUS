<?php

namespace Tests\Feature\Mahasiswa;

use App\Models\Application;
use App\Models\Event;
use App\Models\EventDivision;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_lists_activities_before_status_and_schedule(): void
    {
        $user = $this->createStudent();
        $firstEvent = $this->createEvent('informatics-fair', 'Informatics Fair');
        $this->createEvent('coding-competition', 'Coding Competition');

        $response = $this->actingAs($user)->get(route('mahasiswa.dashboard'));

        $response->assertOk()
            ->assertSeeInOrder([
                'Kegiatan Volunteer',
                $firstEvent->title,
                'Coding Competition',
            ])
            ->assertDontSee('id="status"', false)
            ->assertDontSee('id="jadwal"', false);

        $this->actingAs($user)->get(route('mahasiswa.status'))
            ->assertOk()
            ->assertSee('Status Pendaftaran')
            ->assertDontSee('id="jadwal"', false);

        $this->actingAs($user)->get(route('mahasiswa.schedule'))
            ->assertOk()
            ->assertSee('Jadwal Interview')
            ->assertDontSee('id="status"', false);
    }

    public function test_dashboard_links_to_dedicated_event_page(): void
    {
        $user = $this->createStudent();
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $event->update(['description' => 'Detail lengkap acara.']);
        $this->createDivision($event, 'Acara');

        // Di dashboard hanya menampilkan kartu ringkas yang mengarah ke halaman detail kegiatan
        $response = $this->actingAs($user)->get(route('mahasiswa.dashboard'));

        $response->assertOk()
            ->assertDontSee('<details class="group">', false)
            ->assertSee('Informatics Fair')
            ->assertSee(route('mahasiswa.events.show', ['event' => $event->slug]));

        // Buka halaman detail penuh kegiatan
        $detailResponse = $this->actingAs($user)->get(route('mahasiswa.events.show', ['event' => $event->slug]));

        $detailResponse->assertOk()
            ->assertSee('Detail Kegiatan')
            ->assertSee('Informatics Fair')
            ->assertSee('Detail lengkap acara.')
            ->assertSee('Acara')
            ->assertSee(route('mahasiswa.register', ['event' => $event->slug]));
    }

    public function test_registration_form_displays_the_selected_event(): void
    {
        $user = $this->createStudent();
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $this->createDivision($event, 'Acara');

        $response = $this->actingAs($user)->get(route('mahasiswa.register', ['event' => $event->slug]));

        $response->assertOk()
            ->assertSee('Informatics Fair')
            ->assertSee('name="faculty"', false)
            ->assertSee('Fakultas Ilmu Tarbiyah dan Keguruan')
            ->assertSee('Fakultas Ekonomi dan Bisnis Islam')
            ->assertSee('Fakultas Ushuluddin dan Adab')
            ->assertSee('Fakultas Dakwah dan Komunikasi Islam')
            ->assertSee('Fakultas Syariah')
            ->assertSee('Acara')
            ->assertSee('opsional')
            ->assertDontSee('name="commitment_letter" required', false)
            ->assertSee('action="'.route('mahasiswa.register.store', ['event' => $event->slug]).'"', false);
    }

    public function test_dashboard_shows_event_and_registration_schedules_for_upcoming_events(): void
    {
        $this->travelTo('2026-11-06 20:00:00');
        $user = $this->createStudent();
        $event = $this->createEvent('festival-teknologi', 'Festival Teknologi');
        $event->update([
            'registration_start' => '2026-11-17 09:00:00',
            'registration_end' => '2026-11-22 17:00:00',
            'event_start' => '2026-11-26 09:00:00',
            'event_end' => '2026-11-27 17:00:00',
        ]);
        $this->createDivision($event, 'Acara');

        $response = $this->actingAs($user)->get(route('mahasiswa.dashboard'));

        $response->assertOk()
            ->assertSee('Segera dibuka')
            ->assertSee('0 pendaftaran dibuka')
            ->assertSee('17 Nov 2026')
            ->assertSee('22 Nov 2026')
            ->assertDontSee('href="'.route('mahasiswa.register', ['event' => $event->slug]).'"', false);

        // Jadwal kegiatan lengkap tampil di halaman detail kegiatan
        $this->actingAs($user)->get(route('mahasiswa.events.show', ['event' => $event->slug]))
            ->assertOk()
            ->assertSee('26 Nov 2026 09:00');
    }

    public function test_registration_form_and_submission_are_unavailable_before_registration_opens(): void
    {
        $this->travelTo('2026-11-06 20:00:00');
        Storage::fake('public');
        $user = $this->createStudent();
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $event->update([
            'registration_start' => '2026-11-07 09:00:00',
            'registration_end' => '2026-11-22 17:00:00',
        ]);
        $division = $this->createDivision($event, 'Acara');

        $this->actingAs($user)->get(route('mahasiswa.register', ['event' => $event->slug]))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('info', 'Pendaftaran Informatics Fair dibuka pada 07 Nov 2026 09:00.');
        $this->post(
            route('mahasiswa.register.store', ['event' => $event->slug]),
            $this->registrationPayload($division->id),
        )->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_registration_form_and_submission_are_unavailable_after_registration_closes(): void
    {
        $this->travelTo('2026-11-06 20:00:00');
        Storage::fake('public');
        $user = $this->createStudent();
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $event->update([
            'registration_start' => '2026-11-01 09:00:00',
            'registration_end' => '2026-11-05 17:00:00',
        ]);
        $division = $this->createDivision($event, 'Acara');

        $this->actingAs($user)->get(route('mahasiswa.register', ['event' => $event->slug]))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('info', 'Pendaftaran Informatics Fair sudah ditutup.');
        $this->post(
            route('mahasiswa.register.store', ['event' => $event->slug]),
            $this->registrationPayload($division->id),
        )->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_registration_saves_application_to_the_selected_event(): void
    {
        Storage::fake('public');
        $user = $this->createStudent();
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $division = $this->createDivision($event, 'Acara');
        $payload = $this->registrationPayload($division->id);
        $payload['krs_file'] = UploadedFile::fake()->create('krs.pdf', 3000, 'application/pdf');
        $payload['photo_file'] = UploadedFile::fake()->create('photo.jpg', 3000, 'image/jpeg');
        unset($payload['commitment_letter']);

        $response = $this->actingAs($user)->post(
            route('mahasiswa.register.store', ['event' => $event->slug]),
            $payload,
        );

        $response->assertRedirect(route('mahasiswa.dashboard'));
        $application = Application::where('user_id', $user->id)->firstOrFail();
        Storage::disk('public')->assertExists($application->krs_file_path);
        Storage::disk('public')->assertExists($application->photo_file_path);
        $this->assertDatabaseHas('applications', [
            'user_id' => $user->id,
            'event_id' => $event->id,
            'division_first_choice_id' => $division->id,
            'faculty' => 'Fakultas Ilmu Tarbiyah dan Keguruan',
            'registration_number' => 'REG-informatics-fair-'.now()->format('Ym').'-0001',
            'commitment_letter_path' => null,
        ]);
    }

    public function test_registration_rejects_files_larger_than_ten_megabytes(): void
    {
        Storage::fake('public');
        $user = $this->createStudent();
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $division = $this->createDivision($event, 'Acara');
        $payload = $this->registrationPayload($division->id);
        $payload['krs_file'] = UploadedFile::fake()->create('krs.pdf', 10241, 'application/pdf');

        $response = $this->actingAs($user)
            ->from(route('mahasiswa.register', ['event' => $event->slug]))
            ->followingRedirects()
            ->post(route('mahasiswa.register.store', ['event' => $event->slug]), $payload);

        $response->assertOk()
            ->assertSee('Peringatan: ada isian yang belum lengkap atau belum sesuai.')
            ->assertSee('Ukuran file KRS / KHS maksimal 10 MB.')
            ->assertDontSee('The krs file failed to upload.');
        $this->assertDatabaseCount('applications', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('berkas'));
    }

    public function test_registration_requires_a_faculty_name(): void
    {
        Storage::fake('public');
        $user = $this->createStudent();
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $division = $this->createDivision($event, 'Acara');
        $payload = $this->registrationPayload($division->id);
        unset($payload['faculty']);

        $response = $this->actingAs($user)
            ->from(route('mahasiswa.register', ['event' => $event->slug]))
            ->post(route('mahasiswa.register.store', ['event' => $event->slug]), $payload);

        $response->assertSessionHasErrors(['faculty' => 'Kolom Fakultas wajib diisi.']);
        $this->assertDatabaseCount('applications', 0);
    }

    public function test_registration_rejects_a_faculty_outside_the_available_list(): void
    {
        Storage::fake('public');
        $user = $this->createStudent();
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $division = $this->createDivision($event, 'Acara');
        $payload = $this->registrationPayload($division->id);
        $payload['faculty'] = 'Fakultas Teknik';

        $response = $this->actingAs($user)
            ->from(route('mahasiswa.register', ['event' => $event->slug]))
            ->post(route('mahasiswa.register.store', ['event' => $event->slug]), $payload);

        $response->assertSessionHasErrors([
            'faculty' => 'Pilih fakultas yang tersedia.',
        ]);
        $this->assertDatabaseCount('applications', 0);
    }

    public function test_registration_rejects_a_division_from_another_event(): void
    {
        Storage::fake('public');
        $user = $this->createStudent();
        $selectedEvent = $this->createEvent('informatics-fair', 'Informatics Fair');
        $otherEvent = $this->createEvent('coding-competition', 'Coding Competition');
        $foreignDivision = $this->createDivision($otherEvent, 'Acara Coding');

        $response = $this->actingAs($user)->from(route('mahasiswa.register', ['event' => $selectedEvent->slug]))
            ->post(
                route('mahasiswa.register.store', ['event' => $selectedEvent->slug]),
                $this->registrationPayload($foreignDivision->id),
            );

        $response->assertSessionHasErrors(['division_first_choice_id']);
        $this->assertDatabaseCount('applications', 0);
    }

    public function test_profile_and_help_pages_render_for_authenticated_students(): void
    {
        $user = $this->createStudent([
            'name' => 'Syahril Nadzif Ramadhan',
        ]);
        $this->actingAs($user);

        $this->get(route('mahasiswa.profile'))
            ->assertOk()
            ->assertSee('Syahril Nadzif Ramadhan')
            ->assertSee('2388010008');

        $this->get(route('mahasiswa.help'))
            ->assertOk()
            ->assertSee('Bantuan Pengguna')
            ->assertSee('Bagaimana cara mendaftar?');
    }

    public function test_student_can_upload_a_profile_photo_used_on_profile_and_dashboard(): void
    {
        Storage::fake('public');
        $user = $this->createStudent();

        $response = $this->actingAs($user)->post(route('mahasiswa.profile.photo'), [
            'profile_photo' => UploadedFile::fake()->image('profile.png'),
        ]);

        $response->assertRedirect(route('mahasiswa.profile'))
            ->assertSessionHas('success', 'Foto profil berhasil diperbarui.');
        $user->refresh();
        Storage::disk('public')->assertExists($user->profile_photo_path);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'profile_photo_path' => $user->profile_photo_path,
        ]);

        $this->get(route('mahasiswa.profile'))
            ->assertOk()
            ->assertSee('storage/'.$user->profile_photo_path);
        $this->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('storage/'.$user->profile_photo_path);
    }

    public function test_student_cannot_upload_a_non_image_as_profile_photo(): void
    {
        Storage::fake('public');
        $user = $this->createStudent();

        $response = $this->actingAs($user)->from(route('mahasiswa.profile'))->post(route('mahasiswa.profile.photo'), [
            'profile_photo' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('mahasiswa.profile'))
            ->assertSessionHasErrors(['profile_photo']);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'profile_photo_path' => null,
        ]);
        $this->assertSame([], Storage::disk('public')->allFiles('profile-photos'));
    }

    private function createEvent(string $slug, string $title): Event
    {
        return Event::create([
            'title' => $title,
            'slug' => $slug,
            'description' => 'Kegiatan kampus untuk mahasiswa.',
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDays(30),
            'announcement_date' => now()->addDays(37),
            'target_quota' => 20,
            'is_active' => true,
        ]);
    }

    private function createDivision(Event $event, string $name): EventDivision
    {
        return EventDivision::create([
            'event_id' => $event->id,
            'name' => $name,
            'target_quota' => 10,
            'job_description' => 'Membantu kegiatan.',
            'special_requirements' => 'Siap bekerja sama.',
        ]);
    }

    private function createStudent(array $attributes = []): User
    {
        return User::create(array_merge([
            'nim' => '2388010008',
            'name' => 'Test Mahasiswa',
            'email' => 'student@example.test',
            'role' => 'mahasiswa',
        ], $attributes));
    }

    private function registrationPayload(int $divisionId): array
    {
        return [
            'phone' => '081234567890',
            'faculty' => 'Fakultas Ilmu Tarbiyah dan Keguruan',
            'study_program' => 'Informatika',
            'current_semester' => 3,
            'division_first_choice_id' => $divisionId,
            'division_second_choice_id' => '',
            'motivation' => 'Saya ingin berkontribusi pada kegiatan kampus.',
            'organizational_experience' => '',
            'portfolio_link' => '',
            'ktm_file' => UploadedFile::fake()->create('ktm.pdf', 100, 'application/pdf'),
            'krs_file' => UploadedFile::fake()->create('krs.pdf', 100, 'application/pdf'),
            'photo_file' => UploadedFile::fake()->create('photo.jpg', 100, 'image/jpeg'),
            'commitment_letter' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
        ];
    }
}
