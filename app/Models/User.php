<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'role', 'is_active', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function boatProfile(): HasOne
    {
        return $this->hasOne(BoatProfile::class);
    }

    public function landbaseProfile(): HasOne
    {
        return $this->hasOne(LandbaseProfile::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isBoat(): bool
    {
        return $this->role === 'boat';
    }

    public function isLandbase(): bool
    {
        return $this->role === 'landbase';
    }

    public function displayName(): string
    {
        if ($this->isBoat() && $this->boatProfile) {
            return $this->boatProfile->boat_name;
        }

        if ($this->isLandbase() && $this->landbaseProfile) {
            return $this->landbaseProfile->homestay_name;
        }

        return $this->name;
    }

    public function getOperatorName(): string
    {
        if ($this->isBoat() && $this->boatProfile) {
            return $this->boatProfile->operator_name;
        }

        if ($this->isLandbase() && $this->landbaseProfile) {
            return $this->landbaseProfile->operator_name;
        }

        return $this->name;
    }
}
