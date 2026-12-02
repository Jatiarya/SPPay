@use('App\Support\Rupiah')
<x-layouts.app title="Dashboard">
    {{-- Banner Sambutan & Aksi Cepat Admin --}}
    <div
        class="flex flex-col justify-between gap-4 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] lg:flex-row lg:items-center md:p-6">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                    Ringkasan Keuangan &amp; Administrasi SPP
                </h2>
                <span class="badge badge-info">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Pantau realisasi pemasukan, tingkat pelunasan siswa, dan tagihan jatuh tempo secara real-time.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.tagihan.index') }}" class="btn btn-primary btn-sm">
                + Buat Tagihan Bulanan
            </a>
            <a href="{{ route('admin.siswa.import.form') }}" class="btn btn-secondary btn-sm">
                Impor Siswa
            </a>
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary btn-sm">
                Laporan &amp; Ekspor
            </a>
        </div>
    </div>

    {{-- 4 KPI Metric Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        {{-- Card 1: Pemasukan Bulan Ini + Perbandingan Bulan Lalu --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
            <div class="flex items-center justify-between">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                @if ($persenPerubahan >= 0)
                    <span
                        class="inline-flex items-center gap-0.5 rounded-full bg-success-50 px-2.5 py-0.5 text-xs font-semibold text-success-600 dark:bg-success-500/15 dark:text-success-400">
                        &uarr; {{ $persenPerubahan }}%
                    </span>
                @else
                    <span
                        class="inline-flex items-center gap-0.5 rounded-full bg-error-50 px-2.5 py-0.5 text-xs font-semibold text-error-600 dark:bg-error-500/15 dark:text-error-400">
                        &darr; {{ abs($persenPerubahan) }}%
                    </span>
                @endif
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Pemasukan
                    {{ now()->translatedFormat('F Y') }}</span>
                <h4 class="mt-1 truncate text-2xl font-bold text-gray-900 dark:text-white">
                    {{ Rupiah::format($pemasukanBulanIni) }}
                </h4>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Bulan lalu: {{ Rupiah::format($pemasukanBulanLalu) }}
                </p>
            </div>
        </div>

        {{-- Card 2: Tunggakan Lewat Tempo --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
            <div class="flex items-center justify-between">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="badge badge-danger">{{ $jumlahTerlambat }} Tagihan</span>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Tunggakan Lewat Tempo</span>
                <h4 class="mt-1 truncate text-2xl font-bold text-gray-900 dark:text-white">
                    {{ Rupiah::format($totalTunggakan) }}
                </h4>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Melewati batas jatuh tempo
                </p>
            </div>
        </div>

        {{-- Card 3: Tagihan Belum Lunas --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
            <div class="flex items-center justify-between">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <span class="badge badge-warning">{{ $jumlahSebagian }} Cicilan</span>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Tagihan Belum Lunas</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                    {{ number_format($tagihanBelumLunas, 0, ',', '.') }}
                </h4>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    {{ $jumlahBelum }} belum bayar &bull; {{ $jumlahLunas }} lunas
                </p>
            </div>
        </div>

        {{-- Card 4: Siswa Aktif --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
            <div class="flex items-center justify-between">
                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15 dark:text-brand-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <span class="badge badge-info">Total {{ number_format($totalSiswa, 0, ',', '.') }}</span>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Siswa Aktif</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                    {{ number_format($siswaAktif, 0, ',', '.') }}
                </h4>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Peserta didik terdaftar aktif
                </p>
            </div>
        </div>
    </div>

    {{-- Baris Visualisasi: Grafik Tren 6 Bulan + Rasio Pelunasan & Metode Bayar --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        {{-- Grafik Bar Tren Pemasukan 6 Bulan Terakhir (7 Kolom) --}}
        <div class="flex flex-col justify-between rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] xl:col-span-7 md:p-6"
            x-data="{ aktifIndex: {{ $trenBulanan->count() - 1 }} }">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                        Tren Pemasukan SPP (6 Bulan Terakhir)
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Arahkan kursor atau sentuh batang bulan untuk melihat rincian pemasukan
                    </p>
                </div>

                @php $bulanTerakhir = $trenBulanan->last(); @endphp
                <div class="text-right">
                    <span class="text-xs text-gray-500 dark:text-gray-400">Pemasukan Tertinggi</span>
                    <p class="text-sm font-bold text-brand-600 dark:text-brand-400">
                        {{ Rupiah::format($trenBulanan->max('total') ?? 0) }}
                    </p>
                </div>
            </div>

            {{-- Bar Chart Native Responsive --}}
            <div class="mt-6 grid grid-cols-6 items-end gap-3 pt-8 sm:gap-5" style="height: 230px;">
                @foreach ($trenBulanan as $idx => $item)
                    @php
                        $persenTinggi = $item['total'] > 0 ? max(10, round(($item['total'] / $maksTren) * 100)) : 4;
                    @endphp
                    <div class="group relative flex h-full flex-col items-center justify-end"
                        @mouseenter="aktifIndex = {{ $idx }}">
                        {{-- Tooltip Nominal --}}
                        <div x-show="aktifIndex === {{ $idx }}" x-cloak
                            class="absolute -top-7 z-10 whitespace-nowrap rounded-lg bg-gray-900 px-2.5 py-1 text-[11px] font-semibold text-white shadow-theme-sm dark:bg-gray-800">
                            {{ Rupiah::format($item['total']) }}
                        </div>

                        {{-- Batang Grafik --}}
                        <div
                            class="flex w-full max-w-[44px] flex-1 items-end justify-center rounded-t-xl bg-gray-100/80 p-1 dark:bg-white/[0.03]">
                            <div style="height: {{ $persenTinggi }}%"
                                :class="aktifIndex === {{ $idx }} ? 'bg-brand-500' :
                                    'bg-brand-500/45 group-hover:bg-brand-500/80'"
                                class="w-full rounded-lg transition-all duration-300"></div>
                        </div>

                        <span class="mt-2.5 text-xs font-medium text-gray-600 dark:text-gray-400">
                            {{ $item['singkat'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kartu Tingkat Kolektibilitas & Metode Pembayaran (5 Kolom) --}}
        <div
            class="flex flex-col justify-between space-y-5 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] xl:col-span-5 md:p-6">
            <div>
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Tingkat Pelunasan SPP</h3>
                    <span
                        class="text-lg font-bold text-brand-600 dark:text-brand-400">{{ $rasioKolektibilitas }}%</span>
                </div>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    {{ Rupiah::format($totalTerbayarNominal) }} terbayar dari total
                    {{ Rupiah::format($totalTagihanNominal) }}
                </p>

                {{-- Progress Bar Pelunasan --}}
                <div class="mt-3 h-3 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                    <div class="h-full rounded-full bg-brand-500 transition-all duration-500"
                        style="width: {{ min(100, $rasioKolektibilitas) }}%"></div>
                </div>
            </div>

            {{-- Komposisi Metode Bayar Bulan Ini --}}
            @php
                $totalBulanIniMetode = max(1, $pemasukanTunai + $pemasukanOnline);
                $persenTunai =
                    $pemasukanTunai + $pemasukanOnline > 0 ? round(($pemasukanTunai / $totalBulanIniMetode) * 100) : 0;
                $persenOnline = $pemasukanTunai + $pemasukanOnline > 0 ? 100 - $persenTunai : 0;
            @endphp
            <div class="space-y-3 border-t border-gray-100 pt-4 dark:border-gray-800">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Kanal Pembayaran Bulan Ini
                </h4>

                <div class="grid grid-cols-2 gap-3">
                    <div
                        class="rounded-xl border border-gray-100 bg-gray-50/70 p-3 dark:border-gray-800 dark:bg-white/[0.02]">
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>Tunai Loket</span>
                            <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $persenTunai }}%</span>
                        </div>
                        <p class="mt-1 truncate text-sm font-bold text-gray-900 dark:text-white">
                            {{ Rupiah::format($pemasukanTunai) }}
                        </p>
                    </div>

                    <div
                        class="rounded-xl border border-gray-100 bg-gray-50/70 p-3 dark:border-gray-800 dark:bg-white/[0.02]">
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>Online Midtrans</span>
                            <span class="font-semibold text-brand-600 dark:text-brand-400">{{ $persenOnline }}%</span>
                        </div>
                        <p class="mt-1 truncate text-sm font-bold text-gray-900 dark:text-white">
                            {{ Rupiah::format($pemasukanOnline) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris Bawah: Pembayaran Terbaru & Tunggakan Terlama --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        {{-- Pembayaran Terbaru (5 Kolom) --}}
        <div
            class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] xl:col-span-5 md:p-6">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Pembayaran Terbaru</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Transaksi masuk terakhir</p>
                </div>
                <a href="{{ route('admin.laporan.index') }}" class="link text-xs">Semua Laporan &rarr;</a>
            </div>

            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($pembayaranTerbaru as $bayar)
                    <div class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-gray-900 dark:text-white">
                                {{ $bayar->tagihan?->siswa?->nama ?? '-' }}
                            </p>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                {{ $bayar->tagihan?->periode?->translatedFormat('M Y') ?? '-' }} &bull;
                                <span class="uppercase">{{ $bayar->metode }}</span> &bull;
                                {{ $bayar->dibayar_pada->diffForHumans() }}
                            </p>
                        </div>

                        <div class="shrink-0 text-right">
                            <p class="text-sm font-bold text-success-600">+{{ Rupiah::format($bayar->jumlah) }}</p>
                            <a href="{{ route('kuitansi.show', $bayar) }}" target="_blank"
                                class="text-[11px] font-medium text-brand-600 hover:underline dark:text-brand-400">
                                Kuitansi PDF
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-gray-500">Belum ada transaksi pembayaran.</p>
                @endforelse
            </div>
        </div>

        {{-- Tunggakan Terlama (7 Kolom) --}}
        <div
            class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-5 pt-5 pb-3 dark:border-gray-800 dark:bg-white/[0.03] xl:col-span-7 sm:px-6">
            <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">Tunggakan Lewat Jatuh Tempo</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Prioritas tagihan siswa yang paling lama
                        tertunggak</p>
                </div>
                <a href="{{ route('admin.tagihan.index', ['status' => 'belum']) }}" class="btn btn-secondary btn-sm">
                    Semua Tagihan
                </a>
            </div>

            <div class="max-w-full overflow-x-auto custom-scrollbar">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-y border-gray-100 dark:border-gray-800">
                            <th class="py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Siswa</th>
                            <th class="py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Periode</th>
                            <th class="py-3 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Keterlambatan</th>
                            <th class="py-3 text-right text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Sisa</th>
                            <th class="py-3 text-right text-xs font-medium uppercase text-gray-500 dark:text-gray-400">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($tunggakanTerlama as $tagihan)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="py-3 pr-3">
                                    <div class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                            {{ strtoupper(mb_substr($tagihan->siswa->nama, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90">
                                                {{ $tagihan->siswa->nama }}
                                            </p>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                NIS: {{ $tagihan->siswa->nis }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 pr-3 text-sm text-gray-600 dark:text-gray-300">
                                    {{ $tagihan->periode->translatedFormat('M Y') }}
                                </td>
                                <td class="py-3 pr-3 text-xs">
                                    <span class="badge badge-danger">
                                        +{{ (int) $tagihan->jatuh_tempo->diffInDays(today()) }} hari
                                    </span>
                                </td>
                                <td class="py-3 pr-3 text-right text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ Rupiah::format($tagihan->sisa()) }}
                                </td>
                                <td class="py-3 text-right text-sm">
                                    <a href="{{ route('admin.tagihan.show', $tagihan) }}"
                                        class="btn btn-secondary btn-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada tunggakan lewat jatuh tempo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
