<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Cluster;
use App\Models\User;
use App\Livewire\Admin\ManageClusters;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ManageClustersTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Area $area1;
    private Area $area2;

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

        $this->area1 = Area::create([
            'code' => 'RAU',
            'name' => 'Raja Ampat Utara',
            'slug' => 'raja-ampat-utara',
            'description' => 'Area utara',
            'is_active' => true,
        ]);

        $this->area2 = Area::create([
            'code' => 'RAS',
            'name' => 'Raja Ampat Selatan',
            'slug' => 'raja-ampat-selatan',
            'description' => 'Area selatan',
            'is_active' => true,
        ]);
    }

    public function test_cluster_creation_increases_cluster_count(): void
    {
        $this->actingAs($this->admin);

        $this->assertEquals(0, $this->area1->fresh()->cluster_count);

        Livewire::test(ManageClusters::class)
            ->call('openForm')
            ->set('area_id', $this->area1->id)
            ->set('name', 'Cluster Baru')
            ->set('code', 'CB1')
            ->set('description', 'Deskripsi cluster baru yang panjang.')
            ->set('max_ships', 4)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEquals(1, $this->area1->fresh()->cluster_count);
    }

    public function test_cluster_toggling_updates_cluster_count(): void
    {
        $this->actingAs($this->admin);

        $cluster = Cluster::create([
            'area_id' => $this->area1->id,
            'name' => 'Cluster Test',
            'code' => 'CT1',
            'description' => 'Deskripsi cluster test',
            'max_ships' => 5,
            'is_active' => true,
        ]);

        $this->assertEquals(1, $this->area1->fresh()->cluster_count);

        // Deactivate cluster
        Livewire::test(ManageClusters::class)
            ->call('toggleActive', $cluster->id);

        $this->assertEquals(0, $this->area1->fresh()->cluster_count);

        // Reactivate cluster
        Livewire::test(ManageClusters::class)
            ->call('toggleActive', $cluster->id);

        $this->assertEquals(1, $this->area1->fresh()->cluster_count);
    }

    public function test_cluster_deletion_decreases_cluster_count(): void
    {
        $this->actingAs($this->admin);

        $cluster = Cluster::create([
            'area_id' => $this->area1->id,
            'name' => 'Cluster Test',
            'code' => 'CT1',
            'description' => 'Deskripsi cluster test',
            'max_ships' => 5,
            'is_active' => true,
        ]);

        $this->assertEquals(1, $this->area1->fresh()->cluster_count);

        Livewire::test(ManageClusters::class)
            ->call('delete', $cluster->id);

        $this->assertEquals(0, $this->area1->fresh()->cluster_count);
    }

    public function test_cluster_relocation_updates_both_areas(): void
    {
        $this->actingAs($this->admin);

        $cluster = Cluster::create([
            'area_id' => $this->area1->id,
            'name' => 'Cluster Test',
            'code' => 'CT1',
            'description' => 'Deskripsi cluster test',
            'max_ships' => 5,
            'is_active' => true,
        ]);

        $this->assertEquals(1, $this->area1->fresh()->cluster_count);
        $this->assertEquals(0, $this->area2->fresh()->cluster_count);

        Livewire::test(ManageClusters::class)
            ->call('edit', $cluster->id)
            ->set('area_id', $this->area2->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEquals(0, $this->area1->fresh()->cluster_count);
        $this->assertEquals(1, $this->area2->fresh()->cluster_count);
    }
}
