<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusTagihan;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $this->ambilFilter($request);

        $queryPembayaran = $this->queryPembayaran($filter);

        $totalPemasukan = (clone $queryPembayaran)->sum('jumlah');
        $jumlahTransaksi = (clone $queryPembayaran)->count();

        $totalTunggakan = Tagihan::belumLunas()
            ->when($filter['kelas_id'], fn($q, $id) => $q->whereHas('siswa', fn($s) => $s->where('kelas_id', $id)))
            ->selectRaw('COALESCE(SUM(total - terbayar), 0) as sisa')
            ->value('sisa');

        $daftarPembayaran = $queryPembayaran
            ->latest('dibayar_pada')
            ->paginate(20)
            ->withQueryString();

        $rekapKelas = Kelas::orderBy('tingkat')
            ->orderBy('nama')
            ->get()
            ->map(function (Kelas $kelas) {
                $tagihan = Tagihan::whereHas('siswa', fn($q) => $q->where('kelas_id', $kelas->id));

                return [
                    'nama' => $kelas->nama,
                    'total_tagihan' => (int) (clone $tagihan)->sum('total'),
                    'total_terbayar' => (int) (clone $tagihan)->sum('terbayar'),
                    'sisa_tunggakan' => (int) (clone $tagihan)->selectRaw('COALESCE(SUM(total - terbayar), 0) as s')->value('s'),
                    'belum_lunas' => (clone $tagihan)->where('status', '!=', StatusTagihan::Lunas->value)->count(),
                ];
            });

        return view('admin.laporan.index', [
            'filter' => $filter,
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('nama')->get(),
            'totalPemasukan' => (int) $totalPemasukan,
            'jumlahTransaksi' => $jumlahTransaksi,
            'totalTunggakan' => (int) $totalTunggakan,
            'daftarPembayaran' => $daftarPembayaran,
            'rekapKelas' => $rekapKelas,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $filter = $this->ambilFilter($request);
        $data = $this->queryPembayaran($filter)->latest('dibayar_pada')->get();

        $namaFile = 'laporan-pembayaran-spp-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'No Kuitansi',
                'Tanggal Bayar',
                'NIS',
                'Nama Siswa',
                'Kelas',
                'Periode SPP',
                'Metode',
                'Jumlah Bayar',
                'Petugas',
            ]);

            foreach ($data as $row) {
                fputcsv($out, [
                    $row->nomor,
                    $row->dibayar_pada->format('Y-m-d H:i'),
                    $row->tagihan?->siswa?->nis ?? '-',
                    $row->tagihan?->siswa?->nama ?? '-',
                    $row->tagihan?->nama_kelas ?? '-',
                    $row->tagihan?->periode?->translatedFormat('F Y') ?? '-',
                    strtoupper($row->metode),
                    $row->jumlah,
                    $row->pencatat?->name ?? 'Sistem',
                ]);
            }

            fclose($out);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportExcel(Request $request): Response
    {
        $filter = $this->ambilFilter($request);
        $data = $this->queryPembayaran($filter)->latest('dibayar_pada')->get();
        $total = $data->sum('jumlah');

        $html = view('admin.laporan.excel', [
            'data' => $data,
            'filter' => $filter,
            'total' => $total,
        ])->render();

        $namaFile = 'laporan-pembayaran-spp-' . now()->format('Ymd-His') . '.xls';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$namaFile}\"",
        ]);
    }

    public function printPdf(Request $request): View
    {
        $filter = $this->ambilFilter($request);
        $data = $this->queryPembayaran($filter)->latest('dibayar_pada')->get();

        return view('admin.laporan.print', [
            'data' => $data,
            'filter' => $filter,
            'total' => $data->sum('jumlah'),
        ]);
    }

    /**
     * @return array{dari: string, sampai: string, kelas_id: int, metode: string}
     */
    private function ambilFilter(Request $request): array
    {
        return [
            'dari' => $request->string('dari')->toString() ?: now()->startOfMonth()->toDateString(),
            'sampai' => $request->string('sampai')->toString() ?: now()->toDateString(),
            'kelas_id' => $request->integer('kelas_id'),
            'metode' => $request->string('metode')->trim()->toString(),
        ];
    }

    /**
     * @param  array{dari: string, sampai: string, kelas_id: int, metode: string}  $filter
     */
    private function queryPembayaran(array $filter): Builder
    {
        return Pembayaran::berlaku()
            ->with(['tagihan.siswa', 'pencatat'])
            ->whereDate('dibayar_pada', '>=', $filter['dari'])
            ->whereDate('dibayar_pada', '<=', $filter['sampai'])
            ->when($filter['kelas_id'], fn($q, $id) => $q->whereHas('tagihan.siswa', fn($s) => $s->where('kelas_id', $id)))
            ->when($filter['metode'] !== '', fn($q) => $q->where('metode', $filter['metode']));
    }
}
