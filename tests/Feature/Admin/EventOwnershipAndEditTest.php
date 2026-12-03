<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventOwnershipAndEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_event_creator_can_edit_update_and_delete_event(): void
    {
        $adminA = User::create([
            'nim' => 'ADMIN-A',
            'name' => 'Admin Pembuat',
            'email' => 'admin-a@example.test',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        $adminB = User::create([
            'nim' => 'ADMIN-B',
            'name' => 'Admin Lain',
            'email' => 'admin-b@example.test',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        // Admin A creates an event
        $this->actingAs($adminA)
            ->post(route('admin.events.store'), [
                'title' => 'Event Khusus Admin A',
                'description' => 'Deskripsi awal event.',
                'registration_start' => now()->addDay()->format('Y-m-d\TH:i'),
                'registration_end' => now()->addDays(5)->format('Y-m-d\TH:i'),
                'event_start' => now()->addDays(10)->format('Y-m-d\TH:i'),
                'event_end' => now()->addDays(11)->format('Y-m-d\TH:i'),
                'target_quota' => 40,
                'divisions' => [
                    ['name' => 'Divisi Acara', 'target_quota' => 20],
                ],
            ])
            ->assertRedirect(route('admin.events.index'));

        $event = Event::with('divisions')->where('title', 'Event Khusus Admin A')->firstOrFail();
        $this->assertSame($adminA->id, $event->created_by);

        // Admin B CANNOT edit, update, or delete Admin A's event
        $this->actingAs($adminB)
            ->get(route('admin.events.index'))
            ->assertOk()
            ->assertSee('Dikelola Admin Pembuat')
            ->assertDontSee(route('admin.events.edit', $event));

        $this->actingAs($adminB)
            ->get(route('admin.events.edit', $event))
            ->assertForbidden();

        $this->actingAs($adminB)
            ->put(route('admin.events.update', $event), [
                'title' => 'Dibajak Admin B',
                'description' => 'Tidak boleh berubah.',
                'registration_start' => now()->addDay()->format('Y-m-d\TH:i'),
                'registration_end' => now()->addDays(5)->format('Y-m-d\TH:i'),
                'event_start' => now()->addDays(10)->format('Y-m-d\TH:i'),
                'event_end' => now()->addDays(11)->format('Y-m-d\TH:i'),
                'target_quota' => 10,
                'divisions' => [
                    ['name' => 'Divisi Palsu', 'target_quota' => 10],
                ],
            ])
            ->assertForbidden();

        $this->actingAs($adminB)
            ->delete(route('admin.events.destroy', $event))
            ->assertForbidden();

        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Event Khusus Admin A']);

        // Admin A CAN open edit form, update event + divisions, and delete event
        $this->actingAs($adminA)
            ->get(route('admin.events.edit', $event))
            ->assertOk()
            ->assertSee('Edit Kegiatan')
            ->assertSee('Event Khusus Admin A');

        $divisionId = $event->divisions->first()->id;

        $this->actingAs($adminA)
            ->put(route('admin.events.update', $event), [
                'title' => 'Event Khusus Admin A (Revisi)',
                'description' => 'Deskripsi setelah diperbaiki.',
                'registration_start' => now()->addDay()->format('Y-m-d\TH:i'),
                'registration_end' => now()->addDays(6)->format('Y-m-d\TH:i'),
                'event_start' => now()->addDays(12)->format('Y-m-d\TH:i'),
                'event_end' => now()->addDays(13)->format('Y-m-d\TH:i'),
                'target_quota' => 60,
                'divisions' => [
                    ['id' => $divisionId, 'name' => 'Divisi Acara Utama', 'target_quota' => 35],
                    ['name' => 'Divisi Dokumentasi', 'target_quota' => 25],
                ],
            ])
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Event Khusus Admin A (Revisi)',
            'target_quota' => 60,
        ]);
        $this->assertDatabaseHas('event_divisions', [
            'id' => $divisionId,
            'name' => 'Divisi Acara Utama',
            'target_quota' => 35,
        ]);
        $this->assertDatabaseHas('event_divisions', [
            'event_id' => $event->id,
            'name' => 'Divisi Dokumentasi',
            'target_quota' => 25,
        ]);

        // Admin A deletes own event
        $this->actingAs($adminA)
            ->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }
}
