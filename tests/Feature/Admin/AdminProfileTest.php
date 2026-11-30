<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_profile_from_the_admin_navigation(): void
    {
        $admin = User::create([
            'nim' => 'admin01',
            'name' => 'Panitia',
            'email' => 'panitia@example.test',
            'phone' => '081234567890',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.profile'))
            ->assertOk()
            ->assertSee('Profil Administrator')
            ->assertSee('SIVOCUS')
            ->assertDontSee('images/voluncampus-mark.png')
            ->assertSee('admin01')
            ->assertSee('panitia@example.test')
            ->assertSee(route('admin.profile.photo'), false);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.profile'), false)
            ->assertSee('Profil administrator');
    }

    public function test_admin_can_update_profile_photo(): void
    {
        Storage::fake('public');
        $admin = User::create([
            'nim' => 'admin01',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.profile.photo'), [
            'profile_photo' => UploadedFile::fake()->image('profile.png'),
        ]);

        $response->assertRedirect(route('admin.profile'))
            ->assertSessionHas('success', 'Foto profil berhasil diperbarui.');
        $admin->refresh();
        Storage::disk('public')->assertExists($admin->profile_photo_path);
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'profile_photo_path' => $admin->profile_photo_path,
        ]);
        $this->get(route('admin.profile'))
            ->assertOk()
            ->assertSee('storage/'.$admin->profile_photo_path);
    }

    public function test_student_cannot_view_or_update_an_admin_profile(): void
    {
        Storage::fake('public');
        $student = User::create([
            'nim' => 'student01',
            'name' => 'Mahasiswa',
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($student)
            ->get(route('admin.profile'))
            ->assertRedirect(route('login'));
        $this->post(route('admin.profile.photo'), [
            'profile_photo' => UploadedFile::fake()->image('profile.png'),
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'profile_photo_path' => null,
        ]);
        $this->assertSame([], Storage::disk('public')->allFiles('profile-photos'));
    }

    public function test_admin_cannot_upload_a_non_image_as_profile_photo(): void
    {
        Storage::fake('public');
        $admin = User::create([
            'nim' => 'admin01',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.profile'))
            ->post(route('admin.profile.photo'), [
                'profile_photo' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ]);

        $response->assertRedirect(route('admin.profile'))
            ->assertSessionHasErrors(['profile_photo']);
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'profile_photo_path' => null,
        ]);
        $this->assertSame([], Storage::disk('public')->allFiles('profile-photos'));
    }
}
