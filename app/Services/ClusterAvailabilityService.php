<?php

namespace App\Services;

use App\Models\BookingCluster;
use App\Models\Cluster;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class ClusterAvailabilityService
{
    public function getAvailability(int $clusterId, Carbon $entryDate): array
    {
        $cluster = Cluster::findOrFail($clusterId);
        $entryAt = $entryDate->copy()->timezone('Asia/Jayapura')->startOfDay();
        $exitAt = $entryAt->copy()->addHours(72);

        $occupied = BookingCluster::query()
            ->where('cluster_id', $clusterId)
            ->whereHas('booking', function ($query) use ($entryAt, $exitAt) {
                $query->whereIn('status', ['pending', 'confirmed'])
                    ->where('entry_at', '<', $exitAt)
                    ->where('exit_at', '>', $entryAt);
            })
            ->count();

        $max = $cluster->max_ships ?? 5;

        return [
            'occupied' => $occupied,
            'max' => $max,
            'available' => $cluster->is_active && $occupied < $max,
            'label' => "{$occupied}/{$max}",
        ];
    }

    public function assertAvailable(int $clusterId, Carbon $entryDate): void
    {
        $status = $this->getAvailability($clusterId, $entryDate);

        if (! $status['available']) {
            throw ValidationException::withMessages([
                'cluster_id' => 'Cluster penuh untuk periode kunjungan 72 jam ini.',
            ]);
        }
    }
}
