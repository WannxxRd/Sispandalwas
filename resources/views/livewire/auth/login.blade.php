<div>
    <h2 class="mb-6 text-2xl font-bold text-teal-800">Masuk</h2>
    <form wire:submit="login" class="space-y-4">
        <div>
            <label class="mb-1 block text-sm font-medium">Email</label>
            <input type="email" wire:model="email"
                class="w-full rounded-lg border border-cyan-200 px-4 py-2 focus:border-cyan-500 focus:outline-none">
            @error('email') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Password</label>
            <input type="password" wire:model="password"
                class="w-full rounded-lg border border-cyan-200 px-4 py-2 focus:border-cyan-500 focus:outline-none">
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" wire:model="remember"> Ingat saya
        </label>
        <button type="submit"
            class="w-full rounded-lg bg-gradient-to-r from-cyan-500 to-teal-600 py-3 font-semibold text-white hover:from-cyan-600 hover:to-teal-700">Login</button>
    </form>
    <p class="mt-4 text-center text-sm">Belum punya akun? <a href="{{ route('register') }}"
            class="font-semibold text-cyan-600">Daftar</a></p>
    <p class="mt-4 text-center text-sm"><a href="{{ route('home') }}" class="font-semibold text-cyan-600">Kembali ke
            Home</a></p>
    {{-- <div class="mt-6 rounded-lg bg-cyan-50 p-3 text-xs text-cyan-800">
        <p><strong>Demo Admin:</strong> admin@rajaampat.local / password</p>
        <p><strong>Demo Kapal:</strong> kapal@demo.local / password</p>
    </div> --}}
</div>