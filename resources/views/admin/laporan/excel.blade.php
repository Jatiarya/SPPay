<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
</head>

<body>
    <h3>LAPORAN PEMBAYARAN SPP - {{ config('app.name', 'SPPay') }}</h3>
    <p>Periode: {{ $filter['dari'] }} s/d {{ $filter['sampai'] }}</p>
    <table border="1" cellspacing="0" cellpadding="6">
        <thead>
            <tr style="background-color: #e2e8f0; font-weight: bold;">
                <th>No</th>
                <th>No Kuitansi</th>
                <th>Tanggal Bayar</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Periode SPP</th>
                <th>Metode</th>
                <th>Jumlah (Rp)</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->nomor }}</td>
                    <td>{{ $row->dibayar_pada->format('d/m/Y H:i') }}</td>
                    <td>{{ $row->tagihan?->siswa?->nis ?? '-' }}</td>
                    <td>{{ $row->tagihan?->siswa?->nama ?? '-' }}</td>
                    <td>{{ $row->tagihan?->nama_kelas ?? '-' }}</td>
                    <td>{{ $row->tagihan?->periode?->translatedFormat('F Y') ?? '-' }}</td>
                    <td>{{ strtoupper($row->metode) }}</td>
                    <td>{{ $row->jumlah }}</td>
                    <td>{{ $row->pencatat?->name ?? 'Sistem' }}</td>
                </tr>
            @endforeach
            <tr style="font-weight: bold; background-color: #f8fafc;">
                <td colspan="8">TOTAL PEMASUKAN</td>
                <td>{{ $total }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</body>

</html>
