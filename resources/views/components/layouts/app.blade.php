@props(['title' => 'Dashboard'])
@php
    $user = auth()->user();

    $menuGroups =
        $user && method_exists($user, 'isAdmin') && $user->isAdmin()
            ? [
                [
                    'title' => 'Menu Utama',
                    'items' => [
                        [
                            'label' => 'Dashboard',
                            'route' => 'admin.dashboard',
                            'pola' => 'admin.dashboard',
                            'icon' => 'grid',
                        ],
                        [
                            'label' => 'Tagihan SPP',
                            'route' => 'admin.tagihan.index',
                            'pola' => 'admin.tagihan.*',
                            'icon' => 'receipt',
                        ],
                        [
                            'label' => 'Laporan & Ekspor',
                            'route' => 'admin.laporan.index',
                            'pola' => 'admin.laporan.*',
                            'icon' => 'chart-bar',
                        ],
                    ],
                ],
                [
                    'title' => 'Master Data',
                    'items' => [
                        [
                            'label' => 'Tahun Ajaran',
                            'route' => 'admin.tahun-ajaran.index',
                            'pola' => 'admin.tahun-ajaran.*',
                            'icon' => 'calendar',
                        ],
                        [
                            'label' => 'Kelas',
                            'route' => 'admin.kelas.index',
                            'pola' => 'admin.kelas.*',
                            'icon' => 'layers',
                        ],
                        [
                            'label' => 'Data Siswa',
                            'route' => 'admin.siswa.index',
                            'pola' => 'admin.siswa.*',
                            'icon' => 'users',
                        ],
                        [
                            'label' => 'Tarif SPP',
                            'route' => 'admin.tarif.index',
                            'pola' => 'admin.tarif.*',
                            'icon' => 'tag',
                        ],
                    ],
                ],
                [
                    'title' => 'Sistem',
                    'items' => [
                        [
                            'label' => 'Pengaturan Sekolah',
                            'route' => 'admin.pengaturan.edit',
                            'pola' => 'admin.pengaturan.*',
                            'icon' => 'settings',
                        ],
                        [
                            'label' => 'Kelola Admin',
                            'route' => 'admin.admins.index',
                            'pola' => 'admin.admins.*',
                            'icon' => 'user-cog',
                        ],
                        [
                            'label' => 'Jejak Audit',
                            'route' => 'admin.audit.index',
                            'pola' => 'admin.audit.*',
                            'icon' => 'shield',
                        ],
                    ],
                ],
            ]
            : [
                [
                    'title' => 'Portal Siswa',
                    'items' => [
                        [
                            'label' => 'Tagihan Saya',
                            'route' => 'siswa.dashboard',
                            'pola' => ['siswa.dashboard', 'siswa.tagihan.*'],
                            'icon' => 'receipt',
                        ],
                        [
                            'label' => 'Riwayat Bayar',
                            'route' => 'siswa.riwayat',
                            'pola' => 'siswa.riwayat',
                            'icon' => 'history',
                        ],
                    ],
                ],
            ];

    $namaSekolah = \App\Models\Pengaturan::namaSekolah();
    $subjudulSekolah = \App\Models\Pengaturan::subjudulSekolah();
    $logoSekolah = \App\Models\Pengaturan::logoUrl();
    $faviconSekolah = \App\Models\Pengaturan::faviconUrl();
    $userName = $user?->name ?? 'Pengguna';
    $userRole = $user && isset($user->role) && method_exists($user->role, 'label') ? $user->role->label() : 'User';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} — {{ $namaSekolah }}</title>
    <link rel="icon" href="{{ $faviconSekolah }}">
    <link rel="apple-touch-icon" href="{{ $faviconSekolah }}">

    {{-- Anti-Flicker Theme Loader (Sebelum CSS Render) --}}
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const isDark = savedTheme === 'dark';
            const html = document.documentElement;
            if (isDark) {
                html.classList.add('dark');
                html.setAttribute('data-color-scheme', 'dark');
                html.style.colorScheme = 'dark';
            } else {
                html.classList.remove('dark');
                html.setAttribute('data-color-scheme', 'light');
                html.style.colorScheme = 'light';
            }
        })();
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-gray-50 font-outfit text-gray-800 antialiased dark:bg-gray-900 dark:text-white/90">

    <div class="min-h-screen xl:flex" x-data="{
        get isSidebarOpen() {
            return $store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen;
        }
    }" :class="{ 'sidebar-expanded': isSidebarOpen }">

        {{-- Mobile Backdrop --}}
        <div x-show="$store.sidebar.isMobileOpen" @click="$store.sidebar.setMobileOpen(false)"
            x-transition.opacity.duration.200ms
            class="fixed inset-0 z-40 bg-black/50 backdrop-blur-xs xl:hidden dark:bg-black/70" x-cloak></div>

        {{-- Sidebar TailAdmin --}}
        <aside id="sidebar"
            class="fixed top-0 start-0 z-50 flex h-screen flex-col border-r border-gray-200 bg-white px-5 text-gray-900 transition-all duration-300 ease-in-out dark:border-gray-800 dark:bg-gray-900 max-xl:w-[290px]"
            :class="[isSidebarOpen ? 'w-[290px]' : 'w-[90px]', $store.sidebar.isMobileOpen ? 'translate-x-0' :
                'max-xl:-translate-x-full'
            ]"
            @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
            @mouseleave="$store.sidebar.setHovered(false)">

            {{-- Brand / Logo Sekolah --}}
            <div class="flex items-center gap-3 py-6" :class="!isSidebarOpen ? 'justify-center' : 'justify-start'">
                <a href="{{ route('home') }}" class="flex items-center gap-3 overflow-hidden">
                    @if ($logoSekolah)
                        <img src="{{ $logoSekolah }}" alt="{{ $namaSekolah }}"
                            class="h-10 w-10 shrink-0 rounded-xl bg-white object-contain p-0.5 shadow-theme-xs">
                    @else
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-white shadow-theme-xs">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                        </div>
                    @endif
                    <div x-show="isSidebarOpen" class="min-w-0">
                        <p class="truncate text-base font-bold text-gray-900 dark:text-white">{{ $namaSekolah }}</p>
                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $subjudulSekolah }}</p>
                    </div>
                </a>
            </div>

            {{-- Navigation Groups --}}
            <div class="flex flex-1 flex-col overflow-y-auto no-scrollbar">
                <nav class="mb-6 space-y-6">
                    @foreach ($menuGroups as $group)
                        <div>
                            <h2 class="mb-3 flex text-xs font-medium uppercase leading-5 text-gray-400"
                                :class="!isSidebarOpen ? 'xl:justify-center' : 'justify-start'">
                                <span x-show="isSidebarOpen">{{ $group['title'] }}</span>
                                <span x-show="!isSidebarOpen">•••</span>
                            </h2>

                            <ul class="flex flex-col gap-1">
                                @foreach ($group['items'] as $item)
                                    @php $aktif = request()->routeIs(...(array) $item['pola']); @endphp
                                    <li>
                                        <a href="{{ route($item['route']) }}"
                                            @if ($aktif) aria-current="page" @endif
                                            class="menu-item group {{ $aktif ? 'menu-item-active' : 'menu-item-inactive' }}"
                                            :class="!isSidebarOpen ? 'xl:justify-center' : 'justify-start'">
                                            <span
                                                class="shrink-0 {{ $aktif ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}">
                                                @switch($item['icon'])
                                                    @case('grid')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                                        </svg>
                                                    @break

                                                    @case('receipt')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                                                        </svg>
                                                    @break

                                                    @case('chart-bar')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                                        </svg>
                                                    @break

                                                    @case('calendar')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                    @break

                                                    @case('layers')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                        </svg>
                                                    @break

                                                    @case('users')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                        </svg>
                                                    @break

                                                    @case('tag')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                                        </svg>
                                                    @break

                                                    @case('settings')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        </svg>
                                                    @break

                                                    @case('user-cog')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                        </svg>
                                                    @break

                                                    @case('shield')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                        </svg>
                                                    @break

                                                    @case('history')
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    @break
                                                @endswitch
                                            </span>
                                            <span x-show="isSidebarOpen" class="truncate">{{ $item['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </nav>
            </div>

            {{-- Footer Sidebar (Versi / Info Singkat) --}}
            <div x-show="isSidebarOpen" class="border-t border-gray-100 py-4 dark:border-gray-800">
                <div class="rounded-xl bg-gray-50 px-3.5 py-3 dark:bg-white/[0.03]">
                    <p class="text-xs font-medium text-gray-700 dark:text-gray-300">Tahun Ajaran Aktif</p>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Portal Administrasi SPP</p>
                </div>
            </div>
        </aside>

        {{-- Main Area Wrapper --}}
        <div class="flex flex-1 min-w-0 flex-col transition-all duration-300 ease-in-out"
            :class="($store.sidebar.isExpanded || $store.sidebar.isHovered) ? 'xl:ml-[290px]' : 'xl:ml-[90px]'">

            {{-- App Header TailAdmin --}}
            <header
                class="sticky top-0 z-30 flex w-full border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                <div class="flex grow items-center justify-between px-4 py-3 xl:px-6 xl:py-4">
                    <div class="flex items-center gap-3">
                        {{-- Toggle Sidebar Desktop --}}
                        <button type="button" @click.stop="$store.sidebar.toggleExpanded()"
                            aria-label="Toggle sidebar"
                            class="hidden h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-100 xl:inline-flex dark:border-gray-800 dark:text-gray-400 dark:hover:bg-white/5">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h16" />
                            </svg>
                        </button>

                        {{-- Toggle Sidebar Mobile --}}
                        <button type="button" @click.stop="$store.sidebar.toggleMobileOpen()"
                            aria-label="Toggle mobile menu"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-100 xl:hidden dark:border-gray-800 dark:text-gray-400 dark:hover:bg-white/5">
                            <svg x-show="!$store.sidebar.isMobileOpen" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg x-show="$store.sidebar.isMobileOpen" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" x-cloak>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <div class="flex items-center gap-2 xl:hidden">
                            @if ($logoSekolah)
                                <img src="{{ $logoSekolah }}" alt="{{ $namaSekolah }}"
                                    class="h-7 w-7 shrink-0 rounded-lg object-contain">
                            @endif
                            <span
                                class="text-sm font-semibold text-gray-800 dark:text-white">{{ $namaSekolah }}</span>
                        </div>
                    </div>

                    {{-- Right Actions: Theme Switcher & User Dropdown --}}
                    <div class="flex items-center gap-3">
                        {{-- Dark/Light Mode Button --}}
                        <button type="button" @click="$store.theme.toggle()" aria-label="Ganti tema tampilan"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white">
                            <svg x-show="$store.theme.resolvedTheme === 'dark'" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" x-cloak>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <svg x-show="$store.theme.resolvedTheme !== 'dark'" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                        </button>

                        {{-- User Dropdown --}}
                        @if ($user)
                            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                                <button type="button" @click="open = !open"
                                    class="flex items-center gap-2.5 rounded-full py-1 ps-1 pe-2 hover:bg-gray-100 dark:hover:bg-white/5">
                                    <span
                                        class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-50 text-sm font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                                        {{ strtoupper(mb_substr($userName, 0, 1)) }}
                                    </span>
                                    <div class="hidden text-left sm:block">
                                        <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                            {{ $userName }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $userRole }}</p>
                                    </div>
                                    <svg class="h-4 w-4 text-gray-500 transition-transform"
                                        :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div x-show="open" x-transition.origin.top.right x-cloak
                                    class="absolute right-0 mt-2 w-56 rounded-2xl border border-gray-200 bg-white p-2 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
                                    <div class="border-b border-gray-100 px-3 py-2.5 dark:border-gray-800">
                                        <p class="truncate text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $userName }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $userRole }}</p>
                                    </div>
                                    <div class="py-1">
                                        <a href="{{ route('password.edit') }}"
                                            class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5">
                                            <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                            </svg>
                                            Ganti Password
                                        </a>
                                    </div>
                                    <div class="border-t border-gray-100 pt-1 dark:border-gray-800">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-error-600 hover:bg-error-50 dark:text-error-500 dark:hover:bg-error-500/10">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                                </svg>
                                                Keluar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="mx-auto w-full max-w-(--breakpoint-2xl) flex-1 p-4 md:p-6">
                <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <h1 class="text-xl font-semibold text-gray-800 dark:text-white/90">{{ $title }}</h1>
                    <nav aria-label="Breadcrumb">
                        <ol class="flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400">
                            <li><a href="{{ route('home') }}" class="hover:text-brand-500">Beranda</a></li>
                            <li>/</li>
                            <li class="font-medium text-gray-800 dark:text-white/90">{{ $title }}</li>
                        </ol>
                    </nav>
                </div>

                <div class="space-y-6">
                    <x-flash />
                    {{ $slot }}
                </div>
            </main>

            {{-- Footer Halaman --}}
            <footer
                class="border-t border-gray-200 bg-white px-4 py-4 text-center text-xs text-gray-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 sm:text-left xl:px-6">
                &copy; {{ date('Y') }} {{ $namaSekolah }}. Hak Cipta Dilindungi.
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
