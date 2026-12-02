@use('App\Support\Rupiah')
<x-layouts.portal title="Riwayat Pembayaran">

    {{-- ========================================================= --}}
    {{-- TAMPILAN MOBILE (< 768px): Kartu Riwayat + Tombol PDF     --}}
    {{-- ========================================================= --}}
    <div class="space-y-3 md:hidden">
        @forelse ($daftar as $item)
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <a href="{{ route('siswa.tagihan.show', $item->tagihan) }}"
                            class="text-base font-bold text-gray-900 hover:text-brand-600 dark:text-white">
                            SPP {{ $item->tagihan->periode->translatedFormat('F Y') }}
                        </a>
                        <p class="mt-0.5 font-mono text-[11px] text-gray-500">{{ $item->nomor }}</p>
                    </div>
                    @if ($item->dibatalkan())
                        <span class="badge badge-danger">Dibatalkan</span>
                    @else
                        <span class="badge badge-success">Berlaku</span>
                    @endif
                </div>

                <div class="mt-3 flex items-center justify-between border-t border-gray-100 pt-3 dark:border-gray-800">
                    <div>
                        <p class="text-[11px] text-gray-500">
                            {{ $item->dibayar_pada->translatedFormat('d M Y, H:i') }} &bull;
                            <span class="uppercase">{{ $item->metode }}</span>
                        </p>
                        <p class="mt-0.5 text-base font-bold text-gray-900 dark:text-white">
                            {{ Rupiah::format($item->jumlah) }}
                        </p>
                    </div>

                    @if (!$item->dibatalkan())
                        <a href="{{ route('kuitansi.show', $item) }}" target="_blank" class="btn btn-secondary btn-sm">
                            Kuitansi PDF
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div
                class="rounded-2xl border border-gray-200 bg-white p-8 text-center text-sm text-gray-500 dark:border-gray-800 dark:bg-white/[0.03]">
                Belum ada riwayat pembayaran.
            </div>
        @endforelse

        @if ($daftar->hasPages())
            <div class="pt-2">{{ $daftar->links() }}</div>
        @endif
    </div>

    {{-- ========================================================= --}}
    {{-- TAMPILAN DESKTOP (>= 768px): Tabel Riwayat Lengkap        --}}
    {{-- ========================================================= --}}
    <div class="hidden md:block">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Waktu</th>
                        <th>Periode</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th class="text-right">Kuitansi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $item)
                        <tr>
                            <td class="font-mono text-xs">{{ $item->nomor }}</td>
                            <td>{{ $item->dibayar_pada->translatedFormat('d M Y H:i') }}</td>
                            <td>
                                <a class="link" href="{{ route('siswa.tagihan.show', $item->tagihan) }}">
                                    {{ $item->tagihan->periode->translatedFormat('F Y') }}
                                </a>
                            </td>
                            <td><span class="badge badge-gray uppercase">{{ $item->metode }}</span></td>
                            <td class="font-semibold">{{ Rupiah::format($item->jumlah) }}</td>
                            <td>
                                @if ($item->dibatalkan())
                                    <span class="font-semibold text-error-600">Dibatalkan</span>
                                @else
                                    <span class="font-semibold text-success-600">Berlaku</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if (!$item->dibatalkan())
                                    <a href="{{ route('kuitansi.show', $item) }}" target="_blank"
                                        class="btn btn-secondary btn-sm">
                                        Kuitansi PDF
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-500">Belum ada pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftar->hasPages())
            <div class="mt-4">{{ $daftar->links() }}</div>
        @endif
    </div>

</x-layouts.portal>
