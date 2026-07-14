<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peta Kawasan Konservasi Raja Ampat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
            <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4">
                <a href="{{ route('contact') }}" class="text-sm font-medium text-slate-700 transition hover:text-sky-700">Kontak Kami</a>
                <a href="{{ route('conservation.map') }}" class="text-sm font-medium text-slate-700 transition hover:text-sky-700">Peta Kawasan</a>
                @auth
                <a href="{{ route('bookings.history') }}" class="text-sm font-medium text-slate-700 hover:text-sky-700">Riwayat Booking</a>
                <a href="{{ route('profile') }}" class="text-sm font-medium text-slate-700 hover:text-sky-700">Profil</a>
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

    <main class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
        <div class="rounded-4xl border border-sky-100 bg-white p-8 shadow-[0_20px_60px_rgba(15,23,42,0.08)] sm:p-10">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-amber-600">Peta Kawasan</p>
            <h1 class="mt-3 text-3xl font-bold text-slate-900 sm:text-4xl">Peta kawasan konservasi Raja Ampat</h1>
            <p class="mt-4 max-w-3xl text-lg text-slate-600">Berikut gambaran area penting kawasan konservasi Raja Ampat
                yang menjadi bagian dari perlindungan ekosistem laut dan destinasi wisata unggulan.</p>

            <div class="row justify-content-center">

                <div class="col-lg-12">
                    <div class="card-body">
                        <iframe
                            src="https://conservation.maps.arcgis.com/apps/instant/sidebar/index.html?appid=e6ca45dd24424f08978bc8d547cc4538"
                            width="1000" height="600" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div><!-- End Card Item -->
                </div>

            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Tujuan</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Melindungi keanekaragaman hayati laut, ekosistem
                        terumbu karang, dan habitat biota laut penting.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Fokus</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Menjaga kawasan wisata bahari, mendukung pariwisata
                        berkelanjutan, serta menjaga keseimbangan lingkungan.</p>
                </div>
            </div>
        </div>
    </main>
</body>

<footer class="border-t border-sky-100 bg-slate-950 py-8 text-center text-sm text-sky-100">
    &copy; {{ date('Y') }} Raja Ampat Dive Spot Booking — BLUD UPTD KKP Raja Ampat. All rights reserved.
</footer>

</html>