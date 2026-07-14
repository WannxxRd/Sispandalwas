<div>
    <h1 class="mb-6 text-2xl font-bold text-slate-800">Dashboard Admin</h1>

    {{-- Stats Cards --}}
    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
        ['label' => 'Total User', 'value' => $stats['users'], 'color' => 'bg-cyan-500', 'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />'],
        ['label' => 'Total Area', 'value' => $stats['areas'], 'color' => 'bg-teal-500', 'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />'],
        ['label' => 'Total Booking', 'value' => $stats['bookings'], 'color' => 'bg-orange-400', 'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />'],
        ['label' => 'Booking Aktif', 'value' => $stats['confirmed'], 'color' => 'bg-blue-500', 'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'],
        ] as $stat)
        <div class="rounded-xl bg-white p-6 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">{{ $stat['label'] }}</p>
                    <p class="text-3xl font-bold text-slate-800">{{ $stat['value'] }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl {{ $stat['color'] }} bg-opacity-10">
                    <svg class="h-6 w-6 {{ str_replace('bg-', 'text-', $stat['color']) }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $stat['icon'] !!}</svg>
                </div>
            </div>
            <div class="mt-3 h-1 rounded {{ $stat['color'] }}"></div>
        </div>
        @endforeach
    </div>

    {{-- Today's Schedule Header --}}
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-800">📅 Jadwal Booking Hari Ini</h2>
            <p class="text-sm text-slate-500">{{ $now->translatedFormat('l, d F Y') }} — Zona Waktu WIT (Asia/Jayapura)</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Aktif: {{ $activeTodayCount }}
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                Baru Hari Ini: {{ $newTodayCount }}
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                Habis 72 Jam: {{ $expiredTodayCount }}
            </span>
        </div>
    </div>

    {{-- Today Bookings Table --}}
    <div class="rounded-xl bg-white shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3">No. Booking</th>
                        <th class="px-5 py-3">Pengguna</th>
                        <th class="px-5 py-3">Area / Cluster</th>
                        <th class="px-5 py-3">Masuk</th>
                        <th class="px-5 py-3">Keluar (72 Jam)</th>
                        <th class="px-5 py-3">Penumpang</th>
                        <th class="px-5 py-3">Status Jadwal</th>
                        <th class="px-5 py-3">Status Booking</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($todayBookings as $booking)
                    <tr class="transition hover:bg-slate-50/60
                            {{ $booking->schedule_status === 'expired' ? 'bg-red-50/40' : '' }}
                            {{ $booking->schedule_status === 'active' ? 'bg-emerald-50/30' : '' }}">
                        {{-- Booking Number --}}
                        <td class="px-5 py-3">
                            <span class="font-mono text-xs font-semibold text-slate-700">{{ $booking->booking_number }}</span>
                            @if($booking->created_at->isToday())
                            <span class="ml-1.5 inline-flex items-center rounded-full bg-blue-100 px-1.5 py-0.5 text-[10px] font-bold text-blue-700">BARU</span>
                            @endif
                        </td>

                        {{-- User --}}
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <div class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400 to-blue-500 text-[10px] font-bold text-white">
                                    {{ strtoupper(substr($booking->user->name ?? '?', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-700">{{ $booking->user->name ?? '-' }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $booking->user->phone ?? '' }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Area / Cluster --}}
                        <td class="px-5 py-3">
                            <p class="text-xs font-semibold text-slate-700">{{ $booking->area->name ?? '-' }}</p>
                            @if($booking->bookingCluster?->cluster)
                            <p class="text-[10px] text-slate-400">{{ $booking->bookingCluster->cluster->name }}</p>
                            @endif
                        </td>

                        {{-- Entry --}}
                        <td class="px-5 py-3">
                            <p class="text-xs font-semibold text-slate-700">{{ $booking->entry_at->format('d/m/Y') }}</p>
                            <p class="text-[10px] text-slate-400">{{ $booking->entry_at->format('H:i') }} WIT</p>
                        </td>

                        {{-- Exit --}}
                        <td class="px-5 py-3">
                            <p class="text-xs font-semibold text-slate-700">{{ $booking->exit_at->format('d/m/Y') }}</p>
                            <p class="text-[10px] text-slate-400">{{ $booking->exit_at->format('H:i') }} WIT</p>
                        </td>

                        {{-- Passengers --}}
                        <td class="px-5 py-3 text-center">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-600">{{ $booking->passenger_count }}</span>
                        </td>

                        {{-- Schedule Status (72h) --}}
                        <td class="px-5 py-3">
                            @if($booking->schedule_status === 'active')
                            <div>
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Sedang Aktif
                                </span>
                                @if(isset($booking->remaining_hours))
                                <p class="mt-1 text-[10px] text-emerald-600">Sisa {{ $booking->remaining_hours }} jam</p>
                                @endif
                            </div>
                            @elseif($booking->schedule_status === 'expired')
                            <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Habis 72 Jam
                            </span>
                            @elseif($booking->schedule_status === 'upcoming')
                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Belum Mulai
                            </span>
                            @endif
                        </td>

                        {{-- Booking Status --}}
                        <td class="px-5 py-3">
                            @if($booking->status === 'confirmed')
                            <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">Confirmed</span>
                            @elseif($booking->status === 'pending')
                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Pending</span>
                            @endif
                        </td>
                    </tr>

                    {{-- Dive Sessions Sub-Row --}}
                    @if($booking->diveSessions->isNotEmpty())
                    <tr class="bg-slate-50/50">
                        <td colspan="8" class="px-5 py-2">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-[10px] font-semibold uppercase text-slate-400 tracking-wider">Sesi Dive:</span>
                                @foreach($booking->diveSessions as $ds)
                                <span class="inline-flex items-center gap-1 rounded-lg bg-white border border-slate-200 px-2 py-1 text-[10px] text-slate-600 shadow-sm">
                                    <svg class="h-3 w-3 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $ds->diveSpotSession?->diveSpot?->name ?? '-' }}
                                    <span class="text-slate-400">•</span>
                                    {{ $ds->session_date?->format('d/m') }}
                                    <span class="text-slate-400">•</span>
                                    {{ $ds->diveSpotSession?->timeLabel() ?? '-' }}
                                    <span class="text-slate-400">•</span>
                                    <span class="font-semibold">{{ $ds->total_divers }} diver</span>
                                </span>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                                    <svg class="h-8 w-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <p class="text-sm text-slate-400">Tidak ada jadwal booking hari ini</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>