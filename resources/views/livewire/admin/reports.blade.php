<div>
    {{-- Title Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Laporan</h1>
    </div>

    {{-- Filter Card --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4 flex-1">
                {{-- Cluster Dropdown --}}
                <div class="min-w-[200px] flex-1 sm:flex-initial">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Cluster</label>
                    <select wire:model="tempCluster"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400">
                        <option value="">- Semua Cluster -</option>
                        @foreach($clusters as $cluster)
                            <option value="{{ $cluster->id }}">{{ $cluster->name }} ({{ $cluster->area->name }})</option>
                        @endforeach
                    </select>
                </div>

                {{-- Dari Tanggal --}}
                <div class="min-w-[160px] flex-1 sm:flex-initial">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Dari Tanggal</label>
                    <input type="date" wire:model="tempStartDate"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400">
                </div>

                {{-- Sampai Tanggal --}}
                <div class="min-w-[160px] flex-1 sm:flex-initial">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Sampai Tanggal</label>
                    <input type="date" wire:model="tempEndDate"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400">
                </div>
            </div>

            {{-- Action Buttons on the Right --}}
            <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                <button wire:click="applyFilter"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-purple-600 bg-white px-4 py-2 text-sm font-semibold text-purple-600 shadow-sm hover:bg-purple-50 active:scale-95 transition-all">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Tampilkan
                </button>
                <button wire:click="exportExcel"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-emerald-600 bg-white px-4 py-2 text-sm font-semibold text-emerald-600 shadow-sm hover:bg-emerald-50 active:scale-95 transition-all">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-7m3 7v-4m3 4H8m-4 6h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Excel
                </button>
                <button wire:click="exportPdf"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-red-600 bg-white px-4 py-2 text-sm font-semibold text-red-600 shadow-sm hover:bg-red-50 active:scale-95 transition-all">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    PDF
                </button>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide text-center" style="width: 6%;">NO</th>
                    <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide" style="width: 14%;">CLUSTER</th>
                    <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide" style="width: 18%;">NAMA</th>
                    <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide" style="width: 22%;">NAMA OPERATOR</th>
                    <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide" style="width: 12%;">TGL MASUK</th>
                    <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide" style="width: 12%;">TGL KELUAR</th>
                    <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wide" style="width: 16%;">DIVE SPOT / JAM</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($bookings as $index => $booking)
                    <tr class="hover:bg-slate-50 transition-colors align-top">
                        <td class="px-5 py-4 text-center text-slate-600">
                            {{ ($bookings->currentPage() - 1) * $bookings->perPage() + $index + 1 }}
                        </td>
                        <td class="px-5 py-4 text-slate-700 font-medium">
                            {{ $booking->bookingCluster?->cluster?->name ?? '-' }}
                        </td>
                        <td class="px-5 py-4 text-slate-800 font-medium">
                            {{ $booking->user->displayName() }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="text-slate-800 font-medium">{{ $booking->user->getOperatorName() }}</div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ $booking->user->phone ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-4 text-slate-600 font-medium">
                            {{ $booking->entry_date->format('d-m-Y') }}
                        </td>
                        <td class="px-5 py-4 text-slate-600 font-medium">
                            {{ $booking->exit_at ? $booking->exit_at->format('d-m-Y') : '-' }}
                        </td>
                        <td class="px-5 py-4">
                            @foreach($booking->diveSessions as $session)
                                <div class="mb-2 last:mb-0">
                                    <div class="text-slate-800 font-medium">{{ $session->diveSpotSession->diveSpot->name }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5">
                                        {{ substr($session->diveSpotSession->start_time, 0, 5) }}-{{ substr($session->diveSpotSession->end_time, 0, 5) }}
                                    </div>
                                </div>
                            @endforeach
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                            <svg class="mx-auto h-10 w-10 mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Tidak ada data pemesanan ditemukan untuk kriteria pencarian ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $bookings->links() }}
    </div>

    {{-- Footer --}}
    <div class="mt-8 text-xs text-slate-400">
        &copy; 2026 SISPANDALWAS
    </div>
</div>
