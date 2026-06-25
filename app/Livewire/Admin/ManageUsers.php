<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ManageUsers extends Component
{
    use WithPagination;

    public function toggleActive(int $id): void
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => ! $user->is_active]);
        session()->flash('success', 'Status user diperbarui.');
    }

    public function render()
    {
        $users = User::with(['boatProfile', 'landbaseProfile'])
            ->where('role', '!=', 'super_admin')
            ->latest()
            ->paginate(10);

        return view('livewire.admin.manage-users', compact('users'));
    }
}
