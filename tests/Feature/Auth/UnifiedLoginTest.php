<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Services\BridgeSSOService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Mockery\MockInterface;
use Tests\TestCase;

class UnifiedLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_communicates_campus_only_authentication(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('SIVOCUS')
            ->assertDontSee('images/voluncampus-mark.png')
            ->assertSee('akun Portal Kampus')
            ->assertDontSee('akun lokal')
            ->assertDontSee('Lupa password?')
            ->assertSee('name="identifier"', false)
            ->assertSee('action="'.route('login.authenticate').'"', false)
            ->assertSee(':type="showPassword ? \'text\' : \'password\'"', false)
            ->assertSee('@click="showPassword = ! showPassword"', false)
            ->assertSee('class="flex items-center rounded-xl border border-slate-200 bg-inputbg', false)
            ->assertSee('Sembunyikan')
            ->assertDontSee('tablist')
            ->assertDontSee('login.admin')
            ->assertDontSee('login.mahasiswa');
    }

    public function test_stored_local_password_does_not_bypass_campus_sso(): void
    {
        $admin = User::create([
            'nim' => '210101001',
            'name' => 'Panitia',
            'email' => 'panitia@uinssc.ac.id',
            'role' => 'admin',
            'password' => Hash::make('secret-password'),
        ]);
        $this->mock(BridgeSSOService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('login')
                ->once()
                ->with('210101001', 'secret-password')
                ->andReturn([
                    'success' => false,
                    'message' => 'NIM/NIP atau Password Portal salah.',
                ]);
        });

        $response = $this->from(route('login'))->post(route('login.authenticate'), [
            'identifier' => '210101001',
            'password' => 'secret-password',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors(['identifier']);
        $this->assertGuest();
        $this->assertModelExists($admin);
    }

    public function test_login_preserves_the_system_role_for_an_existing_sso_account(): void
    {
        $admin = User::create([
            'nim' => '210101001',
            'name' => 'Panitia',
            'role' => 'admin',
        ]);
        $this->mock(BridgeSSOService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('login')
                ->once()
                ->with('210101001', 'portal-password')
                ->andReturn(['success' => true, 'token' => 'bridge-token']);
            $mock->shouldReceive('getProfile')
                ->once()
                ->with('bridge-token', '210101001')
                ->andReturn([
                    'name' => 'Panitia',
                    'email' => 'panitia@example.test',
                    'unit_or_prodi' => 'Ilmu Komunikasi',
                    'phone' => null,
                    'role' => 'mahasiswa',
                ]);
        });

        $response = $this->post(route('login.authenticate'), [
            'identifier' => '210101001',
            'password' => 'portal-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);
    }

    public function test_new_sso_account_uses_the_default_student_role(): void
    {
        $this->mock(BridgeSSOService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('login')
                ->once()
                ->with('210101002', 'portal-password')
                ->andReturn(['success' => true, 'token' => 'bridge-token']);
            $mock->shouldReceive('getProfile')
                ->once()
                ->with('bridge-token', '210101002')
                ->andReturn([
                    'name' => 'Mahasiswa',
                    'email' => 'mahasiswa@example.test',
                    'unit_or_prodi' => 'Ilmu Komunikasi',
                    'phone' => null,
                    'role' => 'mahasiswa',
                ]);
        });

        $response = $this->post(route('login.authenticate'), [
            'identifier' => '210101002',
            'password' => 'portal-password',
        ]);

        $response->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'nim' => '210101002',
            'role' => 'mahasiswa',
        ]);
    }
}
