<div>
    <h2 class="mb-6 text-2xl font-bold text-teal-800">Daftar Akun</h2>
    <form wire:submit="register" class="space-y-4">
        <div>
            <label class="mb-1 block text-sm font-medium">Jenis User</label>
            <select wire:model.live="role" class="w-full rounded-lg border border-cyan-200 px-4 py-2">
                <option value="boat">Kapal (LOB)</option>
                <option value="landbase">Landbase (Homestay/Resort)</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">{{ $role === 'boat' ? 'Nama Kapal' : 'Nama Homestay' }}</label>
            <input type="text" wire:model="entity_name" class="w-full rounded-lg border border-cyan-200 px-4 py-2">
            @error('entity_name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Nama Operator</label>
            <input type="text" wire:model="operator_name" class="w-full rounded-lg border border-cyan-200 px-4 py-2">
            @error('operator_name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Nomor WA/Telepon</label>
            <input type="text" wire:model="phone" class="w-full rounded-lg border border-cyan-200 px-4 py-2">
            @error('phone') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Email</label>
            <input type="email" wire:model="email" class="w-full rounded-lg border border-cyan-200 px-4 py-2">
            @error('email') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">{{ $role === 'boat' ? 'Jumlah Penumpang Saat Ini' : 'Jumlah Maksimum Tamu' }}</label>
            <input type="number" wire:model="capacity" min="1" class="w-full rounded-lg border border-cyan-200 px-4 py-2">
            @error('capacity') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Password (min. 8 karakter)</label>
            <input type="password" wire:model="password" class="w-full rounded-lg border border-cyan-200 px-4 py-2">
            @error('password') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Konfirmasi Password</label>
            <input type="password" wire:model="password_confirmation" class="w-full rounded-lg border border-cyan-200 px-4 py-2">
        </div>
        <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-orange-400 to-orange-500 py-3 font-semibold text-white">Daftar</button>
    </form>
    <p class="mt-4 text-center text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-cyan-600">Login</a></p>
</div>
