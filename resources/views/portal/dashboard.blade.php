@use('App\Support\Rupiah')
<x-layouts.portal title="Tagihan Saya">

    {{-- ========================================================= --}}
    {{-- TAMPILAN MOBILE (< 768px): Wallet Summary + Card List     --}}
    {{-- ========================================================= --}}
    <div class="space-y-4 md:hidden">
        {{-- Hero Wallet Card --}}
        <div class="rounded-2xl bg-gradient-to-br from-brand-600 to-brand-500 p-5 text-white shadow-theme-md">
            <div class="flex items-center justify-between">
                <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-xs font-medium">
                    Kelas {{ $siswa->kelas->nama }}
                </span>
                @if ($jumlahTerlambat > 0)
                    <span class="rounded-full bg-error-500 px-2.5 py-0.5 text-xs font-semibold text-white">
                        {{ $jumlahTerlambat }} Bulan Terlambat
                    </span>
                @else
                    <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-xs font-medium">
                        Siswa Aktif
                    </span>
                @endif
            </div>

            <div class="mt-4">
                <p class="text-xs text-white/80">Total Tagihan Belum Dibayar</p>
                <p class="mt-1 text-3xl font-bold tracking-tight">{{ Rupiah::format($totalSisa) }}</p>
            </div>

            <div class="mt-4 flex items-center justify-between border-t border-white/15 pt-3 text-xs text-white/90">
                <span>Bayar via QRIS, VA, atau Tunai</span>
                <a href="{{ route('siswa.riwayat') }}" class="font-semibold underline">Riwayat &rarr;</a>
            </div>
        </div>

        {{-- Daftar Kartu Tagihan Bulanan (Mobile Card List) --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90">Daftar Tagihan Bulanan</h2>
                <span class="text-xs text-gray-500">{{ $daftar->total() }} tagihan</span>
            </div>

            @forelse ($daftar as $item)
                <a href="{{ route('siswa.tagihan.show', $item) }}"
                    class="block rounded-2xl border border-gray-200 bg-white p-4 transition active:scale-[0.99] dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-base font-bold text-gray-900 dark:text-white">
                                {{ $item->periode->translatedFormat('F Y') }}
                            </p>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                Jatuh tempo: {{ $item->jatuh_tempo->translatedFormat('d M Y') }}
                            </p>
                        </div>
                        <x-status :tagihan="$item" />
                    </div>

                    <div class="mt-3 flex items-end justify-between border-t border-gray-100 pt-3 dark:border-gray-800">
                        <div>
                            <span class="text-[11px] text-gray-500 dark:text-gray-400">
                                {{ $item->sisa() > 0 ? 'Sisa Tagihan' : 'Total Lunas' }}
                            </span>
                            <p
                                class="text-base font-bold {{ $item->sisa() > 0 ? 'text-gray-900 dark:text-white' : 'text-success-600' }}">
                                {{ Rupiah::format($item->sisa() > 0 ? $item->sisa() : $item->total) }}
                            </p>
                        </div>

                        <span
                            class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-semibold {{ $item->sisa() > 0 ? 'bg-brand-500 text-white' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }}">
                            {{ $item->sisa() > 0 ? 'Bayar Sekarang' : 'Detail' }} &rarr;
                        </span>
                    </div>
                </a>
            @empty
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-8 text-center text-sm text-gray-500 dark:border-gray-800 dark:bg-white/[0.03]">
                    Belum ada tagihan SPP.
                </div>
            @endforelse
        </div>

        @if ($daftar->hasPages())
            <div class="pt-2">{{ $daftar->links() }}</div>
        @endif
    </div>

    {{-- ========================================================= --}}
    {{-- TAMPILAN DESKTOP (>= 768px): Dashboard & Tabel Lengkap    --}}
    {{-- ========================================================= --}}
    <div class="hidden space-y-6 md:block">
        {{-- Kartu Profil Singkat Siswa --}}
        <div
            class="flex flex-col justify-between gap-4 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03] sm:flex-row sm:items-center">
            <div class="flex items-center gap-4">
                <div
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-brand-50 text-lg font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    {{ strtoupper(mb_substr($siswa->nama, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ $siswa->nama }}</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">NIS {{ $siswa->nis }} · Kelas
                        {{ $siswa->kelas->nama }}</p>
                </div>
            </div>
            <div
                class="rounded-xl border border-brand-200 bg-brand-50/70 px-4 py-2.5 text-xs text-brand-700 dark:border-brand-500/20 dark:bg-brand-500/10 dark:text-brand-300">
                Pembayaran dapat dilakukan secara online (QRIS / Virtual Account) maupun tunai di sekolah.
            </div>
        </div>

        {{-- 2 Metric Cards Ringkasan Tagihan Siswa --}}
        <div class="grid grid-cols-2 gap-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15 dark:text-brand-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div class="mt-5 flex items-end justify-between">
                    <div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Total Belum Dibayar</span>
                        <h4 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90">
                            {{ Rupiah::format($totalSisa) }}</h4>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="mt-5 flex items-end justify-between">
                    <div>
                        <span class="text-sm text-gray-500 dark:text-gray-400">Tagihan Terlambat</span>
                        <h4 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white/90">{{ $jumlahTerlambat }}
                            Bulan</h4>
                    </div>
                    @if ($jumlahTerlambat > 0)
                        <span
                            class="inline-flex items-center rounded-full bg-error-50 px-2.5 py-0.5 text-xs font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500">
                            Perlu Segera Dibayar
                        </span>
                    @else
                        <span
                            class="inline-flex items-center rounded-full bg-success-50 px-2.5 py-0.5 text-xs font-medium text-success-600 dark:bg-success-500/15 dark:text-success-500">
                            Aman
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Tabel Daftar Tagihan Siswa --}}
        <div
            class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-6 pt-4 pb-3 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Daftar Tagihan SPP</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Rincian tagihan bulanan beserta status
                        pembayaran</p>
                </div>
                <a href="{{ route('siswa.riwayat') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    Riwayat Pembayaran
                </a>
            </div>

            <div class="max-w-full overflow-x-auto custom-scrollbar">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-y border-gray-100 dark:border-gray-800">
                            <th class="py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Periode</th>
                            <th class="py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Jatuh Tempo</th>
                            <th class="py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Total</th>
                            <th class="py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Sisa</th>
                            <th class="py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Status</th>
                            <th class="py-3 text-right text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($daftar as $item)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="py-3.5 pr-4 text-sm font-medium text-gray-800 dark:text-white/90">
                                    {{ $item->periode->translatedFormat('F Y') }}
                                </td>
                                <td class="py-3.5 pr-4 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $item->jatuh_tempo->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-3.5 pr-4 text-sm text-gray-600 dark:text-gray-300">
                                    {{ Rupiah::format($item->total) }}
                                </td>
                                <td class="py-3.5 pr-4 text-sm font-semibold text-gray-800 dark:text-white/90">
                                    {{ Rupiah::format($item->sisa()) }}
                                </td>
                                <td class="py-3.5 pr-4 text-sm">
                                    <x-status :tagihan="$item" />
                                </td>
                                <td class="py-3.5 text-right text-sm">
                                    <a href="{{ route('siswa.tagihan.show', $item) }}"
                                        class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-brand-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:text-brand-400">
                                        {{ $item->sisa() > 0 ? 'Bayar / Detail' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Belum ada tagihan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($daftar->hasPages())
                <div class="mt-4 border-t border-gray-100 pt-4 dark:border-gray-800">
                    {{ $daftar->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.portal>
