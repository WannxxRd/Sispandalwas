<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-100 to-blue-50 font-sans text-slate-800">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white/90 border-r border-slate-200/50 backdrop-blur-sm shadow-sm">
            <div class="flex h-full flex-col">
                <div class="flex items-center gap-3 px-6 py-5">
                    <div
                        class="w-15 h-15 rounded-lg bg-gradient-to-br from-teal-400 to-blue-400 flex items-center justify-center">
                        <svg class="w-[48px] h-[48px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="3" d="M8.737 8.737a21.49 21.49 0 0 1 3.308-2.724m0 0c3.063-2.026 5.99-2.641 7.331-1.3 1.827 1.828.026 6.591-4.023 10.64-4.049 4.049-8.812 5.85-10.64 4.023-1.33-1.33-.736-4.218 1.249-7.253m6.083-6.11c-3.063-2.026-5.99-2.641-7.331-1.3-1.827 1.828-.026 6.591 4.023 10.64m3.308-9.34a21.497 21.497 0 0 1 3.308 2.724m2.775 3.386c1.985 3.035 2.579 5.923 1.248 7.253-1.336 1.337-4.245.732-7.295-1.275M14 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">SISPANDALWAS</div>
                        <div class="text-xs text-slate-400">Admin Panel</div>
                    </div>
                </div>

                <nav class="mt-6 flex-1 px-3 pb-6">
                    @php
                    $menuItems = [
                    ['route' => 'admin.dashboard', 'label' => 'Home',          'icon' => 'home',         'perm' => 'dashboard'],
                    ['route' => 'admin.admins',    'label' => 'Admin',          'icon' => 'shield-user',  'perm' => 'admins'],
                    ['route' => 'admin.dive-spots','label' => 'Dive Spot',      'icon' => 'map-pin',      'perm' => 'dive-spots'],
                    ['route' => 'admin.areas',     'label' => 'Area',           'icon' => 'map',          'perm' => 'areas'],
                    ['route' => 'admin.clusters',  'label' => 'Cluster',        'icon' => 'layers',       'perm' => 'clusters'],
                    ['route' => 'admin.users',     'label' => 'User',           'icon' => 'users',        'perm' => 'users'],
                    ['route' => 'admin.bookings',  'label' => 'Riwayat',        'icon' => 'history',      'perm' => 'bookings'],
                    ['route' => 'admin.reports',   'label' => 'Laporan',        'icon' => 'printer',      'perm' => 'reports'],
                    ];
                    $deletionBadgeCount = \App\Models\User::where('role', '!=', 'super_admin')->whereNotNull('deletion_requested_at')->count();
                    @endphp

                    <ul class="space-y-2">
                        @foreach($menuItems as $item)
                        @php $active = request()->routeIs($item['route']) ? true : false; @endphp
                        @if(auth()->user()->hasAdminPermission($item['perm']))
                        <li>
                            <a href="{{ route($item['route']) }}"
                                class="flex items-center gap-3 rounded-xl px-3 py-2 transition cursor-pointer {{ $active ? 'bg-blue-50 text-blue-700 ring-1 ring-blue-100' : 'text-slate-600 hover:bg-slate-50' }}">
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg {{ $active ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-500' }}">
                                    @if($item['icon'] === 'home')
                                    <svg class="w-6 h-6 text-gray-800 dark:text-blue" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd" />
                                    </svg>

                                    @elseif($item['icon'] === 'shield-user')
                                    <svg class="w-[48px] h-[48px] text-gray-800 dark:text-red" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M12 6a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Zm-1.5 8a4 4 0 0 0-4 4 2 2 0 0 0 2 2h7a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-3Zm6.82-3.096a5.51 5.51 0 0 0-2.797-6.293 3.5 3.5 0 1 1 2.796 6.292ZM19.5 18h.5a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-1.1a5.503 5.503 0 0 1-.471.762A5.998 5.998 0 0 1 19.5 18ZM4 7.5a3.5 3.5 0 0 1 5.477-2.889 5.5 5.5 0 0 0-2.796 6.293A3.501 3.501 0 0 1 4 7.5ZM7.1 12H6a4 4 0 0 0-4 4 2 2 0 0 0 2 2h.5a5.998 5.998 0 0 1 3.071-5.238A5.505 5.505 0 0 1 7.1 12Z" clip-rule="evenodd" />
                                    </svg>

                                    @elseif($item['icon'] === 'map-pin')
                                    <svg class="w-6 h-6 text-gray-800 dark:text-blue" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.8 13.938h-.011a7 7 0 1 0-11.464.144h-.016l.14.171c.1.127.2.251.3.371L12 21l5.13-6.248c.194-.209.374-.429.54-.659l.13-.155Z" />
                                    </svg>

                                    @elseif($item['icon'] === 'map')
                                    <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13.5 2c-.178 0-.356.013-.492.022l-.074.005a1 1 0 0 0-.934.998V11a1 1 0 0 0 1 1h7.975a1 1 0 0 0 .998-.934l.005-.074A7.04 7.04 0 0 0 22 10.5 8.5 8.5 0 0 0 13.5 2Z" />
                                        <path d="M11 6.025a1 1 0 0 0-1.065-.998 8.5 8.5 0 1 0 9.038 9.039A1 1 0 0 0 17.975 13H11V6.025Z" />
                                    </svg>

                                    @elseif($item['icon'] === 'layers')
                                    <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M10.915 2.345a2 2 0 0 1 2.17 0l7 4.52A2 2 0 0 1 21 8.544V9.5a1.5 1.5 0 0 1-1.5 1.5H19v6h1a1 1 0 1 1 0 2H4a1 1 0 1 1 0-2h1v-6h-.5A1.5 1.5 0 0 1 3 9.5v-.955a2 2 0 0 1 .915-1.68l7-4.52ZM17 17v-6h-2v6h2Zm-6-6h2v6h-2v-6Zm-2 6v-6H7v6h2Z" clip-rule="evenodd" />
                                        <path d="M2 21a1 1 0 0 1 1-1h18a1 1 0 1 1 0 2H3a1 1 0 0 1-1-1Z" />
                                    </svg>

                                    @elseif($item['icon'] === 'users')
                                    <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-width="1.1" d="M4.5 17H4a1 1 0 0 1-1-1 3 3 0 0 1 3-3h1m0-3.05A2.5 2.5 0 1 1 9 5.5M19.5 17h.5a1 1 0 0 0 1-1 3 3 0 0 0-3-3h-1m0-3.05a2.5 2.5 0 1 0-2-4.45m.5 13.5h-7a1 1 0 0 1-1-1 3 3 0 0 1 3-3h3a3 3 0 0 1 3 3 1 1 0 0 1-1 1Zm-1-9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z" />
                                    </svg>

                                    @elseif($item['icon'] === 'history')
                                    <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-width="1.1" d="M12 8v4l3 3M3.22302 14C4.13247 18.008 7.71683 21 12 21c4.9706 0 9-4.0294 9-9 0-4.97056-4.0294-9-9-9-3.72916 0-6.92858 2.26806-8.29409 5.5M7 9H3V5" />
                                    </svg>

                                    @elseif($item['icon'] === 'printer')
                                    <svg class="w-[48px] h-[48px] text-gray-800 dark:text-black" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linejoin="round" stroke-width="1.1" d="M16.444 18H19a1 1 0 0 0 1-1v-5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1h2.556M17 11V5a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v6h10ZM7 15h10v4a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1v-4Z" />
                                    </svg>

                                    @endif
                                </span>
                                <span class="text-sm font-medium">{{ $item['label'] }}</span>
                                @if($item['perm'] === 'users' && $deletionBadgeCount > 0)
                                <span class="ml-auto inline-flex items-center justify-center h-5 min-w-5 rounded-full bg-red-500 px-1.5 text-[10px] font-bold text-white">{{ $deletionBadgeCount }}</span>
                                @endif
                            </a>
                        </li>
                        @endif
                        @endforeach
                    </ul>
                </nav>

                <div class="px-6 pb-6">
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-500 hover:bg-slate-50 active:bg-slate-100 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-slate-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 19l-7-7 7-7" />
                        </svg>
                        Kembali ke Situs
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main -->
        <main class="flex-1">
            <header class="sticky top-0 z-10 bg-blur-md border-b border-slate-200/50 backdrop-blur-md">
                <div class="mx-auto flex items-center justify-between px-8 py-4">
                    <div class="text-sm text-slate-600">{{ auth()->user()?->name ?? 'Admin' }} |
                        {{ auth()->user()?->role ?? 'Admin' }}
                    </div>
                    <div class="flex items-left gap-4">
                        <div class="relative">
                            <input type="text" placeholder="Cari :"
                                class="rounded-lg border border-slate-200/50 bg-white/80 px-3 py-2 text-sm backdrop-blur-sm" />
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="text-right text-sm">
                                <div class="font-medium text-slate-800">Admin</div>
                                <div class="text-xs text-slate-500">Online</div>
                            </div>
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-cyan-400 flex items-center justify-center">
                                <img src="https://ui-avatars.com/api/?name=Admin" alt="avatar"
                                    class="w-9 h-9 rounded-full" />
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <div class="mx-auto p-8">
                @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-green-800">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                <div class="mb-4 flex items-center gap-2 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-700 text-sm">
                    <svg class="h-4 w-4 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12A9 9 0 113 12a9 9 0 0118 0z"/>
                    </svg>
                    {{ session('error') }}
                </div>
                @endif

                <div class="rounded-xl bg-white/90 p-6 shadow-sm border border-slate-200/50 backdrop-blur-sm">
                    {{ $slot }}
                </div>
            </div>

        </main>
    </div>

    @livewireScripts
</body>

</html>