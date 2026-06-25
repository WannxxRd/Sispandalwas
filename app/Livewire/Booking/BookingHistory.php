<?php

namespace App\Livewire\Booking;

use App\Services\BookingService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class BookingHistory extends Component
{
    public ?int $cancelBookingId = null;

    public string $cancelReason = '';

    public function cancelBooking(BookingService $bookingService): void
    {
        $booking = Auth::user()->bookings()->findOrFail($this->cancelBookingId);

        $bookingService->cancel($booking, $this->cancelReason ?: null);

        $this->cancelBookingId = null;
        $this->cancelReason = '';
        session()->flash('success', 'Booking berhasil dibatalkan.');
    }

    public function render()
    {
        $bookings = Auth::user()->bookings()
            ->with(['area', 'bookingCluster.cluster', 'diveSessions.diveSpotSession.diveSpot'])
            ->latest()
            ->get();

        return view('livewire.booking.booking-history', compact('bookings'));
    }
}
