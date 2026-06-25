<?php

namespace App\Models;

use App\Services\ClusterAvailabilityService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cluster extends Model
{
    protected $fillable = [
        'area_id', 'code', 'name', 'description', 'max_ships', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function diveSpots(): HasMany
    {
        return $this->hasMany(DiveSpot::class);
    }

    public function bookingClusters(): HasMany
    {
        return $this->hasMany(BookingCluster::class);
    }

    public function availabilityFor(Carbon $entryDate): array
    {
        return app(ClusterAvailabilityService::class)->getAvailability($this->id, $entryDate);
    }
}
