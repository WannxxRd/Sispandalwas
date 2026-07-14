<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body
    class="min-h-screen bg-[radial-gradient(circle_at_top,rgba(14,165,233,0.14),transparent_36%),linear-gradient(180deg,#f8fffe_0%,#effdfa_35%,#ffffff_100%)] font-sans text-slate-800">
    <nav class="sticky top-0 z-50 border-b border-sky-100/80 bg-white/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-linear-to-br from-sky-500 via-cyan-500 to-emerald-500 text-lg font-bold text-white shadow-lg shadow-sky-200">
                    RA</div>
                <div>
                    <p class="text-sm font-bold text-slate-900">Raja Ampat</p>
                    <p class="text-xs text-sky-700">Dive Spot Booking</p>
                </div>
            </a>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('bookings.history') }}"
                        class="text-sm font-medium {{ request()->routeIs('bookings.history') ? 'text-sky-700' : 'text-slate-700 hover:text-sky-700' }} transition">Riwayat Booking</a>
                    <a href="{{ route('profile') }}"
                        class="text-sm font-medium {{ request()->routeIs('profile') ? 'text-sky-700' : 'text-slate-700 hover:text-sky-700' }} transition">Profil</a>
                    @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-sm font-medium text-slate-700 hover:text-sky-700 transition">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="rounded-full bg-linear-to-r from-amber-400 to-orange-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-200 transition hover:brightness-105">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-700 hover:text-sky-700">Login</a>
                    <a href="{{ route('register') }}"
                        class="rounded-full bg-linear-to-r from-amber-400 to-orange-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-200 transition hover:brightness-105">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="mx-auto mt-4 max-w-7xl px-4">
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">{{ session('success') }}
            </div>
        </div>
    @endif

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        {{ $slot }}
    </main>

    <footer class="border-t border-sky-100 bg-slate-950 py-8 text-center text-sm text-sky-100">
        &copy; {{ date('Y') }} Raja Ampat Dive Spot Booking — BLUD UPTD KKP Raja Ampat. All rights reserved.
    </footer>

    @livewireScripts
</body>

</html>