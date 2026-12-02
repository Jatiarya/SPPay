@use('App\Support\Rupiah')
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kuitansi {{ $pembayaran->nomor }} - SPPay</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            padding: 24px;
            font-size: 13px;
            line-height: 1.5;
        }

        .toolbar {
            max-width: 780px;
            margin: 0 auto 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
        }

        .btn-primary {
            background: #465fff;
            border-color: #465fff;
            color: #ffffff;
        }

        .sheet {
            max-width: 780px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 32px 36px;
            position: relative;
            overflow: hidden;
        }

        .kop {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .kop-sekolah h1 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .kop-sekolah p {
            font-size: 12px;
            color: #475569;
        }

        .kop-judul {
            text-align: right;
        }

        .kop-judul h2 {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #465fff;
        }

        .kop-judul .nomor {
            font-family: Consolas, monospace;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
        }

        .grid-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 20px;
        }

        .box-info {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 14px;
        }

        .box-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .box-info td {
            padding: 2px 0;
            vertical-align: top;
        }

        .box-info td.lbl {
            width: 115px;
            color: #64748b;
        }

        .box-info td.val {
            font-weight: 600;
            color: #0f172a;
        }

        table.rincian {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        table.rincian th {
            background: #f1f5f9;
            text-align: left;
            padding: 9px 12px;
            border-top: 1px solid #cbd5e1;
            border-bottom: 1px solid #cbd5e1;
            font-size: 12px;
            text-transform: uppercase;
            color: #475569;
        }

        table.rincian td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .text-right {
            text-align: right !important;
        }

        .total-row td {
            font-weight: 700;
            font-size: 14px;
            background: #f8fafc;
            border-top: 2px solid #0f172a;
            border-bottom: 2px solid #0f172a;
        }

        .stempel {
            display: inline-block;
            padding: 4px 12px;
            border: 2px solid #16a34a;
            color: #16a34a;
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 1px;
            border-radius: 6px;
            text-transform: uppercase;
        }

        .stempel.batal {
            border-color: #dc2626;
            color: #dc2626;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 26px;
        }

        .catatan {
            max-width: 420px;
            font-size: 11px;
            color: #64748b;
        }

        .ttd {
            text-align: center;
            min-width: 200px;
        }

        .ttd .garis {
            margin-top: 52px;
            border-top: 1px solid #334155;
            padding-top: 4px;
            font-weight: 600;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .toolbar {
                display: none !important;
            }

            .sheet {
                border: none;
                border-radius: 0;
                max-width: 100%;
                padding: 12px;
            }
        }
    </style>
</head>

<body>
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="btn">&larr; Kembali</a>
        <div style="display: flex; gap: 8px;">
            <button type="button" onclick="window.print()" class="btn btn-primary">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <div class="sheet">
        <div class="kop">
            <div class="kop-sekolah">
                <h1>{{ config('app.name', 'SPPay Sekolah') }}</h1>
                <p>Sistem Informasi Pembayaran SPP &amp; Administrasi Keuangan Sekolah</p>
            </div>
            <div class="kop-judul">
                <h2>KUITANSI PEMBAYARAN</h2>
                <div class="nomor">No: {{ $pembayaran->nomor }}</div>
                <div style="margin-top: 6px;">
                    @if ($pembayaran->dibatalkan())
                        <span class="stempel batal">DIBATALKAN</span>
                    @elseif ($tagihan->sisa() === 0)
                        <span class="stempel">LUNAS</span>
                    @else
                        <span class="stempel">ANGSURAN / CICILAN</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid-info">
            <div class="box-info">
                <table>
                    <tr>
                        <td class="lbl">NIS</td>
                        <td class="val">: {{ $siswa->nis }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Nama Siswa</td>
                        <td class="val">: {{ $siswa->nama }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Kelas</td>
                        <td class="val">: {{ $tagihan->nama_kelas }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Tahun Ajaran</td>
                        <td class="val">: {{ $tagihan->tahunAjaran?->nama ?? '-' }}</td>
                    </tr>
                </table>
            </div>
            <div class="box-info">
                <table>
                    <tr>
                        <td class="lbl">Tanggal Bayar</td>
                        <td class="val">: {{ $pembayaran->dibayar_pada->translatedFormat('d F Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Metode Bayar</td>
                        <td class="val">: {{ strtoupper($pembayaran->metode) }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Petugas</td>
                        <td class="val">: {{ $pembayaran->pencatat?->name ?? 'Sistem / Online' }}</td>
                    </tr>
                    <tr>
                        <td class="lbl">Ref. Transaksi</td>
                        <td class="val" style="font-family: Consolas, monospace; font-size: 11px;">:
                            {{ $pembayaran->referensi ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <table class="rincian">
            <thead>
                <tr>
                    <th>Keterangan Pembayaran</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>SPP Bulan {{ $tagihan->periode->translatedFormat('F Y') }}</strong>
                        <div style="font-size: 11px; color: #64748b;">
                            Tarif SPP: {{ Rupiah::format($tagihan->nominal) }}
                            @if ($tagihan->potongan > 0)
                                &bull; Potongan: {{ Rupiah::format($tagihan->potongan) }}
                            @endif
                            &bull; Total Tagihan: {{ Rupiah::format($tagihan->total) }}
                        </div>
                    </td>
                    <td class="text-right" style="font-weight: 600;">
                        {{ Rupiah::format($pembayaran->jumlah) }}
                    </td>
                </tr>
                <tr class="total-row">
                    <td>JUMLAH DIBAYARKAN PADA TRANSAKSI INI</td>
                    <td class="text-right">{{ Rupiah::format($pembayaran->jumlah) }}</td>
                </tr>
                <tr>
                    <td style="color: #475569;">Total Terbayar s/d Transaksi Ini</td>
                    <td class="text-right">{{ Rupiah::format($tagihan->terbayar) }}</td>
                </tr>
                <tr>
                    <td style="color: #475569;">Sisa Tagihan Periode {{ $tagihan->periode->translatedFormat('F Y') }}
                    </td>
                    <td class="text-right"
                        style="font-weight: 600; color: {{ $tagihan->sisa() > 0 ? '#dc2626' : '#16a34a' }};">
                        {{ Rupiah::format($tagihan->sisa()) }}
                    </td>
                </tr>
            </tbody>
        </table>

        @if ($pembayaran->dibatalkan())
            <div
                style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 10px 12px; border-radius: 6px; font-size: 12px; margin-bottom: 16px;">
                <strong>Transaksi Dibatalkan:</strong> {{ $pembayaran->alasan_batal }}
                ({{ $pembayaran->dibatalkan_pada?->translatedFormat('d M Y H:i') }})
            </div>
        @endif

        <div class="footer">
            <div class="catatan">
                Kuitansi ini sah dan diterbitkan secara elektronik oleh sistem {{ config('app.name', 'SPPay') }}.
                Simpan dokumen ini sebagai bukti pembayaran yang sah.
            </div>
            <div class="ttd">
                <div>Petugas Administrasi,</div>
                <div class="garis">{{ $pembayaran->pencatat?->name ?? 'Bendahara Sekolah' }}</div>
            </div>
        </div>
    </div>

    @if ($autoPrint)
        <script>
            window.addEventListener('load', () => window.print());
        </script>
    @endif
</body>

</html>
