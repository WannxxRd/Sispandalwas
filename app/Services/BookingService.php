<?php

namespace App\Services;

use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use App\Models\BookingCluster;
use App\Models\BookingDiveSession;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(
        private ClusterAvailabilityService $clusterAvailability,
        private DiveSpotAvailabilityService $diveSpotAvailability,
    ) {}

    public function create(array $data, array $cartItems): Booking
    {
        return DB::transaction(function () use ($data, $cartItems) {
            $entryAt = Carbon::parse($data['entry_date'], 'Asia/Jayapura')->startOfDay();
            $exitAt = $entryAt->copy()->addHours(72);

            $this->clusterAvailability->assertAvailable($data['cluster_id'], $entryAt);

            foreach ($cartItems as $item) {
                $check = $this->diveSpotAvailability->sessionAvailability(
                    $item['session_id'],
                    Carbon::parse($item['session_date'], 'Asia/Jayapura'),
                    $item['divers']
                );

                if (! $check['available']) {
                    throw ValidationException::withMessages([
                        'cart' => 'Kuota sesi dive spot tidak tersedia.',
                    ]);
                }
            }

            $booking = Booking::create([
                'user_id' => $data['user_id'],
                'area_id' => $data['area_id'],
                'booking_number' => 'RA-'.strtoupper(Str::random(8)),
                'entry_date' => $entryAt->toDateString(),
                'entry_at' => $entryAt,
                'exit_at' => $exitAt,
                'passenger_count' => $data['passenger_count'],
                'pin_document_path' => $data['pin_document_path'],
                'pemkab_document_path' => $data['pemkab_document_path'],
                'status' => 'confirmed',
            ]);

            BookingCluster::create([
                'booking_id' => $booking->id,
                'cluster_id' => $data['cluster_id'],
            ]);

            foreach ($cartItems as $item) {
                BookingDiveSession::create([
                    'booking_id' => $booking->id,
                    'dive_spot_session_id' => $item['session_id'],
                    'session_date' => $item['session_date'],
                    'total_divers' => $item['divers'],
                ]);
            }

            Mail::to($booking->user->email)->send(new BookingConfirmationMail($booking->load([
                'area', 'bookingCluster.cluster', 'diveSessions.diveSpotSession.diveSpot',
            ])));

            return $booking;
        });
    }

    public function cancel(Booking $booking, ?string $reason = null): void
    {
        if (! $booking->canBeCancelled()) {
            throw ValidationException::withMessages([
                'booking' => 'Pembatalan hanya bisa dilakukan maksimal H-1 sebelum tanggal masuk.',
            ]);
        }

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now('Asia/Jayapura'),
            'cancellation_reason' => $reason,
        ]);
    }
}
