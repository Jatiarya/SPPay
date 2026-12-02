@props(['title' => 'Portal Siswa'])
@php
    $user = auth()->user();
    $siswa = $user?->siswa;
    $namaSekolah = \App\Models\Pengaturan::namaSekolah();
    $logoSekolah = \App\Models\Pengaturan::logoUrl();
    $faviconSekolah = \App\Models\Pengaturan::faviconUrl();
    $userName = $siswa?->nama ?? ($user?->name ?? 'Siswa');
    $nis = $siswa?->nis ?? ($user?->username ?? '-');
    $kelasNama = $siswa?->kelas?->nama ?? '';

    $menuPortal = [
        [
            'label' => 'Tagihan',
            'label_desktop' => 'Tagihan Saya',
            'route' => 'siswa.dashboard',
            'pola' => ['siswa.dashboard', 'siswa.tagihan.*'],
            'icon' => 'receipt',
        ],
        [
            'label' => 'Riwayat',
            'label_desktop' => 'Riwayat Bayar',
            'route' => 'siswa.riwayat',
            'pola' => 'siswa.riwayat',
            'icon' => 'history',
        ],
        [
            'label' => 'Password',
            'label_desktop' => 'Ganti Password',
            'route' => 'password.edit',
            'pola' => 'password.*',
            'icon' => 'key',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} — {{ $namaSekolah }}</title>
    <link rel="icon" href="{{ $faviconSekolah }}">
    <link rel="apple-touch-icon" href="{{ $faviconSekolah }}">

    {{-- Anti-Flicker Theme Loader --}}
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

    <div class="min-h-screen md:flex" x-data="{
        isDesktop: window.innerWidth >= 768,
        get isSidebarOpen() {
            return $store.sidebar.isExpanded || $store.sidebar.isHovered;
        },
        get sidebarWidth() {
            return this.isSidebarOpen ? '290px' : '90px';
        }
    }" x-init="window.addEventListener('resize', () => { isDesktop = window.innerWidth >= 768 })"
        :class="{ 'sidebar-expanded': isSidebarOpen }">

        {{-- ========================================================= --}}
        {{-- SIDEBAR KHUSUS DESKTOP (Hidden di Mobile < 768px)         --}}
        {{-- ========================================================= --}}
        <aside id="sidebar"
            class="fixed top-0 start-0 z-50 hidden h-screen flex-col border-r border-gray-200 bg-white px-5 text-gray-900 transition-all duration-300 ease-in-out md:flex dark:border-gray-800 dark:bg-gray-900"
            :class="isSidebarOpen ? 'w-[290px]' : 'w-[90px]'" :style="isDesktop ? { width: sidebarWidth } : {}"
            @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
            @mouseleave="$store.sidebar.setHovered(false)">

            {{-- Brand / Logo Sekolah --}}
            <div class="flex items-center gap-3 py-6" :class="!isSidebarOpen ? 'justify-center' : 'justify-start'">
                <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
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
                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">Portal Siswa &amp; Wali</p>
                    </div>
                </a>
            </div>

            {{-- Navigasi Desktop --}}
            <div class="flex flex-1 flex-col overflow-y-auto no-scrollbar">
                <nav class="mb-6 space-y-6">
                    <div>
                        <h2 class="mb-3 flex text-xs font-medium uppercase leading-5 text-gray-400"
                            :class="!isSidebarOpen ? 'justify-center' : 'justify-start'">
                            <span x-show="isSidebarOpen">Menu Portal</span>
                            <span x-show="!isSidebarOpen">•••</span>
                        </h2>

                        <ul class="flex flex-col gap-1">
                            @foreach ($menuPortal as $item)
                                @php $aktif = request()->routeIs(...(array) $item['pola']); @endphp
                                <li>
                                    <a href="{{ route($item['route']) }}"
                                        @if ($aktif) aria-current="page" @endif
                                        class="menu-item group {{ $aktif ? 'menu-item-active' : 'menu-item-inactive' }}"
                                        :class="!isSidebarOpen ? 'justify-center' : 'justify-start'">
                                        <span
                                            class="shrink-0 {{ $aktif ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}">
                                            @switch($item['icon'])
                                                @case('receipt')
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                                                    </svg>
                                                @break

                                                @case('history')
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                @break

                                                @case('key')
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                                    </svg>
                                                @break
                                            @endswitch
                                        </span>
                                        <span x-show="isSidebarOpen"
                                            class="truncate">{{ $item['label_desktop'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </nav>
            </div>

            {{-- Kartu Info Siswa di Bawah Sidebar Desktop --}}
            <div x-show="isSidebarOpen" class="border-t border-gray-100 py-4 dark:border-gray-800">
                <div class="rounded-xl bg-gray-50 px-3.5 py-3 dark:bg-white/[0.03]">
                    <p class="truncate text-xs font-semibold text-gray-800 dark:text-gray-200">{{ $userName }}</p>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                        NIS {{ $nis }}{{ $kelasNama ? ' · ' . $kelasNama : '' }}
                    </p>
                </div>
            </div>
        </aside>

        {{-- ========================================================= --}}
        {{-- MAIN AREA WRAPPER                                         --}}
        {{-- ========================================================= --}}
        <div class="flex min-w-0 flex-1 flex-col transition-all duration-300 ease-in-out"
            :class="($store.sidebar.isExpanded || $store.sidebar.isHovered) ? 'xl:ml-[290px]' : 'xl:ml-[90px]'"
            :style="isDesktop ? { marginLeft: sidebarWidth } : {}">

            {{-- HEADER VERSI MOBILE (< 768px) --}}
            <header
                class="sticky top-0 z-30 flex items-center justify-between border-b border-gray-200 bg-white/95 px-4 py-3 backdrop-blur-md md:hidden dark:border-gray-800 dark:bg-gray-900/95">
                <div class="flex min-w-0 items-center gap-2.5">
                    @if ($logoSekolah)
                        <img src="{{ $logoSekolah }}" alt="{{ $namaSekolah }}"
                            class="h-9 w-9 shrink-0 rounded-xl bg-white object-contain p-0.5 shadow-theme-xs">
                    @else
                        <div
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-sm font-bold text-white shadow-theme-xs">
                            {{ strtoupper(mb_substr($userName, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-gray-900 dark:text-white">{{ $userName }}</p>
                        <p class="truncate text-[11px] text-gray-500 dark:text-gray-400">
                            {{ $namaSekolah }} &bull; NIS {{ $nis }}
                        </p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    {{-- Toggle Theme Mobile --}}
                    <button type="button" @click="$store.theme.toggle()" aria-label="Ganti tema"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        <svg x-show="$store.theme.resolvedTheme === 'dark'" class="h-4 w-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg x-show="$store.theme.resolvedTheme !== 'dark'" class="h-4 w-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    {{-- Tombol Keluar Mobile --}}
                    <form method="POST" action="{{ route('logout') }}"
                        onsubmit="return confirm('Keluar dari akun siswa?')">
                        @csrf
                        <button type="submit" aria-label="Keluar"
                            class="flex h-9 w-9 items-center justify-center rounded-full border border-error-200 bg-error-50 text-error-600 dark:border-error-500/20 dark:bg-error-500/10 dark:text-error-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </header>

            {{-- HEADER VERSI DESKTOP (>= 768px) --}}
            <header
                class="sticky top-0 z-30 hidden w-full border-b border-gray-200 bg-white md:flex dark:border-gray-800 dark:bg-gray-900">
                <div class="flex grow items-center justify-between px-6 py-4">
                    <div class="flex items-center gap-3">
                        <button type="button" @click.stop="$store.sidebar.toggleExpanded()"
                            aria-label="Toggle sidebar"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-100 dark:border-gray-800 dark:text-gray-400 dark:hover:bg-white/5">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h16" />
                            </svg>
                        </button>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Portal Pembayaran SPP</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" @click="$store.theme.toggle()" aria-label="Ganti tema tampilan"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 hover:bg-gray-100 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800">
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

                        @if ($user)
                            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                                <button type="button" @click="open = !open"
                                    class="flex items-center gap-2.5 rounded-full py-1 ps-1 pe-2 hover:bg-gray-100 dark:hover:bg-white/5">
                                    <span
                                        class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-50 text-sm font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                                        {{ strtoupper(mb_substr($userName, 0, 1)) }}
                                    </span>
                                    <div class="text-left">
                                        <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                            {{ $userName }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">NIS {{ $nis }}
                                        </p>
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
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Siswa / Wali Murid</p>
                                    </div>
                                    <div class="py-1">
                                        <a href="{{ route('password.edit') }}"
                                            class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5">
                                            Ganti Password
                                        </a>
                                    </div>
                                    <div class="border-t border-gray-100 pt-1 dark:border-gray-800">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-error-600 hover:bg-error-50 dark:text-error-500 dark:hover:bg-error-500/10">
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

            {{-- ========================================================= --}}
            {{-- KONTEN UTAMA (Padding bawah ekstra di mobile utk tab bar) --}}
            {{-- ========================================================= --}}
            <main class="mx-auto w-full max-w-(--breakpoint-2xl) flex-1 p-4 pb-24 md:p-6 md:pb-8">
                <div class="mb-4 flex items-center justify-between md:mb-6">
                    <h1 class="text-lg font-bold text-gray-800 md:text-xl md:font-semibold dark:text-white/90">
                        {{ $title }}
                    </h1>
                    <nav aria-label="Breadcrumb" class="hidden md:block">
                        <ol class="flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400">
                            <li><a href="{{ route('siswa.dashboard') }}" class="hover:text-brand-500">Beranda</a>
                            </li>
                            <li>/</li>
                            <li class="font-medium text-gray-800 dark:text-white/90">{{ $title }}</li>
                        </ol>
                    </nav>
                </div>

                <div class="space-y-5 md:space-y-6">
                    <x-flash />
                    {{ $slot }}
                </div>
            </main>

            {{-- Footer hanya di Desktop --}}
            <footer
                class="hidden border-t border-gray-200 bg-white px-6 py-4 text-xs text-gray-500 md:block dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                &copy; {{ date('Y') }} {{ $namaSekolah }}. Hak Cipta Dilindungi.
            </footer>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- BOTTOM NAVIGATION BAR KHUSUS MOBILE (< 768px)             --}}
    {{-- ========================================================= --}}
    <nav aria-label="Navigasi Bawah"
        class="fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-white/95 px-2 py-1.5 backdrop-blur-md md:hidden dark:border-gray-800 dark:bg-gray-900/95">
        <div class="mx-auto grid max-w-md grid-cols-3 gap-1">
            @foreach ($menuPortal as $item)
                @php $aktif = request()->routeIs(...(array) $item['pola']); @endphp
                <a href="{{ route($item['route']) }}"
                    class="flex flex-col items-center justify-center rounded-xl py-1.5 text-[11px] font-medium transition {{ $aktif ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-white' }}">
                    @switch($item['icon'])
                        @case('receipt')
                            <svg class="mb-0.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg>
                        @break

                        @case('history')
                            <svg class="mb-0.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @break

                        @case('key')
                            <svg class="mb-0.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                        @break
                    @endswitch
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>

    @stack('scripts')
</body>

</html>
