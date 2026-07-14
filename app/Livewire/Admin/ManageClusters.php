<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HasSorting;
use App\Models\Area;
use App\Models\Cluster;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ManageClusters extends Component
{
    use WithPagination, HasSorting;

    public bool $showForm = false;
    public ?int $editingId = null;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Validate('required|exists:areas,id')]
    public ?int $area_id = null;

    #[Validate('required|min:3|max:100')]
    public string $name = '';

    #[Validate('required|min:10')]
    public string $description = '';

    #[Validate('required|numeric|min:1')]
    public int $max_ships = 1;

    #[Validate('required')]
    public string $code = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $areas = Area::where('is_active', true)->get();
        $query = Cluster::with('area')
            ->when($this->search, fn($q) => $q->where(function($q) {
                $q->where('clusters.name', 'like', '%' . $this->search . '%')
                  ->orWhere('clusters.code', 'like', '%' . $this->search . '%');
            }));

        $clusters = $this->applySorting($query, 'name', 'asc')->paginate(10);
        return view('livewire.admin.manage-clusters', compact('clusters', 'areas'));
    }

    public function openForm(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    public function resetForm(): void
    {
        $this->name = '';
        $this->code = '';
        $this->description = '';
        $this->area_id = null;
        $this->max_ships = 1;
        $this->editingId = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            $cluster = Cluster::findOrFail($this->editingId);
            $cluster->update([
                'area_id' => $this->area_id,
                'name' => $this->name,
                'code' => $this->code,
                'description' => $this->description,
                'max_ships' => $this->max_ships,
            ]);
            session()->flash('success', 'Cluster berhasil diperbarui.');
        } else {
            Cluster::create([
                'area_id' => $this->area_id,
                'name' => $this->name,
                'code' => $this->code,
                'description' => $this->description,
                'max_ships' => $this->max_ships,
                'is_active' => true,
            ]);
            session()->flash('success', 'Cluster berhasil ditambahkan.');
        }

        $this->closeForm();
    }

    public function edit(int $id): void
    {
        $cluster = Cluster::findOrFail($id);
        $this->editingId = $id;
        $this->area_id = $cluster->area_id;
        $this->name = $cluster->name;
        $this->code = $cluster->code;
        $this->description = $cluster->description;
        $this->max_ships = $cluster->max_ships;
        $this->showForm = true;
    }

    public function delete(int $id): void
    {
        $cluster = Cluster::findOrFail($id);
        
        // Delete related booking clusters
        $cluster->bookingClusters()->delete();
        
        // Delete related dive spots and their sessions/bookings
        foreach ($cluster->diveSpots as $spot) {
            foreach ($spot->sessions as $session) {
                $session->bookingDiveSessions()->delete();
            }
            $spot->sessions()->delete();
        }
        $cluster->diveSpots()->delete();
        
        $cluster->delete();
        session()->flash('success', 'Cluster berhasil dihapus.');
    }

    public function toggleActive(int $id): void
    {
        $cluster = Cluster::findOrFail($id);
        $cluster->update(['is_active' => ! $cluster->is_active]);
        session()->flash('success', 'Status cluster diperbarui.');
    }
}
