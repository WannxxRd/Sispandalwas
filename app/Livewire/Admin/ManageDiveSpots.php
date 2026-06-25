<?php

namespace App\Livewire\Admin;

use App\Models\Area;
use App\Models\Cluster;
use App\Models\DiveSpot;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ManageDiveSpots extends Component
{
    use WithPagination;

    public bool $showForm = false;
    public bool $showBulkForm = false;
    public ?int $editingId = null;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Validate('required|exists:clusters,id')]
    public ?int $cluster_id = null;

    #[Validate('required|min:3|max:100')]
    public string $name = '';

    #[Validate('required|min:10')]
    public string $description = '';

    public array $selectedAreas = [];

    public function render()
    {
        $clusters = Cluster::where('is_active', true)->get();
        $diveSpots = DiveSpot::with('cluster.area')
            ->when($this->search, fn($q) => $q->whereAny([
                'name', 'description'
            ], 'like', '%' . $this->search . '%'))
            ->latest()
            ->paginate(10);
        $areas = Area::where('is_active', true)->with('clusters')->get();
        return view('livewire.admin.manage-dive-spots', compact('diveSpots', 'clusters', 'areas'));
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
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

    public function openBulkForm(): void
    {
        $this->selectedAreas = [];
        $this->showBulkForm = true;
    }

    public function closeBulkForm(): void
    {
        $this->showBulkForm = false;
        $this->selectedAreas = [];
    }

    public function resetForm(): void
    {
        $this->name = '';
        $this->description = '';
        $this->cluster_id = null;
        $this->editingId = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            $spot = DiveSpot::findOrFail($this->editingId);
            $spot->update([
                'cluster_id' => $this->cluster_id,
                'name' => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('success', 'Dive Spot berhasil diperbarui.');
        } else {
            DiveSpot::create([
                'cluster_id' => $this->cluster_id,
                'name' => $this->name,
                'description' => $this->description,
                'is_open' => true,
                'is_active' => true,
            ]);
            session()->flash('success', 'Dive Spot berhasil ditambahkan.');
        }

        $this->closeForm();
    }

    public function saveBulk(): void
    {
        if (empty($this->selectedAreas)) {
            session()->flash('error', 'Pilih minimal satu area.');
            return;
        }

        $createdCount = 0;
        foreach ($this->selectedAreas as $areaId) {
            $clusters = Cluster::where('area_id', $areaId)->where('is_active', true)->get();
            
            foreach ($clusters as $cluster) {
                // Check if dive spot already exists
                $exists = DiveSpot::where('cluster_id', $cluster->id)->exists();
                if (!$exists) {
                    DiveSpot::create([
                        'cluster_id' => $cluster->id,
                        'name' => $cluster->name,
                        'description' => $cluster->description,
                        'is_open' => true,
                        'is_active' => true,
                    ]);
                    $createdCount++;
                }
            }
        }

        if ($createdCount > 0) {
            session()->flash('success', "Berhasil menambahkan $createdCount dive spot.");
        } else {
            session()->flash('info', 'Tidak ada dive spot baru yang ditambahkan (mungkin sudah ada).');
        }
        
        $this->closeBulkForm();
    }

    public function edit(int $id): void
    {
        $spot = DiveSpot::findOrFail($id);
        $this->editingId = $id;
        $this->cluster_id = $spot->cluster_id;
        $this->name = $spot->name;
        $this->description = $spot->description;
        $this->showForm = true;
    }

    public function delete(int $id): void
    {
        $spot = DiveSpot::findOrFail($id);
        foreach ($spot->sessions as $session) {
            $session->bookingDiveSessions()->delete();
        }
        $spot->sessions()->delete();
        $spot->delete();
        session()->flash('success', 'Dive Spot berhasil dihapus.');
    }

    public function toggleOpen(int $id): void
    {
        $spot = DiveSpot::findOrFail($id);
        $spot->update(['is_open' => ! $spot->is_open]);
        session()->flash('success', 'Status dive spot diperbarui.');
    }

    public function toggleActive(int $id): void
    {
        $spot = DiveSpot::findOrFail($id);
        $spot->update(['is_active' => ! $spot->is_active]);
        session()->flash('success', 'Aktivitas dive spot diperbarui.');
    }
}
