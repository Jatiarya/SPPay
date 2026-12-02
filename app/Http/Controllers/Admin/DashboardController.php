<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusTagihan;
use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Tagihan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $awalBulanIni = now()->startOfMonth();
        $akhirBulanIni = now()->endOfMonth();
        $awalBulanLalu = now()->subMonthNoOverflow()->startOfMonth();
        $akhirBulanLalu = now()->subMonthNoOverflow()->endOfMonth();

        $pemasukanBulanIni = (int) Pembayaran::berlaku()
            ->whereBetween('dibayar_pada', [$awalBulanIni, $akhirBulanIni])
            ->sum('jumlah');

        $pemasukanBulanLalu = (int) Pembayaran::berlaku()
            ->whereBetween('dibayar_pada', [$awalBulanLalu, $akhirBulanLalu])
            ->sum('jumlah');

        $persenPerubahan = $pemasukanBulanLalu > 0
            ? round((($pemasukanBulanIni - $pemasukanBulanLalu) / $pemasukanBulanLalu) * 100, 1)
            : ($pemasukanBulanIni > 0 ? 100.0 : 0.0);

        // Statistik Kolektibilitas Keseluruhan
        $totalTagihanNominal = (int) Tagihan::sum('total');
        $totalTerbayarNominal = (int) Tagihan::sum('terbayar');
        $rasioKolektibilitas = $totalTagihanNominal > 0
            ? round(($totalTerbayarNominal / $totalTagihanNominal) * 100, 1)
            : 0.0;

        $jumlahLunas = Tagihan::where('status', StatusTagihan::Lunas->value)->count();
        $jumlahSebagian = Tagihan::where('status', StatusTagihan::Sebagian->value)->count();
        $jumlahBelum = Tagihan::where('status', StatusTagihan::Belum->value)->count();

        // Tren Pemasukan 6 Bulan Terakhir
        $trenBulanan = collect(range(5, 0))->map(function (int $mundur) {
            $bulan = now()->subMonthsNoOverflow($mundur);
            $total = (int) Pembayaran::berlaku()
                ->whereBetween('dibayar_pada', [$bulan->copy()->startOfMonth(), $bulan->copy()->endOfMonth()])
                ->sum('jumlah');

            return [
                'label' => $bulan->translatedFormat('M Y'),
                'singkat' => $bulan->translatedFormat('M'),
                'total' => $total,
            ];
        });

        $maksTren = max(1, (int) $trenBulanan->max('total'));

        // Komposisi Metode Pembayaran Bulan Ini (Tunai vs Midtrans)
        $pemasukanTunai = (int) Pembayaran::berlaku()
            ->where('metode', 'tunai')
            ->whereBetween('dibayar_pada', [$awalBulanIni, $akhirBulanIni])
            ->sum('jumlah');

        $pemasukanOnline = (int) Pembayaran::berlaku()
            ->where('metode', '!=', 'tunai')
            ->whereBetween('dibayar_pada', [$awalBulanIni, $akhirBulanIni])
            ->sum('jumlah');

        return view('admin.dashboard', [
            'siswaAktif' => Siswa::where('aktif', true)->count(),
            'totalSiswa' => Siswa::count(),
            'tagihanBelumLunas' => Tagihan::belumLunas()->count(),
            'totalTunggakan' => (int) Tagihan::terlambat()
                ->selectRaw('COALESCE(SUM(total - terbayar), 0) as jumlah')
                ->value('jumlah'),
            'jumlahTerlambat' => Tagihan::terlambat()->count(),
            'pemasukanBulanIni' => $pemasukanBulanIni,
            'pemasukanBulanLalu' => $pemasukanBulanLalu,
            'persenPerubahan' => $persenPerubahan,
            'totalTagihanNominal' => $totalTagihanNominal,
            'totalTerbayarNominal' => $totalTerbayarNominal,
            'rasioKolektibilitas' => $rasioKolektibilitas,
            'jumlahLunas' => $jumlahLunas,
            'jumlahSebagian' => $jumlahSebagian,
            'jumlahBelum' => $jumlahBelum,
            'trenBulanan' => $trenBulanan,
            'maksTren' => $maksTren,
            'pemasukanTunai' => $pemasukanTunai,
            'pemasukanOnline' => $pemasukanOnline,
            'pembayaranTerbaru' => Pembayaran::berlaku()
                ->with(['tagihan.siswa', 'pencatat'])
                ->latest('dibayar_pada')
                ->limit(6)
                ->get(),
            'tunggakanTerlama' => Tagihan::terlambat()
                ->with('siswa')
                ->orderBy('jatuh_tempo')
                ->limit(8)
                ->get(),
        ]);
    }
}
