<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HasSorting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ManageUsersNew extends Component
{
    use WithPagination, HasSorting;

    public bool $showForm = false;
    public ?int $editingId = null;
    public bool $showDeletionRequests = false;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Validate('required|min:3|max:100')]
    public string $name = '';

    #[Validate('required|email|unique:users,email')]
    public string $email = '';

    #[Validate('required|phone')]
    public string $phone = '';

    #[Validate('required|in:boat,landbase')]
    public string $role = 'boat';

    #[Validate('nullable|min:6')]
    public string $password = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = User::where('role', '!=', 'super_admin')
            ->when($this->search, fn($q) => $q->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%');
            }))
            ->when($this->showDeletionRequests, fn($q) => $q->whereNotNull('deletion_requested_at'))
            ->with(['boatProfile', 'landbaseProfile']);

        $users = $this->applySorting($query, 'name', 'asc')->paginate(10);

        $deletionRequestCount = User::where('role', '!=', 'super_admin')
            ->whereNotNull('deletion_requested_at')->count();

        return view('livewire.admin.manage-users-new', compact('users', 'deletionRequestCount'));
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
        $this->email = '';
        $this->phone = '';
        $this->password = '';
        $this->role = 'boat';
        $this->editingId = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        if ($this->editingId) {
            $this->validate([
                'name' => 'required|min:3|max:100',
                'email' => 'required|email|unique:users,email,' . $this->editingId,
                'phone' => 'required|phone',
                'role' => 'required|in:boat,landbase',
                'password' => 'nullable|min:6',
            ]);

            $user = User::findOrFail($this->editingId);
            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'role' => $this->role,
            ];

            if ($this->password) {
                $data['password'] = Hash::make($this->password);
            }

            $user->update($data);
            session()->flash('success', 'User berhasil diperbarui.');
        } else {
            $this->validate();

            User::create([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'role' => $this->role,
                'password' => Hash::make($this->password),
                'is_active' => true,
            ]);

            session()->flash('success', 'User berhasil ditambahkan.');
        }

        $this->closeForm();
    }

    public function edit(int $id): void
    {
        $user = User::findOrFail($id);
        $this->editingId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->role = $user->role;
        $this->showForm = true;
    }

    public function delete(int $id): void
    {
        $user = User::findOrFail($id);
        $user->delete();
        session()->flash('success', 'User berhasil dihapus.');
    }

    public function toggleActive(int $id): void
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => ! $user->is_active]);
        session()->flash('success', 'Status user diperbarui.');
    }

    public function approveDeletion(int $id): void
    {
        $user = User::findOrFail($id);
        if ($user->deletion_requested_at === null) {
            session()->flash('error', 'User ini tidak memiliki permintaan penghapusan.');
            return;
        }
        $user->delete();
        session()->flash('success', 'Akun user berhasil dihapus sesuai permintaan.');
    }

    public function rejectDeletion(int $id): void
    {
        $user = User::findOrFail($id);
        $user->update([
            'deletion_requested_at' => null,
            'deletion_reason' => null,
        ]);
        session()->flash('success', 'Permintaan penghapusan akun ditolak.');
    }
}
