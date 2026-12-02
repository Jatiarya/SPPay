<?php

namespace App\Services;

use App\Enums\StatusTagihan;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Models\User;
use App\Support\Rupiah;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PembayaranService
{
    public function __construct(private AuditLogger $audit) {}

    /**
     * $referensi adalah UUID dari form. Pengiriman ulang dengan referensi
     * yang sama mengembalikan pembayaran lama, bukan membuat yang baru.
     */
    public function catatTunai(Tagihan $tagihan, int $jumlah, string $referensi, User $admin): Pembayaran
    {
        return DB::transaction(function () use ($tagihan, $jumlah, $referensi, $admin) {
            // Kunci baris tagihan agar dua pembayaran tidak diproses bersamaan.
            $tagihan = Tagihan::query()->lockForUpdate()->findOrFail($tagihan->id);

            $lama = Pembayaran::query()->where('referensi', $referensi)->first();

            if ($lama) {
                if ((int) $lama->tagihan_id !== (int) $tagihan->id || $lama->jumlah !== $jumlah || $lama->dibatalkan()) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Form ini sudah pernah dipakai. Muat ulang halaman lalu coba lagi.',
                    ]);
                }

                return $lama;
            }

            if ($jumlah < 1 || $jumlah > $tagihan->sisa()) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah harus antara Rp 1 dan sisa tagihan (' . Rupiah::format($tagihan->sisa()) . ').',
                ]);
            }

            $pembayaran = Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'nomor' => 'PAY-' . Str::ulid(),
                'referensi' => $referensi,
                'jumlah' => $jumlah,
                'metode' => 'tunai',
                'dibayar_pada' => now(),
                'dicatat_oleh' => $admin->id,
            ]);

            $this->hitungUlang($tagihan);

            $this->audit->catat(
                'pembayaran.dicatat',
                'Mencatat pembayaran tunai ' . Rupiah::format($jumlah),
                $pembayaran,
                ['tagihan_id' => $tagihan->id, 'jumlah' => $jumlah],
            );

            return $pembayaran;
        });
    }
    public function aturDispensasiCicilan(
        Tagihan $tagihan,
        int $potonganBaru,
        ?string $keteranganDispensasi,
        string $jatuhTempoBaru,
        ?int $rencanaCicilan,
        ?string $catatanCicilan,
    ): Tagihan {
        return DB::transaction(function () use (
            $tagihan,
            $potonganBaru,
            $keteranganDispensasi,
            $jatuhTempoBaru,
            $rencanaCicilan,
            $catatanCicilan,
        ) {
            $tagihan = Tagihan::query()->lockForUpdate()->findOrFail($tagihan->id);

            if ($potonganBaru < 0 || $potonganBaru > $tagihan->nominal) {
                throw ValidationException::withMessages([
                    'potongan' => 'Potongan harus antara Rp 0 dan tarif SPP (' . Rupiah::format($tagihan->nominal) . ').',
                ]);
            }

            $totalBaru = max($tagihan->nominal - $potonganBaru, 0);

            if ($totalBaru < $tagihan->terbayar) {
                throw ValidationException::withMessages([
                    'potongan' => 'Total setelah potongan (' . Rupiah::format($totalBaru) . ') tidak boleh lebih kecil dari jumlah yang sudah terbayar (' . Rupiah::format($tagihan->terbayar) . ').',
                ]);
            }

            $tagihan->update([
                'potongan' => $potonganBaru,
                'keterangan_dispensasi' => $keteranganDispensasi ?: null,
                'total' => $totalBaru,
                'jatuh_tempo' => $jatuhTempoBaru,
                'rencana_cicilan' => ($rencanaCicilan && $rencanaCicilan >= 2) ? $rencanaCicilan : null,
                'catatan_cicilan' => ($rencanaCicilan && $rencanaCicilan >= 2) ? ($catatanCicilan ?: null) : null,
                'status' => StatusTagihan::dari($totalBaru, $tagihan->terbayar),
            ]);

            $this->audit->catat(
                'tagihan.dispensasi_cicilan',
                "Mengatur dispensasi/cicilan tagihan {$tagihan->siswa->nis} ({$tagihan->periode->format('Y-m')})",
                $tagihan,
                [
                    'potongan' => $potonganBaru,
                    'keterangan_dispensasi' => $keteranganDispensasi,
                    'jatuh_tempo' => $jatuhTempoBaru,
                    'rencana_cicilan' => $rencanaCicilan,
                ],
            );

            return $tagihan;
        });
    }
    public function catatMidtrans(Tagihan $tagihan, int $jumlah, string $orderId, ?string $paymentType = null): Pembayaran
    {
        return DB::transaction(function () use ($tagihan, $jumlah, $orderId, $paymentType) {
            $tagihan = Tagihan::query()->lockForUpdate()->findOrFail($tagihan->id);

            $lama = Pembayaran::query()->where('referensi', $orderId)->first();
            if ($lama) {
                return $lama;
            }

            $nominalMasuk = min($jumlah, $tagihan->sisa());
            if ($nominalMasuk < 1) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Tagihan ini sudah lunas.',
                ]);
            }

            $pembayaran = Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'nomor' => 'PAY-' . Str::ulid(),
                'referensi' => $orderId,
                'jumlah' => $nominalMasuk,
                'metode' => 'midtrans',
                'dibayar_pada' => now(),
                'dicatat_oleh' => null,
            ]);

            $this->hitungUlang($tagihan);

            $this->audit->catat(
                'pembayaran.midtrans',
                'Pembayaran online Midtrans ' . Rupiah::format($nominalMasuk) . " ({$orderId})",
                $pembayaran,
                ['tagihan_id' => $tagihan->id, 'order_id' => $orderId, 'payment_type' => $paymentType],
            );

            return $pembayaran;
        });
    }

    public function batalkan(Pembayaran $pembayaran, string $alasan, User $admin): void
    {
        DB::transaction(function () use ($pembayaran, $alasan, $admin) {
            $tagihan = Tagihan::query()->lockForUpdate()->findOrFail($pembayaran->tagihan_id);
            $pembayaran = Pembayaran::query()->lockForUpdate()->findOrFail($pembayaran->id);

            if ($pembayaran->dibatalkan() || $pembayaran->metode !== 'tunai') {
                throw ValidationException::withMessages([
                    'alasan' => 'Pembayaran ini tidak dapat dibatalkan.',
                ]);
            }

            $pembayaran->update([
                'dibatalkan_pada' => now(),
                'dibatalkan_oleh' => $admin->id,
                'alasan_batal' => $alasan,
            ]);

            $this->hitungUlang($tagihan);

            $this->audit->catat(
                'pembayaran.dibatalkan',
                'Membatalkan pembayaran ' . $pembayaran->nomor,
                $pembayaran,
                ['alasan' => $alasan, 'jumlah' => $pembayaran->jumlah],
            );
        });
    }

    private function hitungUlang(Tagihan $tagihan): void
    {
        $terbayar = (int) $tagihan->pembayaran()->berlaku()->sum('jumlah');

        $tagihan->update([
            'terbayar' => $terbayar,
            'status' => StatusTagihan::dari($tagihan->total, $terbayar),
        ]);
    }
}
