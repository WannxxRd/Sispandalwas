<?php

namespace App\Services;

use App\Models\BookingDiveSession;
use App\Models\DiveSpotSession;
use Carbon\Carbon;

class DiveSpotAvailabilityService
{
    public function sessionAvailability(
        int $diveSpotSessionId,
        Carbon $sessionDate,
        int $requestedDivers
    ): array {
        $session = DiveSpotSession::with('diveSpot')->findOrFail($diveSpotSessionId);
        $spot = $session->diveSpot;

        if (! $spot->is_active || ! $spot->is_open || ! $session->is_active) {
            return [
                'available' => false,
                'remaining' => 0,
                'booked' => 0,
                'max' => $session->max_divers ?? 10,
                'reason' => 'closed',
            ];
        }

        $booked = BookingDiveSession::query()
            ->where('dive_spot_session_id', $diveSpotSessionId)
            ->whereDate('session_date', $sessionDate->toDateString())
            ->whereHas('booking', fn ($q) => $q->whereIn('status', ['pending', 'confirmed']))
            ->sum('total_divers');

        $max = $session->max_divers ?? 10;
        $remaining = max(0, $max - (int) $booked);

        return [
            'available' => $remaining >= $requestedDivers,
            'remaining' => $remaining,
            'booked' => (int) $booked,
            'max' => $max,
            'reason' => $remaining >= $requestedDivers ? null : 'full',
        ];
    }
}
