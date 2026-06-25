<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-[radial-gradient(circle_at_top,rgba(14,165,233,0.14),transparent_36%),linear-gradient(180deg,#f8fffe_0%,#effdfa_35%,#ffffff_100%)] font-sans text-slate-800">
    <nav class="sticky top-0 z-50 border-b border-sky-100/80 bg-white/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-linear-to-br from-sky-500 via-cyan-500 to-emerald-500 text-lg font-bold text-white shadow-lg shadow-sky-200">RA</div>
                <div>
                    <p class="text-sm font-bold text-slate-900">Raja Ampat</p>
                    <p class="text-xs text-sky-700">Dive Spot Booking</p>
                </div>
            </a>
            <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4">
                <a href="{{ route('contact') }}" class="text-sm font-medium text-slate-700 transition hover:text-sky-700">Kontak Kami</a>
                <a href="{{ route('conservation.map') }}" class="text-sm font-medium text-slate-700 transition hover:text-sky-700">Peta Kawasan</a>
                @auth
                    <a href="{{ route('bookings.history') }}" class="text-sm font-medium text-slate-700 hover:text-sky-700">Riwayat Booking</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-full bg-linear-to-r from-amber-400 to-orange-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-200 transition hover:brightness-105">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-linear-to-r from-amber-400 to-orange-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-200 transition hover:brightness-105">Login untuk Booking</a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="relative overflow-hidden bg-linear-to-br from-sky-900 via-cyan-800 to-emerald-900 py-20 text-white">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=1600&q=80')] bg-cover bg-center opacity-25 mix-blend-screen"></div>
            <div class="absolute inset-0 bg-linear-to-br from-sky-950/80 via-cyan-900/70 to-emerald-900/80"></div>
        </div>
        <div class="relative mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
            <div>
                <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-cyan-100">Pesona Laut Raja Ampat</span>
                <h1 class="mt-5 max-w-2xl text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl">Booking dive spot dengan nuansa laut yang lebih hidup dan eksotis</h1>
                <p class="mt-4 max-w-2xl text-lg text-cyan-50/90">Jelajahi karang berwarna, air sebening kristal, dan panorama alam Raja Ampat lewat pengalaman booking yang lebih elegan dan berkarakter.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#areas" class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-sky-900 shadow-lg shadow-sky-950/20 transition hover:-translate-y-0.5">Mulai Booking</a>
                    <a href="{{ route('login') }}" class="rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/15">Masuk ke Akun</a>
                </div>
            </div>
            <div class="relative">
                <div class="overflow-hidden rounded-4xl border border-white/15 bg-white/10 p-3 shadow-2xl shadow-slate-950/30 backdrop-blur-md">
                    <img src="https://images.unsplash.com/photo-1582967788606-a171c1080cb0?auto=format&fit=crop&w=1200&q=80" alt="Keindahan alam bawah laut Raja Ampat" class="h-96 w-full rounded-3xl object-cover">
                </div>
                <div class="absolute -bottom-6 left-6 rounded-2xl border border-white/20 bg-slate-950/60 px-4 py-3 text-sm text-cyan-50 backdrop-blur-md">
                    <p class="font-semibold text-white">Raja Ampat</p>
                    <p class="text-cyan-100/80">Laut, pulau, dan langit yang berpadu harmonis</p>
                </div>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="mx-auto mt-4 max-w-7xl px-4">
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">{{ session('success') }}</div>
        </div>
    @endif

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6">
        <div class="grid gap-6 lg:grid-cols-2">
            <article class="rounded-[1.75rem] border border-sky-100 bg-white p-6 shadow-[0_20px_60px_rgba(15,23,42,0.08)]">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Kontak Kami</p>
                <h2 class="mt-3 text-xl font-bold text-slate-900">Hubungi tim kami</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">Untuk informasi booking, pertanyaan seputar layanan, atau bantuan reservasi, silakan hubungi kami melalui halaman kontak khusus.</p>
                <a href="{{ route('contact') }}" class="mt-5 inline-flex rounded-full bg-linear-to-r from-sky-500 to-emerald-500 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-sky-200 transition hover:brightness-105">Lihat Halaman Kontak</a>
            </article>

            <article class="rounded-[1.75rem] border border-sky-100 bg-white p-6 shadow-[0_20px_60px_rgba(15,23,42,0.08)]">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-amber-600">Peta Kawasan</p>
                <h2 class="mt-3 text-xl font-bold text-slate-900">Peta kawasan konservasi Raja Ampat</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">Jelajahi lokasi kawasan konservasi Raja Ampat melalui halaman khusus untuk memahami area perlindungan dan destinasi unggulan.</p>
                <a href="{{ route('conservation.map') }}" class="mt-5 inline-flex rounded-full bg-linear-to-r from-amber-400 to-orange-500 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-orange-200 transition hover:brightness-105">Lihat Peta Kawasan</a>
            </article>
        </div>
    </section>

    <main id="areas" class="mx-auto max-w-7xl px-4 py-4 sm:px-6">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Pilih Area Wisata</h2>
                <p class="mt-1 text-sm text-slate-600">Setiap area dirancang dengan nuansa laut, pulau karang, dan warna alam Raja Ampat.</p>
            </div>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($areas as $area)
                <div class="group overflow-hidden rounded-[1.75rem] border border-sky-100 bg-white shadow-[0_20px_60px_rgba(15,23,42,0.08)] transition hover:-translate-y-1 hover:shadow-[0_24px_70px_rgba(8,145,178,0.18)]">
                    <div class="relative h-44 overflow-hidden p-6">
                        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1493558103817-58b2924bce98?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center"></div>
                        <div class="absolute inset-0 bg-linear-to-br from-sky-900/75 via-cyan-800/60 to-emerald-900/70"></div>
                        <span class="relative inline-flex rounded-full border border-white/20 bg-white/15 px-3 py-1 text-xs font-semibold text-white backdrop-blur-sm">{{ $area->cluster_count }} Cluster</span>
                        <h3 class="relative mt-6 text-xl font-bold text-white">{{ $area->name }}</h3>
                    </div>
                    <div class="p-6">
                        <p class="mb-4 text-sm text-slate-600 line-clamp-2">{{ $area->description }}</p>
                        @auth
                            @if($area->cluster_count > 0)
                                <a href="{{ route('areas.book', $area) }}" class="inline-block rounded-full bg-linear-to-r from-sky-500 to-emerald-500 px-6 py-2 text-sm font-semibold text-white shadow-lg shadow-sky-200 transition group-hover:brightness-105">Pesan Sekarang</a>
                            @else
                                <span class="inline-block rounded-xl bg-slate-100 px-6 py-2 text-sm text-slate-400">Belum ada cluster</span>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="inline-block rounded-full bg-linear-to-r from-sky-500 to-emerald-500 px-6 py-2 text-sm font-semibold text-white shadow-lg shadow-sky-200 transition hover:brightness-105">Login untuk Booking</a>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <footer class="border-t border-sky-100 bg-slate-950 py-8 text-center text-sm text-sky-100">
        &copy; {{ date('Y') }} Raja Ampat Dive Spot Booking — BLUD UPTD KKP Raja Ampat. All rights reserved.
    </footer>

    @livewireScripts
</body>
</html>
