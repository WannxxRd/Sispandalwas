<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingDiveSession extends Model
{
    protected $fillable = [
        'booking_id', 'dive_spot_session_id', 'session_date', 'total_divers',
    ];

    protected function casts(): array
    {
        return ['session_date' => 'date'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function diveSpotSession(): BelongsTo
    {
        return $this->belongsTo(DiveSpotSession::class);
    }
}
