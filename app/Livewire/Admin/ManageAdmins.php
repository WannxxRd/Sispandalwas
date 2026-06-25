<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class ManageAdmins extends Component
{
    use WithPagination;

    public bool $showForm = false;

    #[Url(as: 'q', history: true)]
    public string $search = '';
    public bool $showPasswordForm = false;
    public ?int $editingId = null;
    public ?int $changingPasswordId = null;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $newPassword = '';

    public string $newPasswordConfirm = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $admins = User::where('role', 'super_admin')
            ->when($this->search, fn($q) => $q->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            }))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.manage-admins', compact('admins'));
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
        $this->password = '';
        $this->editingId = null;
        $this->resetErrorBag();
    }

    public function save(): void
    {
        if ($this->editingId) {
            $this->validate([
                'name' => 'required|min:3|max:100',
                'email' => 'required|email|unique:users,email,' . $this->editingId,
                'password' => 'nullable|min:6',
            ]);

            $user = User::findOrFail($this->editingId);
            $data = [
                'name' => $this->name,
                'email' => $this->email,
            ];

            if ($this->password) {
                $data['password'] = Hash::make($this->password);
            }

            $user->update($data);
            session()->flash('success', 'Admin berhasil diperbarui.');
        } else {
            $this->validate([
                'name' => 'required|min:3|max:100',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
            ]);

            User::create([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => '-',
                'role' => 'super_admin',
                'password' => Hash::make($this->password),
                'is_active' => true,
            ]);

            session()->flash('success', 'Admin berhasil ditambahkan.');
        }

        $this->closeForm();
    }

    public function edit(int $id): void
    {
        $admin = User::findOrFail($id);
        $this->editingId = $id;
        $this->name = $admin->name;
        $this->email = $admin->email;
        $this->password = '';
        $this->showForm = true;
    }

    public function delete(int $id): void
    {
        $user = User::findOrFail($id);
        $user->delete();
        session()->flash('success', 'Admin berhasil dihapus.');
    }

    public function openPasswordForm(int $id): void
    {
        $this->changingPasswordId = $id;
        $this->newPassword = '';
        $this->newPasswordConfirm = '';
        $this->resetErrorBag();
        $this->showPasswordForm = true;
    }

    public function closePasswordForm(): void
    {
        $this->showPasswordForm = false;
        $this->changingPasswordId = null;
        $this->newPassword = '';
        $this->newPasswordConfirm = '';
        $this->resetErrorBag();
    }

    public function changePassword(): void
    {
        $this->validate([
            'newPassword' => 'required|min:6',
            'newPasswordConfirm' => 'required|min:6|same:newPassword',
        ]);

        $admin = User::findOrFail($this->changingPasswordId);
        $admin->update(['password' => Hash::make($this->newPassword)]);
        session()->flash('success', 'Password admin berhasil diubah.');
        $this->closePasswordForm();
    }

    public function toggleActive(int $id): void
    {
        $admin = User::findOrFail($id);
        $admin->update(['is_active' => ! $admin->is_active]);
        session()->flash('success', 'Status admin diperbarui.');
    }
}
