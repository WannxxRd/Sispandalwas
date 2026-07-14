<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HasSorting;
use App\Models\Area;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ManageAreas extends Component
{
    use WithPagination, HasSorting;

    public bool $showForm = false;
    public ?int $editingId = null;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Validate('required|min:3|max:100')]
    public string $name = '';

    #[Validate('required|min:10')]
    public string $description = '';

    #[Validate('required')]
    public string $code = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Area::when($this->search, fn($q) => $q->where(function($q) {
            $q->where('name', 'like', '%' . $this->search . '%')
              ->orWhere('code', 'like', '%' . $this->search . '%');
        }));

        $areas = $this->applySorting($query, 'name', 'asc')->paginate(10);
        return view('livewire.admin.manage-areas', compact('areas'));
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
        $this->editingId = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            $area = Area::findOrFail($this->editingId);
            $area->update([
                'name' => $this->name,
                'code' => $this->code,
                'description' => $this->description,
                'slug' => Str::slug($this->name),
            ]);
            session()->flash('success', 'Area berhasil diperbarui.');
        } else {
            Area::create([
                'name' => $this->name,
                'code' => $this->code,
                'description' => $this->description,
                'slug' => Str::slug($this->name),
                'is_active' => true,
            ]);
            session()->flash('success', 'Area berhasil ditambahkan.');
        }

        $this->closeForm();
    }

    public function edit(int $id): void
    {
        $area = Area::findOrFail($id);
        $this->editingId = $id;
        $this->name = $area->name;
        $this->code = $area->code;
        $this->description = $area->description;
        $this->showForm = true;
    }

    public function delete(int $id): void
    {
        $area = Area::findOrFail($id);
        
        // Delete bookings linked to this area
        $area->bookings()->delete();
        
        // Delete clusters and related spots/sessions
        foreach ($area->clusters as $cluster) {
            $cluster->bookingClusters()->delete();
            foreach ($cluster->diveSpots as $spot) {
                foreach ($spot->sessions as $session) {
                    $session->bookingDiveSessions()->delete();
                }
                $spot->sessions()->delete();
            }
            $cluster->diveSpots()->delete();
        }
        $area->clusters()->delete();
        
        $area->delete();
        session()->flash('success', 'Area berhasil dihapus.');
    }

    public function toggleActive(int $id): void
    {
        $area = Area::findOrFail($id);
        $area->update(['is_active' => ! $area->is_active]);
        session()->flash('success', 'Status area diperbarui.');
    }
}
