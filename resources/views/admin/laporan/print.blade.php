@use('App\Support\Rupiah')
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Cetak Laporan Pembayaran SPP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #0f172a;
            padding: 20px;
        }

        h2 {
            margin: 0 0 4px 0;
        }

        p {
            margin: 0 0 16px 0;
            color: #475569;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 7px 9px;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        .right {
            text-align: right;
        }

        .total {
            font-weight: bold;
            background: #f8fafc;
        }
    </style>
</head>

<body onload="window.print()">
    <h2>LAPORAN PEMBAYARAN SPP - {{ config('app.name', 'SPPay') }}</h2>
    <p>Periode: {{ \Carbon\Carbon::parse($filter['dari'])->translatedFormat('d F Y') }} s/d
        {{ \Carbon\Carbon::parse($filter['sampai'])->translatedFormat('d F Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Kuitansi</th>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Periode</th>
                <th>Metode</th>
                <th class="right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->nomor }}</td>
                    <td>{{ $row->dibayar_pada->format('d/m/Y H:i') }}</td>
                    <td>{{ $row->tagihan?->siswa?->nis ?? '-' }}</td>
                    <td>{{ $row->tagihan?->siswa?->nama ?? '-' }}</td>
                    <td>{{ $row->tagihan?->nama_kelas ?? '-' }}</td>
                    <td>{{ $row->tagihan?->periode?->translatedFormat('F Y') ?? '-' }}</td>
                    <td>{{ strtoupper($row->metode) }}</td>
                    <td class="right">{{ Rupiah::format($row->jumlah) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;">Tidak ada data transaksi.</td>
                </tr>
            @endforelse
            <tr class="total">
                <td colspan="8">TOTAL PEMASUKAN</td>
                <td class="right">{{ Rupiah::format($total) }}</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
