<?php

namespace App\Livewire\Admin;

use App\Models\Area;
use App\Models\DiveSpot;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'users' => User::where('role', '!=', 'super_admin')->count(),
            'areas' => Area::count(),
            'bookings' => \App\Models\Booking::count(),
            'confirmed' => \App\Models\Booking::where('status', 'confirmed')->count(),
        ];

        return view('livewire.admin.dashboard', compact('stats'));
    }

    public function toggleDiveSpot(int $id): void
    {
        $spot = DiveSpot::findOrFail($id);
        $spot->update(['is_open' => ! $spot->is_open]);
        session()->flash('success', 'Status dive spot diperbarui.');
    }
}
