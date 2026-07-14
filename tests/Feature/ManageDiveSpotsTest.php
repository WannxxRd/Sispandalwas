<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Cluster;
use App\Models\DiveSpot;
use App\Models\User;
use App\Livewire\Admin\ManageDiveSpots;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ManageDiveSpotsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Area $area;
    private Cluster $cluster;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->area = Area::create([
            'code' => 'RAU',
            'name' => 'Raja Ampat Utara',
            'slug' => 'raja-ampat-utara',
            'description' => 'Area utara Raja Ampat',
            'is_active' => true,
        ]);

        $this->cluster = Cluster::create([
            'area_id' => $this->area->id,
            'code' => 'C1',
            'name' => 'Cluster 1',
            'description' => 'Cluster 1',
            'max_ships' => 5,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_access_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dive-spots');
        $response->assertStatus(200);
    }

    public function test_form_initializes_with_default_sessions(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ManageDiveSpots::class)
            ->call('openForm')
            ->assertSet('showForm', true)
            ->assertCount('sessions', 11)
            ->assertSet('sessions.0.start_time', '07:00')
            ->assertSet('sessions.0.is_active', true);
    }

    public function test_admin_can_create_dive_spot_with_sessions(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ManageDiveSpots::class)
            ->call('openForm')
            ->set('cluster_id', $this->cluster->id)
            ->set('name', 'Pianemo Spot')
            ->set('description', 'Deskripsi spot Pianemo yang sangat indah sekali.')
            // Disable session index 0, modify index 1, leave others active
            ->set('sessions.0.is_active', false)
            ->set('sessions.1.max_divers', 15)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showForm', false);

        $spot = DiveSpot::where('name', 'Pianemo Spot')->first();
        $this->assertNotNull($spot);
        $this->assertEquals($this->cluster->id, $spot->cluster_id);

        $sessions = $spot->sessions;
        $this->assertCount(11, $sessions);

        // First session should be inactive
        $this->assertFalse((bool)$sessions->firstWhere('start_time', '07:00:00')->is_active);
        // Second session should have max_divers = 15
        $this->assertEquals(15, $sessions->firstWhere('start_time', '08:00:00')->max_divers);
    }

    public function test_validation_rules_for_sessions(): void
    {
        $this->actingAs($this->admin);

        // 1. Error if all sessions are inactive
        Livewire::test(ManageDiveSpots::class)
            ->call('openForm')
            ->set('cluster_id', $this->cluster->id)
            ->set('name', 'Pianemo Spot')
            ->set('description', 'Deskripsi spot Pianemo yang sangat indah sekali.')
            ->set('sessions.0.is_active', false)
            ->set('sessions.1.is_active', false)
            ->set('sessions.2.is_active', false)
            ->set('sessions.3.is_active', false)
            ->set('sessions.4.is_active', false)
            ->set('sessions.5.is_active', false)
            ->set('sessions.6.is_active', false)
            ->set('sessions.7.is_active', false)
            ->set('sessions.8.is_active', false)
            ->set('sessions.9.is_active', false)
            ->set('sessions.10.is_active', false)
            ->call('save')
            ->assertHasErrors(['sessions']);

        // 2. Error if start time >= end time
        Livewire::test(ManageDiveSpots::class)
            ->call('openForm')
            ->set('cluster_id', $this->cluster->id)
            ->set('name', 'Pianemo Spot')
            ->set('description', 'Deskripsi spot Pianemo yang sangat indah sekali.')
            ->set('sessions.0.start_time', '09:00')
            ->set('sessions.0.end_time', '08:00')
            ->call('save')
            ->assertHasErrors(['sessions.0.start_time']);
    }

    public function test_admin_can_edit_existing_dive_spot_sessions(): void
    {
        $this->actingAs($this->admin);

        $spot = DiveSpot::create([
            'cluster_id' => $this->cluster->id,
            'name' => 'Spot Lama',
            'description' => 'Deskripsi spot lama yang indah.',
            'is_open' => true,
            'is_active' => true,
        ]);

        $session1 = $spot->sessions()->create([
            'start_time' => '07:00:00',
            'end_time' => '08:00:00',
            'max_divers' => 10,
            'is_active' => true,
        ]);

        $session2 = $spot->sessions()->create([
            'start_time' => '08:00:00',
            'end_time' => '09:00:00',
            'max_divers' => 10,
            'is_active' => true,
        ]);

        Livewire::test(ManageDiveSpots::class)
            ->call('edit', $spot->id)
            ->assertSet('name', 'Spot Lama')
            ->assertCount('sessions', 2)
            ->set('sessions.0.max_divers', 20)
            ->set('sessions.0.is_active', false)
            ->call('save')
            ->assertHasNoErrors();

        $session1->refresh();
        $this->assertEquals(20, $session1->max_divers);
        $this->assertFalse($session1->is_active);

        $session2->refresh();
        $this->assertTrue($session2->is_active);
    }

    public function test_cannot_delete_session_row_with_bookings(): void
    {
        $this->actingAs($this->admin);

        $spot = DiveSpot::create([
            'cluster_id' => $this->cluster->id,
            'name' => 'Spot Booking',
            'description' => 'Deskripsi spot booking.',
            'is_open' => true,
            'is_active' => true,
        ]);

        $session1 = $spot->sessions()->create([
            'start_time' => '07:00:00',
            'end_time' => '08:00:00',
            'max_divers' => 10,
            'is_active' => true,
        ]);

        // Create booking
        $booking = \App\Models\Booking::create([
            'user_id' => $this->admin->id,
            'area_id' => $this->area->id,
            'booking_number' => 'B12345',
            'entry_date' => now()->addDays(5)->format('Y-m-d'),
            'entry_at' => now()->addDays(5)->setTime(8, 0),
            'exit_at' => now()->addDays(8)->setTime(17, 0),
            'passenger_count' => 2,
            'pin_document_path' => 'dummy.pdf',
            'pemkab_document_path' => 'dummy.pdf',
            'status' => 'confirmed',
        ]);

        $booking->diveSessions()->create([
            'dive_spot_session_id' => $session1->id,
            'session_date' => now()->addDays(5)->format('Y-m-d'),
            'total_divers' => 2,
        ]);

        Livewire::test(ManageDiveSpots::class)
            ->call('edit', $spot->id)
            ->call('removeSessionRow', 0)
            ->assertCount('sessions', 1); // Row was not removed because of booking
    }
}
