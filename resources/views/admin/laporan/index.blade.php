@use('App\Support\Rupiah')
<x-layouts.app title="Laporan & Ekspor Keuangan">
    {{-- Kartu Ringkasan --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="card">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Pemasukan (Periode Filter)</p>
            <p class="mt-1 text-2xl font-bold text-success-600">{{ Rupiah::format($totalPemasukan) }}</p>
            <p class="mt-1 text-xs text-gray-500">{{ $jumlahTransaksi }} transaksi sah</p>
        </div>

        <div class="card">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Sisa Tunggakan Aktif</p>
            <p class="mt-1 text-2xl font-bold text-error-600">{{ Rupiah::format($totalTunggakan) }}</p>
            <p class="mt-1 text-xs text-gray-500">Seluruh tagihan belum lunas</p>
        </div>

        <div class="card flex flex-col justify-between">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Ekspor Laporan Terfilter</p>
            <div class="mt-3 flex flex-wrap gap-2">
                <a href="{{ route('admin.laporan.excel', request()->query()) }}" class="btn btn-primary btn-sm">
                    Ekspor Excel (.xls)
                </a>
                <a href="{{ route('admin.laporan.csv', request()->query()) }}" class="btn btn-secondary btn-sm">
                    Ekspor CSV
                </a>
                <a href="{{ route('admin.laporan.pdf', request()->query()) }}" target="_blank"
                    class="btn btn-secondary btn-sm">
                    Cetak / PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Form Filter --}}
    <form method="GET" class="card flex flex-wrap items-end gap-3">
        <div>
            <label for="dari" class="form-label">Dari Tanggal</label>
            <input id="dari" type="date" name="dari" value="{{ $filter['dari'] }}" class="form-input">
        </div>
        <div>
            <label for="sampai" class="form-label">Sampai Tanggal</label>
            <input id="sampai" type="date" name="sampai" value="{{ $filter['sampai'] }}" class="form-input">
        </div>
        <div>
            <label for="kelas_id" class="form-label">Kelas</label>
            <select id="kelas_id" name="kelas_id" class="form-input">
                <option value="">Semua Kelas</option>
                @foreach ($daftarKelas as $kelas)
                    <option value="{{ $kelas->id }}" @selected($filter['kelas_id'] === $kelas->id)>{{ $kelas->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="metode" class="form-label">Metode</label>
            <select id="metode" name="metode" class="form-input">
                <option value="">Semua Metode</option>
                <option value="tunai" @selected($filter['metode'] === 'tunai')>Tunai</option>
                <option value="midtrans" @selected($filter['metode'] === 'midtrans')>Midtrans / Online</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Terapkan Filter</button>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    {{-- Tabel Rincian Transaksi --}}
    <div class="card">
        <h3 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">Rincian Transaksi Pembayaran</h3>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>No. Kuitansi</th>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Periode SPP</th>
                        <th>Metode</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Kuitansi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPembayaran as $item)
                        <tr>
                            <td class="font-mono text-xs font-semibold">{{ $item->nomor }}</td>
                            <td>{{ $item->dibayar_pada->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="font-medium text-gray-900 dark:text-white">
                                    {{ $item->tagihan?->siswa?->nama ?? '-' }}</div>
                                <div class="text-xs text-gray-500">NIS: {{ $item->tagihan?->siswa?->nis ?? '-' }}</div>
                            </td>
                            <td>{{ $item->tagihan?->nama_kelas ?? '-' }}</td>
                            <td>{{ $item->tagihan?->periode?->translatedFormat('F Y') ?? '-' }}</td>
                            <td><span class="badge badge-gray uppercase">{{ $item->metode }}</span></td>
                            <td class="text-right font-semibold text-gray-900 dark:text-white">
                                {{ Rupiah::format($item->jumlah) }}</td>
                            <td class="text-right">
                                <a href="{{ route('kuitansi.show', $item) }}" target="_blank"
                                    class="btn btn-secondary btn-sm">
                                    Kuitansi PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-gray-500">Tidak ada transaksi pada rentang
                                tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarPembayaran->hasPages())
            <div class="mt-4">{{ $daftarPembayaran->links() }}</div>
        @endif
    </div>

    {{-- Rekapitulasi Per Kelas --}}
    <div class="card">
        <h3 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">Rekapitulasi Tagihan &amp; Tunggakan per
            Kelas</h3>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kelas</th>
                        <th class="text-right">Total Tagihan</th>
                        <th class="text-right">Sudah Terbayar</th>
                        <th class="text-right">Sisa Tunggakan</th>
                        <th class="text-center">Tagihan Belum Lunas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapKelas as $rekap)
                        <tr>
                            <td class="font-medium text-gray-900 dark:text-white">{{ $rekap['nama'] }}</td>
                            <td class="text-right">{{ Rupiah::format($rekap['total_tagihan']) }}</td>
                            <td class="text-right text-success-600">{{ Rupiah::format($rekap['total_terbayar']) }}</td>
                            <td class="text-right font-semibold text-error-600">
                                {{ Rupiah::format($rekap['sisa_tunggakan']) }}</td>
                            <td class="text-center">{{ $rekap['belum_lunas'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-gray-500">Belum ada data kelas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
