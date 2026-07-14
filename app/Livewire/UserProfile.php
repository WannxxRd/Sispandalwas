<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class UserProfile extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPasswordConfirm = '';

    // Boat profile fields
    public string $boatName = '';
    public string $operatorName = '';
    public int $currentPassengers = 0;

    // Landbase profile fields
    public string $homestayName = '';
    public string $landbaseOperatorName = '';
    public int $maxGuests = 0;

    // Deletion request
    public bool $showDeletionModal = false;
    public string $deletionReason = '';

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';

        if ($user->isBoat() && $user->boatProfile) {
            $this->boatName = $user->boatProfile->boat_name;
            $this->operatorName = $user->boatProfile->operator_name;
            $this->currentPassengers = $user->boatProfile->current_passengers;
        }

        if ($user->isLandbase() && $user->landbaseProfile) {
            $this->homestayName = $user->landbaseProfile->homestay_name;
            $this->landbaseOperatorName = $user->landbaseProfile->operator_name;
            $this->maxGuests = $user->landbaseProfile->max_guests;
        }
    }

    public function saveProfile(): void
    {
        $user = Auth::user();

        $this->validate([
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required',
        ]);

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);

        // Update role-specific profile
        if ($user->isBoat() && $user->boatProfile) {
            $this->validate([
                'boatName' => 'required|min:2|max:100',
                'operatorName' => 'required|min:2|max:100',
                'currentPassengers' => 'required|integer|min:0',
            ]);
            $user->boatProfile->update([
                'boat_name' => $this->boatName,
                'operator_name' => $this->operatorName,
                'current_passengers' => $this->currentPassengers,
            ]);
        }

        if ($user->isLandbase() && $user->landbaseProfile) {
            $this->validate([
                'homestayName' => 'required|min:2|max:100',
                'landbaseOperatorName' => 'required|min:2|max:100',
                'maxGuests' => 'required|integer|min:0',
            ]);
            $user->landbaseProfile->update([
                'homestay_name' => $this->homestayName,
                'operator_name' => $this->landbaseOperatorName,
                'max_guests' => $this->maxGuests,
            ]);
        }

        session()->flash('success', 'Profil berhasil diperbarui.');
    }

    public function changePassword(): void
    {
        $this->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:6',
            'newPasswordConfirm' => 'required|same:newPassword',
        ]);

        $user = Auth::user();

        if (! Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'Password saat ini tidak sesuai.');
            return;
        }

        $user->update(['password' => Hash::make($this->newPassword)]);

        $this->currentPassword = '';
        $this->newPassword = '';
        $this->newPasswordConfirm = '';

        session()->flash('success', 'Password berhasil diubah.');
    }

    public function openDeletionModal(): void
    {
        $this->deletionReason = '';
        $this->showDeletionModal = true;
    }

    public function closeDeletionModal(): void
    {
        $this->showDeletionModal = false;
        $this->deletionReason = '';
    }

    public function requestDeletion(): void
    {
        $this->validate([
            'deletionReason' => 'required|min:10|max:1000',
        ]);

        $user = Auth::user();
        $user->update([
            'deletion_requested_at' => now(),
            'deletion_reason' => $this->deletionReason,
        ]);

        $this->showDeletionModal = false;
        session()->flash('success', 'Permintaan penghapusan akun telah dikirim. Menunggu persetujuan admin.');
    }

    public function cancelDeletionRequest(): void
    {
        $user = Auth::user();
        $user->update([
            'deletion_requested_at' => null,
            'deletion_reason' => null,
        ]);

        session()->flash('success', 'Permintaan penghapusan akun dibatalkan.');
    }

    public function render()
    {
        return view('livewire.user-profile', [
            'user' => Auth::user(),
        ]);
    }
}
