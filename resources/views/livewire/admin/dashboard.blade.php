<div>
    <h1 class="mb-6 text-2xl font-bold text-slate-800">Dashboard Admin</h1>
    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['label' => 'Total User', 'value' => $stats['users'], 'color' => 'bg-cyan-500'],
            ['label' => 'Total Area', 'value' => $stats['areas'], 'color' => 'bg-teal-500'],
            ['label' => 'Total Booking', 'value' => $stats['bookings'], 'color' => 'bg-orange-400'],
            ['label' => 'Booking Aktif', 'value' => $stats['confirmed'], 'color' => 'bg-blue-500'],
        ] as $stat)
            <div class="rounded-xl bg-white p-6 shadow">
                <p class="text-sm text-slate-500">{{ $stat['label'] }}</p>
                <p class="text-3xl font-bold text-slate-800">{{ $stat['value'] }}</p>
                <div class="mt-2 h-1 rounded {{ $stat['color'] }}"></div>
            </div>
        @endforeach
    </div>

    <div class="rounded-xl bg-white p-6 shadow">
        <h2 class="mb-4 text-lg font-bold">Dive Spot — Toggle Darurat</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b text-left"><th class="pb-2">Nama</th><th class="pb-2">Cluster</th><th class="pb-2">Status</th><th class="pb-2">Aksi</th></tr></thead>
                <tbody>
                    @foreach(\App\Models\DiveSpot::with('cluster.area')->limit(20)->get() as $spot)
                        <tr class="border-b">
                            <td class="py-2">{{ $spot->name }}</td>
                            <td>{{ $spot->cluster->area->name }} / {{ $spot->cluster->name }}</td>
                            <td><span class="{{ $spot->is_open ? 'text-green-600' : 'text-red-600' }}">{{ $spot->is_open ? 'Buka' : 'Tutup' }}</span></td>
                            <td><button wire:click="toggleDiveSpot({{ $spot->id }})" class="inline-flex items-center rounded-lg bg-gradient-to-r from-teal-400 to-emerald-500 px-3 py-1.5 text-xs font-semibold text-white hover:from-teal-500 hover:to-emerald-600 active:scale-95 transition-all shadow-sm">Toggle</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
