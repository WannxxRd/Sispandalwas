<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiveSpotSession extends Model
{
    protected $fillable = [
        'dive_spot_id', 'start_time', 'end_time', 'max_divers', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function diveSpot(): BelongsTo
    {
        return $this->belongsTo(DiveSpot::class);
    }

    public function bookingDiveSessions(): HasMany
    {
        return $this->hasMany(BookingDiveSession::class);
    }

    public function timeLabel(): string
    {
        return substr($this->start_time, 0, 5).' - '.substr($this->end_time, 0, 5).' WIT';
    }
}
