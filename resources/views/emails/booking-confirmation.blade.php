<x-mail::message>
# Konfirmasi Booking Raja Ampat

Terima kasih! Booking Anda telah dikonfirmasi.

**Nomor Booking:** {{ $booking->booking_number }}
**Area:** {{ $booking->area->name }}
**Tanggal Masuk:** {{ $booking->entry_date->format('d M Y') }}
**Durasi:** 72 jam (sampai {{ $booking->exit_at->format('d M Y H:i') }} WIT)
**Penumpang:** {{ $booking->passenger_count }}
**Cluster:** {{ $booking->bookingCluster?->cluster?->name ?? '-' }}

@if($booking->diveSessions->count())
## Sesi Dive Spot
@foreach($booking->diveSessions as $session)
- {{ $session->diveSpotSession->diveSpot->name }} — {{ $session->diveSpotSession->timeLabel() }} ({{ $session->total_divers }} penyelam)
@endforeach
@endif

Salam,<br>
{{ config('app.name') }}
</x-mail::message>
