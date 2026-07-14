<div>
    {{-- Header Bar --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-slate-800">Kelola Admin</h1>
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2">
                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z" />
                </svg>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama atau email..."
                    class="px-3 py-2 rounded-lg border border-slate-300 text-sm w-64 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>
            <button wire:click="openForm"
                class="inline-flex items-center gap-2 rounded-lg bg-cyan-500 px-4 py-2 text-sm font-semibold text-black shadow hover:from-cyan-600 hover:to-blue-700 active:scale-95 transition-all">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Admin
            </button>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="mb-4 flex items-center gap-2 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-emerald-800 text-sm">
        <svg class="h-4 w-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 flex items-center gap-2 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">
        <svg class="h-4 w-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12A9 9 0 113 12a9 9 0 0118 0z"/>
        </svg>
        {{ session('error') }}
    </div>
    @endif

    {{-- Form Tambah/Edit --}}
    @if($showForm)
    <div class="mb-6 rounded-xl bg-white border border-slate-200 p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-bold text-slate-800 flex items-center gap-2">
            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600 text-sm">
                {{ $editingId ? '✏️' : '+' }}
            </span>
            {{ $editingId ? 'Edit' : 'Tambah' }} Admin
        </h2>
        <form wire:submit="save" class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Admin</label>
                <input type="text" wire:model="name"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('name') border-red-500 @enderror">
                @error('name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" wire:model="email"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('email') border-red-500 @enderror">
                @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Password
                    @if($editingId)
                    <span class="text-xs text-slate-400">(Kosongkan jika tidak ingin diubah)</span>
                    @endif
                </label>
                <input type="password" wire:model="password"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('password') border-red-500 @enderror">
                @error('password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            {{-- Hak Akses Menu --}}
            <div class="md:col-span-2">
                <div class="rounded-xl border border-indigo-100 bg-indigo-50/60 p-4">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="text-sm font-semibold text-indigo-800 flex items-center gap-1.5">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Hak Akses Menu
                        </span>
                        {{-- Full Access Toggle --}}
                        <label class="flex items-center gap-2 cursor-pointer">
                            <div class="relative">
                                <input type="checkbox" wire:model.live="isFullAccess" class="sr-only peer" id="fullAccessToggle">
                                <div class="w-10 h-5 bg-slate-300 rounded-full peer peer-checked:bg-indigo-500 transition-colors"></div>
                                <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                            </div>
                            <span class="text-xs font-medium {{ $isFullAccess ? 'text-indigo-700' : 'text-slate-500' }}">
                                Akses Penuh
                            </span>
                        </label>
                    </div>

                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach($permissionList as $key => $label)
                        <label class="flex items-center gap-2 rounded-lg border {{ in_array($key, $permissions) ? 'border-indigo-300 bg-white shadow-sm' : 'border-slate-200 bg-white/60' }} px-3 py-2 cursor-pointer hover:border-indigo-300 transition-colors">
                            <input type="checkbox"
                                wire:model.live="permissions"
                                value="{{ $key }}"
                                class="h-3.5 w-3.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-400">
                            <span class="text-xs font-medium text-slate-700">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>

                    @if(! $isFullAccess && count($permissions) === 0)
                    <p class="mt-2 text-xs text-amber-600 flex items-center gap-1">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/></svg>
                        Pilih minimal satu menu agar admin dapat login ke panel.
                    </p>
                    @endif
                </div>
            </div>

            <div class="md:col-span-2 flex gap-3 pt-2">
                <button type="submit"
                    class="rounded-lg bg-gradient-to-r from-emerald-500 to-teal-600 px-5 py-2 text-sm font-semibold text-white shadow hover:from-emerald-600 hover:to-teal-700 active:scale-95 transition-all">
                    Simpan
                </button>
                <button type="button" wire:click="closeForm"
                    class="btn btn-warning rounded-lg border border-slate-300 bg-gradient-to-r from-slate-100 to-slate-200 px-5 py-2 text-sm font-semibold text-slate-600 hover:from-slate-200 hover:to-slate-300 active:scale-95 transition-all shadow-sm">
                    Batal
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- Form Ubah Password --}}
    @if($showPasswordForm)
    <div class="mb-6 rounded-xl bg-white border border-amber-200 p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-bold text-slate-800 flex items-center gap-2">
            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-amber-100 text-amber-600 text-sm">🔑</span>
            Ubah Password Admin
        </h2>
        <form wire:submit="changePassword" class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                <input type="password" wire:model="newPassword"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 @error('newPassword') border-red-500 @enderror">
                @error('newPassword') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password Baru</label>
                <input type="password" wire:model="newPasswordConfirm"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 @error('newPasswordConfirm') border-red-500 @enderror">
                @error('newPasswordConfirm') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2 flex gap-3 pt-2">
                <button type="submit"
                    class="rounded-lg bg-gradient-to-r from-teal-500 to-emerald-600 px-5 py-2 text-sm font-semibold text-white shadow hover:from-teal-600 hover:to-emerald-700 active:scale-95 transition-all">
                    Ubah Password
                </button>
                <button type="button" wire:click="closePasswordForm"
                    class="rounded-lg border border-slate-300 bg-gradient-to-r from-slate-100 to-slate-200 px-5 py-2 text-sm font-semibold text-slate-600 hover:from-slate-200 hover:to-slate-300 active:scale-95 transition-all shadow-sm">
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
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide cursor-pointer select-none group"
                        wire:click="sort('name')">
                        <div class="flex items-center gap-1.5 {{ $sortBy === 'name' || $sortBy === '' ? 'text-teal-700' : 'text-slate-500' }}">
                            Nama
                            @if(($sortBy === 'name' || $sortBy === '') && $sortDir === 'asc')
                                <svg class="h-3.5 w-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                            @elseif(($sortBy === 'name' || $sortBy === '') && $sortDir === 'desc')
                                <svg class="h-3.5 w-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            @else
                                <svg class="h-3.5 w-3.5 text-slate-300 group-hover:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4"/></svg>
                            @endif
                        </div>
                    </th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide cursor-pointer select-none group"
                        wire:click="sort('email')">
                        <div class="flex items-center gap-1.5 {{ $sortBy === 'email' ? 'text-teal-700' : 'text-slate-500' }}">
                            Email
                            @if($sortBy === 'email' && $sortDir === 'asc')
                                <svg class="h-3.5 w-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                            @elseif($sortBy === 'email' && $sortDir === 'desc')
                                <svg class="h-3.5 w-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                            @else
                                <svg class="h-3.5 w-3.5 text-slate-300 group-hover:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4"/></svg>
                            @endif
                        </div>
                    </th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Akses</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($admins as $admin)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3 font-medium text-slate-800">{{ $admin->name }}</td>
                    <td class="px-5 py-3 text-slate-600">{{ $admin->email }}</td>
                    <td class="px-5 py-3">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold
                                {{ $admin->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $admin->is_active ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                            {{ $admin->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        @if($admin->admin_permissions === null)
                            <span class="inline-flex items-center gap-1 rounded-full bg-indigo-100 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                                <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                Akses Penuh
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600" title="{{ implode(', ', $admin->admin_permissions) }}">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                {{ count($admin->admin_permissions) }} menu
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2 flex-wrap">
                            <button wire:click="edit({{ $admin->id }})"
                                class="inline-flex items-center gap-1 rounded-lg bg-blue-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-600 active:scale-95 transition-all shadow-sm">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </button>
                            <button wire:click="openPasswordForm({{ $admin->id }})"
                                class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-cyan-400 to-blue-500 px-3 py-2 text-xs font-semibold text-white hover:from-cyan-500 hover:to-blue-600 active:scale-95 transition-all shadow-sm">
                                🔑 Password
                            </button>
                            <button wire:click="toggleActive({{ $admin->id }})"
                                class="inline-flex items-center gap-1 rounded-lg bg-green-400 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-600 active:scale-95 transition-all shadow-sm">
                                Toggle Status
                            </button>
                            <button wire:click="delete({{ $admin->id }})" wire:confirm="Yakin ingin menghapus admin ini?"
                                class="inline-flex items-center gap-1 rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:from-red-600 hover:to-rose-700 active:scale-95 transition-all shadow-sm">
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20v-2a4 4 0 00-3-3.87M9 20v-2a4 4 0 013-3.87M12 7a4 4 0 110-8 4 4 0 010 8z" />
                        </svg>
                        Tidak ada data admin ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $admins->links() }}</div>
</div>