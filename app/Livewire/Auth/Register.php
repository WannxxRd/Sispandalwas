<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class Register extends Component
{
    public string $role = 'boat';

    public string $operator_name = '';

    public string $entity_name = '';

    public string $phone = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public int $capacity = 1;

    public function register(): void
    {
        $rules = [
            'role' => 'required|in:boat,landbase',
            'operator_name' => 'required|string|max:255',
            'entity_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
            'capacity' => 'required|integer|min:1',
        ];

        $this->validate($rules);

        $user = User::create([
            'name' => $this->entity_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'is_active' => true,
            'password' => Hash::make($this->password),
        ]);

        if ($this->role === 'boat') {
            $user->boatProfile()->create([
                'boat_name' => $this->entity_name,
                'operator_name' => $this->operator_name,
                'current_passengers' => $this->capacity,
            ]);
        } else {
            $user->landbaseProfile()->create([
                'homestay_name' => $this->entity_name,
                'operator_name' => $this->operator_name,
                'max_guests' => $this->capacity,
            ]);
        }

        Auth::login($user);
        session()->regenerate();

        $this->redirect(route('home'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
