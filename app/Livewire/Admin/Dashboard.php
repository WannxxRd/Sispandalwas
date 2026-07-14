<?php

namespace App\Livewire\Admin;

use App\Models\Area;
use App\Models\Booking;
use App\Models\DiveSpot;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        $now = Carbon::now('Asia/Jayapura');
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();

        $stats = [
            'users' => User::where('role', '!=', 'super_admin')->count(),
            'areas' => Area::count(),
            'bookings' => Booking::count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
        ];

        // Bookings whose 72h window overlaps with today
        $todayBookings = Booking::query()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('entry_at', '<=', $todayEnd)
            ->where('exit_at', '>=', $todayStart)
            ->with([
                'user',
                'area',
                'bookingCluster.cluster',
                'diveSessions.diveSpotSession.diveSpot',
            ])
            ->orderBy('entry_at')
            ->get()
            ->map(function (Booking $booking) use ($now) {
                // Determine status label for 72h window
                if ($now->lt($booking->entry_at)) {
                    $booking->schedule_status = 'upcoming'; // belum mulai hari ini
                } elseif ($now->gt($booking->exit_at)) {
                    $booking->schedule_status = 'expired';  // sudah lewat 72 jam
                } else {
                    $booking->schedule_status = 'active';   // sedang aktif
                }

                // Calculate remaining hours
                if ($booking->schedule_status === 'active') {
                    $booking->remaining_hours = (int) $now->diffInHours($booking->exit_at, false);
                }

                return $booking;
            });

        // Also get bookings created today (new bookings)
        $newTodayCount = Booking::whereDate('created_at', $now->toDateString())->count();
        $expiredTodayCount = $todayBookings->where('schedule_status', 'expired')->count();
        $activeTodayCount = $todayBookings->where('schedule_status', 'active')->count();

        return view('livewire.admin.dashboard', compact(
            'stats',
            'todayBookings',
            'newTodayCount',
            'expiredTodayCount',
            'activeTodayCount',
            'now',
        ));
    }

    public function toggleDiveSpot(int $id): void
    {
        $spot = DiveSpot::findOrFail($id);
        $spot->update(['is_open' => ! $spot->is_open]);
        session()->flash('success', 'Status dive spot diperbarui.');
    }
}
