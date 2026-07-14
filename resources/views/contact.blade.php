<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Raja Ampat DIve Booking</title>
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

    <main class="mx-auto max-w-5xl px-4 py-16 sm:px-6">
        <div class="mb-5 flex justify-center">
            <div
                class="w-full max-w-3xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-[0_20px_60px_rgba(15,23,42,0.08)]">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1845.3361781733522!2d130.81717622152445!3d-0.4331400381461072!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d5f1d22a3347cb7%3A0x58b653c13549814d!2sBLUD%20UPTD%20Pengelolaan%20KKP%20Raja%20Ampat!5e1!3m2!1sid!2sid!4v1782278443785!5m2!1sid!2sid"
                    class="h-[1200px] w-full border-0 sm:h-[200px]" width="600" height="450" allowfullscreen=""
                    loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>

        <div class="rounded-4xl border border-sky-100 bg-white p-8 shadow-[0_20px_60px_rgba(15,23,42,0.08)] sm:p-10">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">Kontak Kami</p>
            <h1 class="mt-3 text-3xl font-bold text-slate-900 sm:text-4xl">Hubungi kami untuk informasi booking dan
                layanan</h1>
            <p class="mt-4 max-w-3xl text-lg text-slate-600">Kami siap membantu Anda terkait pemesanan, pertanyaan
                tentang destinasi, dan kebutuhan informasi lainnya seputar Raja Ampat.</p>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Alamat</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Alamat : Jalan Yos Sudarso, Waisai – Distrik Waisai Kota – Kabupaten Raja Ampat </p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Email</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">sispandalwas@gmail.com</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Telepon</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">+62 822-3874-0208</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Jam Layanan</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Senin - Jumat, 08.00 - 16.00 WIT</p>
                </div>
            </div>
        </div>
    </main>
</body>

<footer class="border-t border-sky-100 bg-slate-950 py-8 text-center text-sm text-sky-100">
    &copy; {{ date('Y') }} Raja Ampat Dive Spot Booking — BLUD UPTD KKP Raja Ampat. All rights reserved.
</footer>

</html>