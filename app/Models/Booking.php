<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'area_id', 'booking_number', 'entry_date', 'entry_at', 'exit_at',
        'passenger_count', 'pin_document_path', 'pemkab_document_path', 'status',
        'cancelled_at', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'entry_at' => 'datetime',
            'exit_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function bookingCluster(): HasOne
    {
        return $this->hasOne(BookingCluster::class);
    }

    public function diveSessions(): HasMany
    {
        return $this->hasMany(BookingDiveSession::class);
    }

    public function canBeCancelled(): bool
    {
        if (! in_array($this->status, ['pending', 'confirmed'])) {
            return false;
        }

        $deadline = Carbon::parse($this->entry_date, 'Asia/Jayapura')
            ->subDay()
            ->endOfDay()
            ->timezone('Asia/Jayapura');

        return now('Asia/Jayapura')->lte($deadline);
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function scopeForReport(Builder $query): Builder
    {
        return $query->where('status', '!=', 'cancelled');
    }
}
