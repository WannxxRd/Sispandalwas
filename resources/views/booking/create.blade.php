<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemesanan — {{ $area->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body
    class="min-h-screen bg-[radial-gradient(circle_at_top,rgba(14,165,233,0.14),transparent_36%),linear-gradient(180deg,#f8fffe_0%,#effdfa_35%,#ffffff_100%)] font-sans text-slate-800">
    <nav class="border-b border-sky-100/80 bg-white/80 px-4 py-4 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between">
            <a href="{{ route('home') }}" class="font-bold text-slate-900">← Raja Ampat Booking</a>
            <a href="{{ route('bookings.history') }}" class="text-sm text-sky-700 hover:text-sky-900">Riwayat</a>
        </div>
    </nav>
    <main class="mx-auto max-w-5xl px-4 py-8">
        <section
            class="mb-8 overflow-hidden rounded-4xl bg-linear-to-br from-sky-900 via-cyan-800 to-emerald-900 text-white shadow-[0_20px_60px_rgba(8,145,178,0.22)]">
            <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div class="p-8 sm:p-10 lg:p-12">
                    <span
                        class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-cyan-100">Booking
                        Laut Raja Ampat</span>
                    <h1 class="mt-4 text-3xl font-bold leading-tight sm:text-4xl">Pilih sesi diving dengan suasana
                        lautan yang lebih imersif</h1>
                    <p class="mt-4 max-w-2xl text-cyan-50/90">Nikmati alur pemesanan yang lebih segar dengan latar warna
                        laut, aksen karang, dan visual keindahan alam Raja Ampat.</p>
                </div>
                <div class="relative h-64 lg:h-90">
                    <img src="https://images.unsplash.com/photo-1582967788606-a171c1080cb0?auto=format&fit=crop&w=1200&q=80"
                        alt="Pemandangan Raja Ampat" class="h-full w-full object-cover opacity-100">
                    <div class="absolute inset-0 bg-linear-to-tr from-sky-950/45 via-transparent to-emerald-900/35">
                    </div>
                </div>
            </div>
        </section>
        @livewire('booking.booking-wizard', ['area' => $area])
    </main>
    @livewireScripts
</body>

</html>