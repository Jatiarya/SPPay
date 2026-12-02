<?php

namespace App\Services;

use App\Enums\StatusTagihan;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TagihanGenerator
{
    public function __construct(private AuditLogger $audit) {}

    /**
     * Membuat tagihan satu bulan untuk siswa aktif. Aman dijalankan berulang:
     * siswa yang sudah punya tagihan pada bulan itu dilewati.
     *
     * @return array{dibuat: int, sudah_ada: int, tanpa_tarif: int}
     */
    public function buat(TahunAjaran $tahun, CarbonInterface $bulan, CarbonInterface $jatuhTempo, ?int $kelasId = null): array
    {
        $periode = $bulan->copy()->startOfMonth();

        if ($periode->lt($tahun->tanggal_mulai->copy()->startOfMonth()) || $periode->gt($tahun->tanggal_selesai)) {
            throw ValidationException::withMessages([
                'bulan' => 'Bulan berada di luar tahun ajaran yang dipilih.',
            ]);
        }

        return DB::transaction(function () use ($tahun, $periode, $jatuhTempo, $kelasId) {
            $hasil = ['dibuat' => 0, 'sudah_ada' => 0, 'tanpa_tarif' => 0];
            $tarif = $tahun->tarif()->pluck('nominal', 'kelas_id');

            Siswa::query()
                ->with('kelas')
                ->where('aktif', true)
                ->when($kelasId, fn ($q) => $q->where('kelas_id', $kelasId))
                ->lockForUpdate()
                ->chunkById(200, function ($daftar) use (&$hasil, $tarif, $tahun, $periode, $jatuhTempo) {
                    foreach ($daftar as $siswa) {
                        if (! $tarif->has($siswa->kelas_id)) {
                            $hasil['tanpa_tarif']++;

                            continue;
                        }

                        if ($siswa->tagihan()->whereDate('periode', $periode->toDateString())->exists()) {
                            $hasil['sudah_ada']++;

                            continue;
                        }

                        $nominal = (int) $tarif[$siswa->kelas_id];
                        $potongan = min($siswa->potongan, $nominal);
                        $total = $nominal - $potongan;

                        Tagihan::create([
                            'siswa_id' => $siswa->id,
                            'tahun_ajaran_id' => $tahun->id,
                            'periode' => $periode,
                            'nama_kelas' => $siswa->kelas->nama,
                            'nominal' => $nominal,
                            'potongan' => $potongan,
                            'total' => $total,
                            'terbayar' => 0,
                            'jatuh_tempo' => $jatuhTempo,
                            'status' => StatusTagihan::dari($total, 0),
                        ]);

                        $hasil['dibuat']++;
                    }
                });

            $this->audit->catat(
                'tagihan.dibuat',
                "Membuat {$hasil['dibuat']} tagihan periode {$periode->format('m/Y')}",
                $tahun,
                $hasil + ['kelas_id' => $kelasId],
            );

            return $hasil;
        });
    }
}
