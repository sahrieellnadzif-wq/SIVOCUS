<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_homepage_displays_the_sivocus_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SIVOCUS');
        $response->assertSee(route('login'));
    }

    public function test_authenticated_dashboard_disables_bfcache_and_redirects_to_landing_after_logout(): void
    {
        $student = User::create([
            'nim' => '2388010055',
            'name' => 'Mahasiswa Logout Test',
            'email' => 'logout-test@example.test',
            'role' => 'mahasiswa',
            'password' => bcrypt('password'),
        ]);

        $dashboardResponse = $this->actingAs($student)->get(route('mahasiswa.dashboard'));
        $dashboardResponse->assertOk();
        $this->assertStringContainsString('no-store', (string) $dashboardResponse->headers->get('Cache-Control'));

        $this->actingAs($student)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        // Pressing Back to dashboard right after logout redirects to Landing Page
        $this->get(route('mahasiswa.dashboard'))
            ->assertRedirect(route('landing'));
    }

    public function test_storage_fallback_route_serves_uploaded_public_files_safely(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile-photos/sample.txt', 'hello-photo');

        $this->get('/storage/profile-photos/sample.txt')
            ->assertOk();

        $this->get('/storage/../.env')
            ->assertNotFound();
    }
}
