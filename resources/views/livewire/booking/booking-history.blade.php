<div>
    <h1 class="mb-6 text-2xl font-bold text-teal-800">Riwayat Pesanan</h1>

    @forelse($bookings as $booking)
        <div class="mb-4 rounded-2xl bg-white p-6 shadow-lg">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-lg font-bold text-teal-800">{{ $booking->booking_number }}</p>
                    <p class="text-sm text-cyan-600">{{ $booking->area->name }}</p>
                    <p class="text-sm">Tanggal Masuk: {{ $booking->entry_date->format('d M Y') }} — {{ $booking->exit_at->format('d M Y H:i') }} WIT</p>
                    <p class="text-sm">Penumpang: {{ $booking->passenger_count }} | Cluster: {{ $booking->bookingCluster?->cluster?->name ?? '-' }}</p>
                    <span class="mt-2 inline-block rounded-full px-3 py-1 text-xs font-semibold
                        {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}
                        {{ $booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                        {{ strtoupper($booking->status) }}
                    </span>
                </div>
                <div>
                    @if($booking->canBeCancelled())
                        <button wire:click="$set('cancelBookingId', {{ $booking->id }})" class="rounded-lg bg-red-100 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-200">Batalkan</button>
                    @else
                        <button disabled class="cursor-not-allowed rounded-lg bg-slate-100 px-4 py-2 text-sm text-slate-400">Batal (H-1 lewat)</button>
                    @endif
                </div>
            </div>

            @if($booking->diveSessions->count())
                <div class="mt-4 border-t border-cyan-100 pt-4">
                    <p class="mb-2 text-sm font-semibold text-teal-700">Sesi Dive Spot:</p>
                    <ul class="space-y-1 text-sm text-slate-600">
                        @foreach($booking->diveSessions as $session)
                            <li>• {{ $session->diveSpotSession->diveSpot->name }} — {{ $session->diveSpotSession->timeLabel() }} ({{ $session->total_divers }} penyelam)</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @empty
        <div class="rounded-2xl bg-white p-12 text-center shadow-lg">
            <p class="text-slate-500">Belum ada riwayat booking.</p>
            <a href="{{ route('home') }}" class="mt-4 inline-block rounded-xl bg-cyan-500 px-6 py-3 font-semibold text-white">Mulai Booking</a>
        </div>
    @endforelse

    @if($cancelBookingId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-6">
                <h3 class="mb-4 font-bold text-teal-800">Konfirmasi Pembatalan</h3>
                <textarea wire:model="cancelReason" placeholder="Alasan pembatalan (opsional)" class="mb-4 w-full rounded-lg border px-3 py-2"></textarea>
                <div class="flex gap-3">
                    <button wire:click="cancelBooking" class="flex-1 rounded-lg bg-red-500 py-2 text-white">Ya, Batalkan</button>
                    <button wire:click="$set('cancelBookingId', null)" class="flex-1 rounded-lg border py-2">Tidak</button>
                </div>
            </div>
        </div>
    @endif
</div>
