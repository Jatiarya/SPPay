@php
    $notifikasi = [
        'success' => [
            'kelas' =>
                'border-success-200 bg-success-50/90 text-success-800 dark:border-success-500/30 dark:bg-success-500/10 dark:text-success-300',
            'ikon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        'error' => [
            'kelas' =>
                'border-error-200 bg-error-50/90 text-error-800 dark:border-error-500/30 dark:bg-error-500/10 dark:text-error-300',
            'ikon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        'galat' => [
            'kelas' =>
                'border-error-200 bg-error-50/90 text-error-800 dark:border-error-500/30 dark:bg-error-500/10 dark:text-error-300',
            'ikon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        'info' => [
            'kelas' =>
                'border-brand-200 bg-brand-50/90 text-brand-800 dark:border-brand-500/30 dark:bg-brand-500/10 dark:text-brand-300',
            'ikon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    ];
@endphp

@foreach ($notifikasi as $jenis => $gaya)
    @if (session($jenis))
        <div x-data="{ tampil: true }" x-show="tampil" x-transition role="status"
            class="flex items-start justify-between gap-3 rounded-xl border p-3.5 text-sm shadow-theme-xs {{ $gaya['kelas'] }}">
            <div class="flex items-start gap-2.5">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $gaya['ikon'] }}" />
                </svg>
                <span class="leading-relaxed">{{ session($jenis) }}</span>
            </div>
            <button type="button" @click="tampil = false" aria-label="Tutup"
                class="rounded-lg p-1 opacity-70 transition hover:bg-black/5 hover:opacity-100 dark:hover:bg-white/10">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif
@endforeach

@if (session('akun'))
    <div x-data="{ salin: false }"
        class="rounded-2xl border border-warning-300 bg-warning-50/90 p-4 text-sm text-warning-950 shadow-theme-xs dark:border-warning-500/30 dark:bg-warning-500/10 dark:text-warning-200">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="space-y-1">
                <p class="flex items-center gap-1.5 font-semibold text-warning-800 dark:text-warning-300">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>Catat sekarang — password sementara hanya ditampilkan sekali.</span>
                </p>
                <div class="flex flex-wrap gap-x-6 gap-y-1 pt-1 text-xs sm:text-sm">
                    <p>Username: <code
                            class="rounded bg-white/80 px-2 py-0.5 font-mono font-bold text-gray-900 dark:bg-gray-900 dark:text-white">{{ session('akun')['username'] }}</code>
                    </p>
                    <p>Password: <code
                            class="rounded bg-white/80 px-2 py-0.5 font-mono font-bold text-gray-900 dark:bg-gray-900 dark:text-white">{{ session('akun')['password'] }}</code>
                    </p>
                </div>
            </div>

            <button type="button"
                @click="navigator.clipboard.writeText('Username: {{ session('akun')['username'] }} | Password: {{ session('akun')['password'] }}'); salin = true; setTimeout(() => salin = false, 2000)"
                class="btn btn-secondary btn-sm shrink-0">
                <span x-show="!salin">Salin Akun</span>
                <span x-show="salin" x-cloak class="text-success-600">Tersalin!</span>
            </button>
        </div>
    </div>
@endif

@if ($errors->any())
    <div role="alert"
        class="rounded-xl border border-error-200 bg-error-50/90 p-3.5 text-sm text-error-800 dark:border-error-500/30 dark:bg-error-500/10 dark:text-error-300">
        <p class="mb-1 font-semibold">Periksa kembali isian berikut:</p>
        <ul class="list-inside list-disc space-y-0.5 text-xs sm:text-sm">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif
