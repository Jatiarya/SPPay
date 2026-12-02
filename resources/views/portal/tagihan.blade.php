@use('App\Support\Rupiah')
<x-layouts.portal title="Detail Tagihan">
    <a href="{{ route('siswa.dashboard') }}" class="link inline-flex items-center gap-1 text-sm">
        &larr; Kembali ke Tagihan Saya
    </a>

    <x-ringkasan-tagihan :tagihan="$tagihan" />

    {{-- Pembayaran Online Langsung di Halaman --}}
    @if ($tagihan->sisa() > 0 && $midtransAktif)
        @php
            $saranCicilan = $tagihan->nominalPerCicilan() ? min($tagihan->nominalPerCicilan(), $tagihan->sisa()) : null;
        @endphp

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Form Pilih Metode & Nominal --}}
            <form method="POST" action="{{ route('siswa.midtrans.charge', $tagihan) }}" class="card space-y-5"
                x-data="{
                    jumlah: {{ old('jumlah', $saranCicilan ?: $tagihan->sisa()) }},
                    channel: '{{ old('channel', 'qris') }}'
                }">
                @csrf
                <div>
                    <h2 class="text-base font-semibold md:text-lg">Bayar SPP Online</h2>
                    <p class="text-xs text-slate-500">Pilih nominal dan metode pembayaran langsung tanpa popup eksternal.
                    </p>
                </div>

                <div>
                    <label for="jumlah_online" class="form-label">1. Nominal Pembayaran (Rp)</label>
                    <input id="jumlah_online" type="number" name="jumlah" min="1000" max="{{ $tagihan->sisa() }}"
                        x-model="jumlah" required class="form-input">
                    @error('jumlah')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror

                    <div class="mt-2 flex flex-wrap gap-2">
                        <button type="button" class="btn btn-secondary btn-sm"
                            @click="jumlah = {{ $tagihan->sisa() }}">
                            Bayar Lunas ({{ Rupiah::format($tagihan->sisa()) }})
                        </button>
                        @if ($saranCicilan && $saranCicilan < $tagihan->sisa())
                            <button type="button" class="btn btn-secondary btn-sm"
                                @click="jumlah = {{ $saranCicilan }}">
                                Bayar 1x Cicilan ({{ Rupiah::format($saranCicilan) }})
                            </button>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="form-label">2. Pilih Metode Pembayaran</span>
                    <div class="grid gap-2.5 sm:grid-cols-2">
                        @foreach ($daftarChannel as $kode => $info)
                            <label @click="channel = '{{ $kode }}'"
                                :class="channel === '{{ $kode }}'
                                    ?
                                    'border-brand-500 bg-brand-50/70 ring-1 ring-brand-500 dark:bg-brand-500/15' :
                                    'border-gray-200 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/[0.03]'"
                                class="flex cursor-pointer items-start gap-2.5 rounded-xl border p-3 transition">
                                <input type="radio" name="channel" value="{{ $kode }}" x-model="channel"
                                    class="mt-1 h-4 w-4 text-brand-500 focus:ring-brand-500">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span
                                            class="text-sm font-semibold text-gray-900 dark:text-white">{{ $info['nama'] }}</span>
                                        <span class="badge badge-gray text-[10px]">{{ $info['grup'] }}</span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                        {{ $info['keterangan'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('channel')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-1">
                    <button type="submit" class="btn btn-primary w-full sm:w-auto">
                        Buat Kode Pembayaran
                    </button>
                </div>
            </form>

            {{-- Kartu Instruksi Pembayaran Aktif (QRIS / Nomor VA) --}}
            @if ($transaksiPending)
                <div class="card flex flex-col justify-between space-y-4 border-brand-500/40" x-data="{ salinSukses: false }">
                    <div class="space-y-4">
                        <div
                            class="flex items-start justify-between gap-2 border-b border-gray-100 pb-3 dark:border-gray-800">
                            <div>
                                <span class="badge badge-warning">Menunggu Pembayaran</span>
                                <h3 class="mt-1.5 text-base font-semibold text-gray-900 dark:text-white">
                                    {{ $transaksiPending->labelChannel() }}
                                </h3>
                                <p class="font-mono text-xs text-slate-500">{{ $transaksiPending->order_id }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-slate-500">Total Bayar</span>
                                <p class="text-lg font-bold text-brand-600 dark:text-brand-400">
                                    {{ Rupiah::format($transaksiPending->jumlah) }}
                                </p>
                            </div>
                        </div>

                        {{-- Tampilan QRIS / GoPay --}}
                        @if ($transaksiPending->qr_url)
                            <div
                                class="flex flex-col items-center rounded-xl border border-gray-200 bg-white p-4 text-center">
                                <img src="{{ $transaksiPending->qr_url }}" alt="Kode QR Pembayaran"
                                    class="h-52 w-52 object-contain">
                                <p class="mt-2 text-xs text-slate-600">
                                    Scan kode QR di atas menggunakan aplikasi Mobile Banking (BCA, BRI, Mandiri, BNI,
                                    dll.) atau E-Wallet (GoPay, OVO, DANA, ShopeePay).
                                </p>
                            </div>
                        @elseif ($transaksiPending->kode_bayar)
                            {{-- Tampilan Nomor Virtual Account / Mandiri Bill --}}
                            <div
                                class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                                <p class="text-xs text-slate-500">
                                    {{ $transaksiPending->channel === 'mandiri_va' ? 'Kode Perusahaan - Kode Bayar' : 'Nomor Virtual Account' }}
                                </p>
                                <div class="mt-1 flex flex-wrap items-center justify-between gap-2">
                                    <span
                                        class="font-mono text-lg font-bold tracking-wider text-gray-900 sm:text-xl dark:text-white">
                                        {{ $transaksiPending->kode_bayar }}
                                    </span>
                                    <button type="button"
                                        @click="navigator.clipboard.writeText('{{ $transaksiPending->kode_bayar }}'); salinSukses = true; setTimeout(() => salinSukses = false, 2000)"
                                        class="btn btn-secondary btn-sm shrink-0">
                                        <span x-show="!salinSukses">Salin Nomor</span>
                                        <span x-show="salinSukses" x-cloak class="text-success-600">Tersalin!</span>
                                    </button>
                                </div>
                            </div>
                        @endif

                        @if ($transaksiPending->kedaluwarsa_pada)
                            <p class="text-xs text-slate-500">
                                Batas waktu pembayaran:
                                <strong class="text-gray-800 dark:text-gray-200">
                                    {{ $transaksiPending->kedaluwarsa_pada->translatedFormat('d F Y, H:i') }}
                                </strong>
                            </p>
                        @endif
                    </div>

                    <div class="border-t border-gray-100 pt-3 dark:border-gray-800">
                        <form method="POST" action="{{ route('siswa.midtrans.cek-status', $transaksiPending) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary w-full">
                                Saya Sudah Bayar — Cek Status Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Riwayat Transaksi Tagihan Ini (Adaptive Mobile Card + Desktop Table) --}}
    <div class="space-y-3">
        <h2 class="text-base font-semibold md:text-lg">Transaksi Pembayaran</h2>

        {{-- Versi Mobile (< 768px) --}}
        <div class="space-y-2.5 md:hidden">
            @forelse ($tagihan->pembayaran as $item)
                <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs text-gray-500">{{ $item->nomor }}</span>
                        @if ($item->dibatalkan())
                            <span class="badge badge-danger">Dibatalkan</span>
                        @else
                            <span class="badge badge-success">Berlaku</span>
                        @endif
                    </div>
                    <div class="mt-2 flex items-end justify-between gap-2">
                        <div>
                            <p class="text-base font-bold text-gray-900 dark:text-white">
                                {{ Rupiah::format($item->jumlah) }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $item->dibayar_pada->translatedFormat('d M Y, H:i') }}
                            </p>
                            @if ($item->dibatalkan())
                                <p class="mt-1 text-xs text-error-600">{{ $item->alasan_batal }}</p>
                            @endif
                        </div>
                        @if (!$item->dibatalkan())
                            <a href="{{ route('kuitansi.show', $item) }}" target="_blank"
                                class="btn btn-secondary btn-sm">
                                Kuitansi PDF
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div
                    class="rounded-2xl border border-gray-200 bg-white p-6 text-center text-sm text-gray-500 dark:border-gray-800 dark:bg-white/[0.03]">
                    Belum ada pembayaran.
                </div>
            @endforelse
        </div>

        {{-- Versi Desktop (>= 768px) --}}
        <div class="table-wrap hidden md:block">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Waktu</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th class="text-right">Kuitansi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tagihan->pembayaran as $item)
                        <tr>
                            <td class="font-mono text-xs">{{ $item->nomor }}</td>
                            <td>{{ $item->dibayar_pada->translatedFormat('d M Y H:i') }}</td>
                            <td class="font-semibold">{{ Rupiah::format($item->jumlah) }}</td>
                            <td>
                                @if ($item->dibatalkan())
                                    <span class="font-semibold text-error-600">Dibatalkan:</span>
                                    {{ $item->alasan_batal }}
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
                            <td colspan="5">Belum ada pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.portal>
