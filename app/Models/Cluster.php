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

    protected static function booted(): void
    {
        static::created(function (Cluster $cluster) {
            $cluster->updateAreaClusterCount();
        });

        static::updated(function (Cluster $cluster) {
            $cluster->updateAreaClusterCount();
            if ($cluster->wasChanged('area_id')) {
                $oldAreaId = $cluster->getOriginal('area_id');
                if ($oldAreaId) {
                    self::recalculateAreaClusterCount($oldAreaId);
                }
            }
        });

        static::deleted(function (Cluster $cluster) {
            $cluster->updateAreaClusterCount();
        });
    }

    public function updateAreaClusterCount(): void
    {
        if ($this->area_id) {
            self::recalculateAreaClusterCount($this->area_id);
        }
    }

    public static function recalculateAreaClusterCount(int $areaId): void
    {
        $area = Area::find($areaId);
        if ($area) {
            $count = self::where('area_id', $areaId)
                ->where('is_active', true)
                ->count();
            $area->update(['cluster_count' => $count]);
        }
    }
}
