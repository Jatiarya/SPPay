@php
    $isSiswa = auth()->user()?->role->value === 'siswa';
    $layout = $isSiswa ? 'layouts.portal' : 'layouts.app';
@endphp

<x-dynamic-component :component="$layout" title="Ganti Password">
    <div class="mx-auto w-full max-w-lg md:mx-0">
        @if ($isSiswa)
            <a href="{{ route('siswa.dashboard') }}" class="link mb-3 inline-flex items-center gap-1 text-sm md:hidden">
                &larr; Kembali ke Tagihan
            </a>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="card space-y-5">
            @csrf
            @method('PUT')

            <div class="flex items-start gap-3 border-b border-gray-100 pb-4 dark:border-gray-800">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Perbarui Password Akun</h2>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                        Gunakan kombinasi minimal 8 karakter (huruf dan angka) yang tidak dipakai di layanan lain.
                    </p>
                </div>
            </div>

            <x-field name="current_password" label="Password saat ini" type="password" required
                autocomplete="current-password" />
            <x-field name="password" label="Password baru (minimal 8, huruf dan angka)" type="password" required
                autocomplete="new-password" />
            <x-field name="password_confirmation" label="Ulangi password baru" type="password" required
                autocomplete="new-password" />

            <div class="pt-1">
                <button type="submit" class="btn btn-primary w-full sm:w-auto">
                    Simpan Password Baru
                </button>
            </div>
        </form>
    </div>
</x-dynamic-component>
