<div class="max-w-4xl mx-auto space-y-8">
    {{-- Page Header --}}
    <div class="text-center">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-sky-600 to-cyan-600 bg-clip-text text-transparent">Profil Saya</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola informasi akun dan pengaturan Anda</p>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 text-sm">
        <svg class="h-4 w-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Pending Deletion Banner --}}
    @if($user->hasDeletionRequest())
    <div class="rounded-xl border-2 border-amber-300 bg-amber-50 p-4">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0 mt-0.5">
                <svg class="h-5 w-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12A9 9 0 113 12a9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-amber-800">Permintaan Penghapusan Akun Sedang Diproses</h3>
                <p class="text-sm text-amber-700 mt-1">
                    Anda telah mengajukan penghapusan akun pada <strong>{{ $user->deletion_requested_at->translatedFormat('d F Y, H:i') }} WIT</strong>.
                    Permintaan ini sedang menunggu persetujuan dari admin.
                </p>
                <button wire:click="cancelDeletionRequest"
                    class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-amber-400 bg-white px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-50 transition-all active:scale-95">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Batalkan Permintaan
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- Profile Card --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        {{-- Card Header with gradient --}}
        <div class="relative bg-gradient-to-r from-sky-500 via-cyan-500 to-emerald-500 px-6 py-8">
            <div class="flex items-center gap-4">
                {{-- Avatar --}}
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white/20 backdrop-blur-sm border-2 border-white/30 text-2xl font-bold text-white shadow-lg">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">{{ $user->displayName() }}</h2>
                    <p class="text-sm text-white/80">{{ $user->email }}</p>
                    <div class="mt-1 flex items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-white/20 backdrop-blur-sm px-2.5 py-0.5 text-xs font-semibold text-white">
                            {{ $user->role === 'boat' ? '⛵ Kapal (LOB)' : '🏠 Landbase' }}
                        </span>
                        @if($user->is_active)
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-400/30 backdrop-blur-sm px-2.5 py-0.5 text-xs font-semibold text-white">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                            Aktif
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Edit Profile --}}
        <form wire:submit="saveProfile" class="p-6 space-y-6">
            <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <svg class="h-5 w-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Informasi Dasar
            </h3>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" wire:model="name"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-sky-400 transition @error('name') border-red-500 @enderror">
                    @error('name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                    <input type="email" wire:model="email"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-sky-400 transition @error('email') border-red-500 @enderror">
                    @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Telepon</label>
                    <input type="text" wire:model="phone"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-sky-400 transition @error('phone') border-red-500 @enderror">
                    @error('phone') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Boat Profile --}}
            @if($user->isBoat() && $user->boatProfile)
            <div class="rounded-xl border border-blue-100 bg-blue-50/50 p-5">
                <h4 class="text-sm font-bold text-blue-800 mb-4 flex items-center gap-1.5">
                    ⛵ Informasi Kapal
                </h4>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label class="block text-xs font-medium text-blue-700 mb-1">Nama Kapal</label>
                        <input type="text" wire:model="boatName"
                            class="w-full rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('boatName') border-red-500 @enderror">
                        @error('boatName') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-blue-700 mb-1">Nama Operator</label>
                        <input type="text" wire:model="operatorName"
                            class="w-full rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('operatorName') border-red-500 @enderror">
                        @error('operatorName') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-blue-700 mb-1">Jumlah Penumpang Saat Ini</label>
                        <input type="number" wire:model="currentPassengers" min="0"
                            class="w-full rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 @error('currentPassengers') border-red-500 @enderror">
                        @error('currentPassengers') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            @endif

            {{-- Landbase Profile --}}
            @if($user->isLandbase() && $user->landbaseProfile)
            <div class="rounded-xl border border-violet-100 bg-violet-50/50 p-5">
                <h4 class="text-sm font-bold text-violet-800 mb-4 flex items-center gap-1.5">
                    🏠 Informasi Homestay
                </h4>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label class="block text-xs font-medium text-violet-700 mb-1">Nama Homestay</label>
                        <input type="text" wire:model="homestayName"
                            class="w-full rounded-lg border border-violet-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('homestayName') border-red-500 @enderror">
                        @error('homestayName') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-violet-700 mb-1">Nama Operator</label>
                        <input type="text" wire:model="landbaseOperatorName"
                            class="w-full rounded-lg border border-violet-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('landbaseOperatorName') border-red-500 @enderror">
                        @error('landbaseOperatorName') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-violet-700 mb-1">Kapasitas Tamu Maksimal</label>
                        <input type="number" wire:model="maxGuests" min="0"
                            class="w-full rounded-lg border border-violet-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400 @error('maxGuests') border-red-500 @enderror">
                        @error('maxGuests') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            @endif

            <div class="flex justify-end">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-sky-500 to-cyan-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-sky-200 hover:from-sky-600 hover:to-cyan-700 active:scale-95 transition-all">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Change Password Card --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="p-6 space-y-5">
            <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <svg class="h-5 w-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Ubah Password
            </h3>

            <form wire:submit="changePassword" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password Saat Ini</label>
                    <input type="password" wire:model="currentPassword"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 transition @error('currentPassword') border-red-500 @enderror">
                    @error('currentPassword') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Password Baru</label>
                        <input type="password" wire:model="newPassword"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 transition @error('newPassword') border-red-500 @enderror">
                        @error('newPassword') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" wire:model="newPasswordConfirm"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 transition @error('newPasswordConfirm') border-red-500 @enderror">
                        @error('newPasswordConfirm') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-orange-200 hover:from-amber-500 hover:to-orange-600 active:scale-95 transition-all">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                        Ubah Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Danger Zone --}}
    @if(!$user->hasDeletionRequest())
    <div class="rounded-2xl border-2 border-red-200 bg-red-50/50 shadow-sm overflow-hidden">
        <div class="p-6">
            <h3 class="text-lg font-bold text-red-700 flex items-center gap-2">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
                Zona Berbahaya
            </h3>
            <p class="mt-2 text-sm text-red-600/80">
                Tindakan ini bersifat permanen dan tidak dapat dibatalkan setelah disetujui oleh admin.
            </p>
            <button wire:click="openDeletionModal"
                class="mt-4 inline-flex items-center gap-2 rounded-xl border-2 border-red-300 bg-white px-5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 hover:border-red-400 active:scale-95 transition-all">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Ajukan Penghapusan Akun
            </button>
        </div>
    </div>
    @endif

    {{-- Deletion Modal --}}
    @if($showDeletionModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" wire:click.self="closeDeletionModal">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl mx-4 animate-in zoom-in-95">
            <div class="flex items-start gap-3 mb-4">
                <div class="flex-shrink-0 flex h-10 w-10 items-center justify-center rounded-full bg-red-100">
                    <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Ajukan Penghapusan Akun</h3>
                    <p class="text-sm text-slate-500 mt-0.5">Permintaan ini akan dikirim ke admin untuk persetujuan.</p>
                </div>
            </div>

            <form wire:submit="requestDeletion">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Alasan Penghapusan <span class="text-red-500">*</span></label>
                    <textarea wire:model="deletionReason" rows="4" placeholder="Jelaskan alasan Anda ingin menghapus akun (min. 10 karakter)..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 resize-none @error('deletionReason') border-red-500 @enderror"></textarea>
                    @error('deletionReason') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-3 justify-end">
                    <button type="button" wire:click="closeDeletionModal"
                        class="rounded-xl border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 active:scale-95 transition-all">
                        Batal
                    </button>
                    <button type="submit"
                        class="rounded-xl bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-red-700 active:scale-95 transition-all">
                        Kirim Permintaan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
