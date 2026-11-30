<?php

namespace Tests\Feature\Admin;

use App\Models\Application;
use App\Models\Event;
use App\Models\EventDivision;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_applications_from_all_activities_by_default(): void
    {
        $admin = User::create([
            'nim' => 'admin',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);
        $firstEvent = $this->createEvent('informatics-fair', 'Informatics Fair');
        $secondEvent = $this->createEvent('coding-competition', 'Coding Competition');
        $firstDivision = $this->createDivision($firstEvent, 'Divisi Fair');
        $secondDivision = $this->createDivision($secondEvent, 'Divisi Coding');
        $firstApplicant = $this->createApplicant('first-applicant', 'First Applicant', $firstEvent, $firstDivision);
        $secondApplicant = $this->createApplicant('second-applicant', 'Second Applicant', $secondEvent, $secondDivision);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee($firstEvent->title)
            ->assertSee($firstApplicant->name)
            ->assertSee($secondApplicant->name)
            ->assertSee('Semua Kegiatan');
    }

    public function test_admin_can_filter_applications_by_activity(): void
    {
        $admin = User::create([
            'nim' => 'admin',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);
        $firstEvent = $this->createEvent('informatics-fair', 'Informatics Fair');
        $secondEvent = $this->createEvent('coding-competition', 'Coding Competition');
        $firstDivision = $this->createDivision($firstEvent, 'Divisi Fair');
        $secondDivision = $this->createDivision($secondEvent, 'Divisi Coding');
        $firstApplicant = $this->createApplicant('first-applicant', 'First Applicant', $firstEvent, $firstDivision);
        $secondApplicant = $this->createApplicant('second-applicant', 'Second Applicant', $secondEvent, $secondDivision);

        $response = $this->actingAs($admin)->get(route('admin.dashboard', ['event_id' => $firstEvent->id]));

        $response->assertOk()
            ->assertSee($firstEvent->title)
            ->assertSee($firstApplicant->name)
            ->assertDontSee($secondApplicant->name);
    }

    public function test_admin_dashboard_shows_status_distribution_for_the_selected_activity(): void
    {
        $admin = User::create([
            'nim' => 'admin',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);
        $selectedEvent = $this->createEvent('informatics-fair', 'Informatics Fair');
        $otherEvent = $this->createEvent('coding-competition', 'Coding Competition');
        $selectedDivision = $this->createDivision($selectedEvent, 'Divisi Fair');
        $otherDivision = $this->createDivision($otherEvent, 'Divisi Coding');

        foreach ([
            'menunggu_berkas',
            'lolos_berkas',
            'menunggu_wawancara',
            'lolos_wawancara',
            'tidak_lolos_berkas',
            'tidak_lolos_wawancara',
        ] as $index => $status) {
            $applicant = $this->createApplicant(
                'selected-applicant-'.$index,
                'Selected Applicant '.$index,
                $selectedEvent,
                $selectedDivision
            );

            Application::where('user_id', $applicant->id)->update(['status' => $status]);
        }

        $otherApplicant = $this->createApplicant('other-applicant', 'Other Applicant', $otherEvent, $otherDivision);
        Application::where('user_id', $otherApplicant->id)->update(['status' => 'lolos_wawancara']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard', ['event_id' => $selectedEvent->id]));

        $response->assertOk()
            ->assertSee('Distribusi Status Pendaftar')
            ->assertSee('6 pendaftar')
            ->assertSee('aria-label="Menunggu Berkas"', false)
            ->assertSee('aria-label="Dijadwalkan Wawancara"', false)
            ->assertSee('aria-label="Diterima Final"', false)
            ->assertSee('aria-valuenow="17"', false)
            ->assertDontSee('Other Applicant');
    }

    public function test_rejecting_an_application_requires_a_reason(): void
    {
        $admin = User::create([
            'nim' => 'admin',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $division = $this->createDivision($event, 'Divisi Fair');
        $applicant = $this->createApplicant('rejected-applicant', 'Applicant', $event, $division);
        $application = Application::where('user_id', $applicant->id)->firstOrFail();

        $response = $this->actingAs($admin)
            ->from(route('admin.detail', $application->id))
            ->post(route('admin.review.berkas', $application->id), [
                'status' => 'tidak_lolos_berkas',
                'notes' => '',
            ]);

        $response->assertRedirect(route('admin.detail', $application->id))
            ->assertSessionHasErrors([
                'notes' => 'Alasan wajib diisi saat menolak berkas.',
            ]);
        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'menunggu_berkas',
            'berkas_review_notes' => null,
            'berkas_reviewer_id' => null,
        ]);
    }

    public function test_admin_can_reject_an_application_with_a_reason_visible_to_the_applicant(): void
    {
        $admin = User::create([
            'nim' => 'admin',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $division = $this->createDivision($event, 'Divisi Fair');
        $applicant = $this->createApplicant('rejected-applicant', 'Applicant', $event, $division);
        $application = Application::where('user_id', $applicant->id)->firstOrFail();
        $reason = 'Scan KRS tidak terbaca.';

        $response = $this->actingAs($admin)->post(route('admin.review.berkas', $application->id), [
            'status' => 'tidak_lolos_berkas',
            'notes' => $reason,
        ]);

        $response->assertRedirect()
            ->assertSessionHas('success');
        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'tidak_lolos_berkas',
            'berkas_review_notes' => $reason,
            'berkas_reviewer_id' => $admin->id,
        ]);

        $this->actingAs($applicant)->get(route('mahasiswa.status'))
            ->assertOk()
            ->assertSee('Catatan panitia:')
            ->assertSee($reason);
    }

    public function test_approving_an_application_does_not_require_a_review_reason(): void
    {
        $admin = User::create([
            'nim' => 'admin',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $division = $this->createDivision($event, 'Divisi Fair');
        $applicant = $this->createApplicant('approved-applicant', 'Applicant', $event, $division);
        $application = Application::where('user_id', $applicant->id)->firstOrFail();

        $this->actingAs($admin)->post(route('admin.review.berkas', $application->id), [
            'status' => 'lolos_berkas',
            'notes' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'lolos_berkas',
            'berkas_review_notes' => null,
        ]);
    }

    public function test_admin_sees_an_indonesian_message_when_interview_schedule_is_incomplete(): void
    {
        $admin = User::create([
            'nim' => 'admin',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $division = $this->createDivision($event, 'Divisi Fair');
        $applicant = $this->createApplicant('schedule-applicant', 'Applicant', $event, $division);
        $application = Application::where('user_id', $applicant->id)->firstOrFail();
        $application->update(['status' => 'lolos_berkas']);

        $response = $this->actingAs($admin)
            ->from(route('admin.detail', $application->id))
            ->followingRedirects()
            ->post(route('admin.schedule.interview', $application->id), [
                'method' => 'offline',
                'location_details' => '',
            ]);

        $response->assertOk()
            ->assertSee('Peringatan: ada isian yang belum lengkap atau belum sesuai.')
            ->assertSee('Tanggal dan waktu wawancara wajib diisi.')
            ->assertSee('name="scheduled_at"', false)
            ->assertSee('data-calendar-days', false)
            ->assertSee('Lokasi atau tautan wawancara wajib diisi.')
            ->assertDontSee('The scheduled at field is required.');
        $this->assertDatabaseCount('interviews', 0);
    }

    public function test_admin_sees_an_indonesian_message_when_interview_score_is_out_of_range(): void
    {
        $admin = User::create([
            'nim' => 'admin',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);
        $event = $this->createEvent('informatics-fair', 'Informatics Fair');
        $division = $this->createDivision($event, 'Divisi Fair');
        $applicant = $this->createApplicant('grade-applicant', 'Applicant', $event, $division);
        $application = Application::where('user_id', $applicant->id)->firstOrFail();
        $application->update(['status' => 'menunggu_wawancara']);

        $response = $this->actingAs($admin)
            ->from(route('admin.detail', $application->id))
            ->followingRedirects()
            ->post(route('admin.grade.interview', $application->id), [
                'score' => 101,
                'final_decision' => 'lolos_wawancara',
            ]);

        $response->assertOk()
            ->assertSee('Nilai wawancara maksimal 100.')
            ->assertDontSee('The score must not be greater than 100.');
        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'menunggu_wawancara',
        ]);
    }

    private function createEvent(string $slug, string $title): Event
    {
        return Event::create([
            'title' => $title,
            'slug' => $slug,
            'description' => 'Kegiatan kampus.',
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

    private function createApplicant(string $nim, string $name, Event $event, EventDivision $division): User
    {
        $user = User::create([
            'nim' => $nim,
            'name' => $name,
            'role' => 'mahasiswa',
        ]);

        Application::create([
            'registration_number' => 'REG-'.$event->slug.'-'.$nim,
            'user_id' => $user->id,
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

        return $user;
    }
}
