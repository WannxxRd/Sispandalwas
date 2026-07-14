<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HasSorting;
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
    use WithPagination, HasSorting;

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
    public array $sessions = [];

    public function render()
    {
        $clusters = Cluster::where('is_active', true)->get();
        $query = DiveSpot::with('cluster.area')
            ->when($this->search, fn($q) => $q->whereAny([
                'name', 'description'
            ], 'like', '%' . $this->search . '%'));

        $diveSpots = $this->applySorting($query, 'name', 'asc')->paginate(10);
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
        $this->initializeDefaultSessions();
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
        $this->sessions = [];
        $this->resetErrorBag();
    }

    private function initializeDefaultSessions(): void
    {
        $this->sessions = [];
        for ($hour = 7; $hour <= 17; $hour++) {
            $this->sessions[] = [
                'id' => null,
                'start_time' => sprintf('%02d:00', $hour),
                'end_time' => sprintf('%02d:00', $hour + 1),
                'max_divers' => 10,
                'is_active' => true,
            ];
        }
    }

    public function addSessionRow(): void
    {
        $nextStart = '08:00';
        $nextEnd = '09:00';
        if (!empty($this->sessions)) {
            $lastSession = end($this->sessions);
            $lastEnd = $lastSession['end_time'];
            if (preg_match('/^(\d{2}):(\d{2})$/', $lastEnd, $matches)) {
                $hour = (int)$matches[1];
                if ($hour < 23) {
                    $nextStart = sprintf('%02d:%s', $hour, $matches[2]);
                    $nextEnd = sprintf('%02d:%s', $hour + 1, $matches[2]);
                }
            }
        }

        $this->sessions[] = [
            'id' => null,
            'start_time' => $nextStart,
            'end_time' => $nextEnd,
            'max_divers' => 10,
            'is_active' => true,
        ];
    }

    public function removeSessionRow(int $index): void
    {
        $session = $this->sessions[$index] ?? null;
        if ($session && isset($session['id']) && $session['id']) {
            $dbSession = \App\Models\DiveSpotSession::find($session['id']);
            if ($dbSession && $dbSession->bookingDiveSessions()->exists()) {
                session()->flash('error', 'Sesi ini sudah memiliki pemesanan dan tidak bisa dihapus. Silakan nonaktifkan saja.');
                return;
            }
        }
        
        array_splice($this->sessions, $index, 1);
    }

    public function save(): void
    {
        $this->validate([
            'cluster_id' => 'required|exists:clusters,id',
            'name' => 'required|min:3|max:100',
            'description' => 'required|min:10',
            'sessions' => 'required|array|min:1',
            'sessions.*.start_time' => 'required',
            'sessions.*.end_time' => 'required',
            'sessions.*.max_divers' => 'required|integer|min:1',
        ], [
            'sessions.required' => 'Sesi waktu harus dipilih.',
            'sessions.min' => 'Minimal harus ada satu sesi waktu.',
            'sessions.*.start_time.required' => 'Waktu mulai harus diisi.',
            'sessions.*.end_time.required' => 'Waktu selesai harus diisi.',
            'sessions.*.max_divers.required' => 'Kapasitas maksimal penyelam harus diisi.',
            'sessions.*.max_divers.integer' => 'Kapasitas maksimal penyelam harus berupa angka.',
            'sessions.*.max_divers.min' => 'Kapasitas maksimal penyelam minimal 1 orang.',
        ]);

        $hasActive = false;
        foreach ($this->sessions as $s) {
            if ($s['is_active']) {
                $hasActive = true;
                break;
            }
        }
        if (!$hasActive) {
            $this->addError('sessions', 'Minimal harus mengaktifkan/memilih satu sesi waktu.');
            return;
        }

        foreach ($this->sessions as $index => $s) {
            if ($s['start_time'] >= $s['end_time']) {
                $this->addError("sessions.{$index}.start_time", 'Waktu mulai harus lebih awal dari waktu selesai.');
                return;
            }
        }

        \DB::transaction(function () {
            if ($this->editingId) {
                $spot = DiveSpot::findOrFail($this->editingId);
                $spot->update([
                    'cluster_id' => $this->cluster_id,
                    'name' => $this->name,
                    'description' => $this->description,
                ]);

                // Sync sessions
                $submittedIds = collect($this->sessions)->pluck('id')->filter()->toArray();
                
                $sessionsToDelete = $spot->sessions()->whereNotIn('id', $submittedIds)->get();
                foreach ($sessionsToDelete as $sessionToDelete) {
                    if ($sessionToDelete->bookingDiveSessions()->exists()) {
                        $sessionToDelete->update(['is_active' => false]);
                    } else {
                        $sessionToDelete->delete();
                    }
                }

                foreach ($this->sessions as $s) {
                    $formattedStart = date('H:i:s', strtotime($s['start_time']));
                    $formattedEnd = date('H:i:s', strtotime($s['end_time']));

                    if (isset($s['id']) && $s['id']) {
                        $existingSession = $spot->sessions()->findOrFail($s['id']);
                        $existingSession->update([
                            'start_time' => $formattedStart,
                            'end_time' => $formattedEnd,
                            'max_divers' => $s['max_divers'],
                            'is_active' => $s['is_active'],
                        ]);
                    } else {
                        $spot->sessions()->create([
                            'start_time' => $formattedStart,
                            'end_time' => $formattedEnd,
                            'max_divers' => $s['max_divers'],
                            'is_active' => $s['is_active'],
                        ]);
                    }
                }

                session()->flash('success', 'Dive Spot dan Sesi Waktu berhasil diperbarui.');
            } else {
                $spot = DiveSpot::create([
                    'cluster_id' => $this->cluster_id,
                    'name' => $this->name,
                    'description' => $this->description,
                    'is_open' => true,
                    'is_active' => true,
                ]);

                foreach ($this->sessions as $s) {
                    $formattedStart = date('H:i:s', strtotime($s['start_time']));
                    $formattedEnd = date('H:i:s', strtotime($s['end_time']));

                    $spot->sessions()->create([
                        'start_time' => $formattedStart,
                        'end_time' => $formattedEnd,
                        'max_divers' => $s['max_divers'],
                        'is_active' => $s['is_active'],
                    ]);
                }

                session()->flash('success', 'Dive Spot dan Sesi Waktu berhasil ditambahkan.');
            }
        });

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
                $exists = DiveSpot::where('cluster_id', $cluster->id)->exists();
                if (!$exists) {
                    $spot = DiveSpot::create([
                        'cluster_id' => $cluster->id,
                        'name' => $cluster->name,
                        'description' => $cluster->description,
                        'is_open' => true,
                        'is_active' => true,
                    ]);
                    
                    for ($hour = 7; $hour <= 17; $hour++) {
                        $spot->sessions()->create([
                            'start_time' => sprintf('%02d:00:00', $hour),
                            'end_time' => sprintf('%02d:00:00', $hour + 1),
                            'max_divers' => 10,
                            'is_active' => true,
                        ]);
                    }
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
        $spot = DiveSpot::with('sessions')->findOrFail($id);
        $this->editingId = $id;
        $this->cluster_id = $spot->cluster_id;
        $this->name = $spot->name;
        $this->description = $spot->description;
        
        $this->sessions = [];
        foreach ($spot->sessions as $session) {
            $this->sessions[] = [
                'id' => $session->id,
                'start_time' => substr($session->start_time, 0, 5),
                'end_time' => substr($session->end_time, 0, 5),
                'max_divers' => $session->max_divers,
                'is_active' => (bool)$session->is_active,
            ];
        }

        if (empty($this->sessions)) {
            $this->initializeDefaultSessions();
        }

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
