<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventDivision;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_can_run_repeatedly_without_duplicates(): void
    {
        User::create([
            'nim' => '2388010008',
            'name' => 'Personal Admin',
            'role' => 'admin',
        ]);

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::count());
        $this->assertSame(5, Event::count());
        $this->assertSame(17, EventDivision::count());
        $this->assertDatabaseMissing('users', ['nim' => 'admin']);
        $this->assertDatabaseMissing('users', ['nim' => 'dosen01']);
        $this->assertDatabaseHas('events', [
            'slug' => 'dies-natalis-informatika-1',
        ]);
        $this->assertDatabaseHas('users', [
            'nim' => '2388010008',
            'role' => 'admin',
        ]);
    }
}
