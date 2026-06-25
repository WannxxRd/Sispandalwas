<div>
    {{-- Header Bar --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-1">
        <h1 class="text-2xl font-bold text-slate-800">Kelola Dive Spot</h1>
        <div class="flex flex-wrap items-center gap-6">
            <div class="flex items-center gap-2">
                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z" />
                </svg>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama atau deskripsi..."
                    class="px-3 py-2 rounded-lg border border-slate-300 text-sm w-64 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <button wire:click="openBulkForm"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2 text-sm font-semibold text-white shadow active:scale-95 transition-all">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                </svg>
                Bulk Tambah
            </button>
            <button wire:click="openForm"
                class="inline-flex items-center gap-2 rounded-lg bg-gray-500 px-4 py-2 text-sm font-semibold text-white shadow active:scale-95 transition-all">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Dive Spot
            </button>
        </div>
    </div>

    {{-- Bulk Form --}}
    @if($showBulkForm)
    <div class="mb-6 rounded-xl bg-white border border-purple-200 p-6 shadow-sm">
        <h2 class="mb-2 text-lg font-bold text-slate-800 flex items-center gap-2">
            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-purple-100 text-purple-600 text-sm">📦</span>
            Tambah Bulk Dive Spot
        </h2>
        <p class="mb-5 text-sm text-slate-500">Pilih area untuk otomatis membuat dive spot berdasarkan cluster yang ada.</p>
        <form wire:submit="saveBulk" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Pilih Area</label>
                <div class="max-h-64 overflow-y-auto rounded-lg border border-slate-200 p-3 space-y-2">
                    @forelse($areas as $area)
                    @if($area->clusters()->where('is_active', true)->count() > 0)
                    <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 cursor-pointer">
                        <input type="checkbox" wire:model="selectedAreas" value="{{ $area->id }}" class="rounded border-slate-300 text-purple-600">
                        <span class="text-sm font-medium text-slate-700">{{ $area->name }}</span>
                        <span class="text-xs text-slate-400">({{ $area->clusters()->where('is_active', true)->count() }} cluster)</span>
                    </label>
                    @endif
                    @empty
                    <p class="text-sm text-slate-400 py-2">Tidak ada area dengan cluster aktif.</p>
                    @endforelse
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="rounded-lg bg-gradient-to-r from-purple-500 to-fuchsia-600 px-5 py-2 text-sm font-semibold text-white shadow hover:from-purple-600 hover:to-fuchsia-700 active:scale-95 transition-all">
                    Proses
                </button>
                <button type="button" wire:click="closeBulkForm"
                    class="rounded-lg border border-slate-300 bg-gradient-to-r from-slate-50 to-slate-100 px-5 py-2 text-sm font-semibold text-slate-600 hover:from-slate-100 hover:to-slate-200 active:scale-95 transition-all shadow-sm">
                    Batal
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- Form Tambah/Edit --}}
    @if($showForm)
    <div class="mb-6 rounded-xl bg-white border border-slate-200 p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-bold text-slate-800 flex items-center gap-2">
            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600 text-sm">
                {{ $editingId ? '✏️' : '+' }}
            </span>
            {{ $editingId ? 'Edit' : 'Tambah' }} Dive Spot
        </h2>
        <form wire:submit="save" class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Cluster</label>
                <select wire:model="cluster_id"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('cluster_id') border-red-500 @enderror">
                    <option value="">Pilih Cluster</option>
                    @foreach($clusters as $cluster)
                    <option value="{{ $cluster->id }}">{{ $cluster->area->name }} — {{ $cluster->name }}</option>
                    @endforeach
                </select>
                @error('cluster_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Dive Spot</label>
                <input type="text" wire:model="name"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('name') border-red-500 @enderror">
                @error('name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea wire:model="description" rows="3"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('description') border-red-500 @enderror"></textarea>
                @error('description') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2 flex gap-3 pt-2">
                <button type="submit"
                    class="rounded-lg bg-gradient-to-r from-teal-500 to-emerald-600 px-5 py-2 text-sm font-semibold text-white shadow hover:from-teal-600 hover:to-emerald-700 active:scale-95 transition-all">
                    Simpan
                </button>
                <button type="button" wire:click="closeForm"
                    class="rounded-lg border border-slate-300 bg-gradient-to-r from-slate-50 to-slate-100 px-5 py-2 text-sm font-semibold text-slate-600 hover:from-slate-100 hover:to-slate-200 active:scale-95 transition-all shadow-sm">
                    Batal
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- Table --}}
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gradient-to-r from-teal-50 to-blue-50 border-b border-slate-200">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Nama Dive Spot</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Area / Cluster</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Status Buka</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Aktif</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($diveSpots as $spot)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3 font-medium text-slate-800">{{ $spot->name }}</td>
                    <td class="px-5 py-3">
                        <div class="text-slate-700">{{ $spot->cluster->area->name }}</div>
                        <div class="text-xs text-slate-400">{{ $spot->cluster->name }}</div>
                    </td>
                    <td class="px-5 py-3">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold
                                {{ $spot->is_open ? 'bg-sky-100 text-sky-700' : 'bg-orange-100 text-orange-700' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $spot->is_open ? 'bg-sky-500' : 'bg-orange-500' }}"></span>
                            {{ $spot->is_open ? 'Buka' : 'Tutup' }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold
                                {{ $spot->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $spot->is_active ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                            {{ $spot->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2 flex-wrap">
                            <button wire:click="edit({{ $spot->id }})"
                                class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-blue-500 to-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:from-blue-600 hover:to-indigo-700 active:scale-95 transition-all shadow-sm">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </button>
                            <button wire:click="toggleOpen({{ $spot->id }})"
                                class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-cyan-400 to-blue-500 px-3 py-1.5 text-xs font-semibold text-white hover:from-cyan-500 hover:to-blue-600 active:scale-95 transition-all shadow-sm">
                                {{ $spot->is_open ? 'Tutup' : 'Buka' }}
                            </button>
                            <button wire:click="toggleActive({{ $spot->id }})"
                                class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-amber-400 to-orange-500 px-3 py-1.5 text-xs font-semibold text-white hover:from-amber-500 hover:to-orange-600 active:scale-95 transition-all shadow-sm">
                                {{ $spot->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                            <button wire:click="delete({{ $spot->id }})" wire:confirm="Yakin ingin menghapus dive spot ini?"
                                class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-red-500 to-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:from-red-600 hover:to-rose-700 active:scale-95 transition-all shadow-sm">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-slate-400">
                        <svg class="mx-auto h-10 w-10 mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11.5a3 3 0 100-6 3 3 0 000 6zM12 21s8-4.5 8-10.5A8 8 0 104 10.5C4 16.5 12 21 12 21z" />
                        </svg>
                        Tidak ada dive spot ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $diveSpots->links() }}</div>
</div>