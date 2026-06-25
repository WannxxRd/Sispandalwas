<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Login - '.config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top,rgba(14,165,233,0.22),transparent_35%),linear-gradient(180deg,#032b44_0%,#0f766e_55%,#0b1220_100%)] font-sans text-slate-800">
    <div class="w-full max-w-md px-4">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-white/15 text-2xl font-bold text-white shadow-lg shadow-sky-950/30 backdrop-blur">RA</div>
            <h1 class="text-2xl font-bold text-white">Raja Ampat Dive Booking</h1>
        </div>
        <div class="overflow-hidden rounded-[1.75rem] bg-white/95 p-8 shadow-2xl backdrop-blur">
            <div class="mb-6 overflow-hidden rounded-2xl">
                <img src="https://images.unsplash.com/photo-1582967788606-a171c1080cb0?auto=format&fit=crop&w=1200&q=80" alt="Pemandangan laut Raja Ampat" class="h-40 w-full object-cover">
            </div>
            {{ $slot }}
        </div>
    </div>
    @livewireScripts
</body>
</html>
