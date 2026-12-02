<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\TransaksiMidtrans;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Throwable;

class MidtransController extends Controller
{
    public function __construct(private MidtransService $midtrans) {}

    public function charge(Request $request, Tagihan $tagihan): RedirectResponse
    {
        Gate::authorize('view', $tagihan);

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1000', 'max:' . $tagihan->sisa()],
            'channel' => ['required', 'string', Rule::in(array_keys(MidtransService::CHANNEL_TERSEDIA))],
        ], [
            'channel.required' => 'Pilih metode pembayaran terlebih dahulu.',
        ]);

        try {
            $this->midtrans->buatTransaksiLangsung(
                $tagihan,
                (int) $data['jumlah'],
                $data['channel'],
                $request->user()
            );

            return redirect()
                ->route('siswa.tagihan.show', $tagihan)
                ->with('success', 'Kode pembayaran berhasil dibuat. Silakan selesaikan pembayaran sesuai instruksi di bawah.');
        } catch (Throwable $e) {
            return back()->withInput()->with('galat', $e->getMessage());
        }
    }

    public function cekStatus(Request $request, TransaksiMidtrans $transaksi): RedirectResponse
    {
        Gate::authorize('view', $transaksi->tagihan);

        $transaksi = $this->midtrans->sinkronkanStatus($transaksi);

        $pesan = match ($transaksi->status) {
            'settlement' => 'Pembayaran online berhasil diverifikasi dan tercatat!',
            'pending' => 'Transaksi masih menunggu penyelesaian pembayaran.',
            default => 'Status transaksi: ' . strtoupper($transaksi->status),
        };

        return redirect()
            ->route('siswa.tagihan.show', $transaksi->tagihan_id)
            ->with($transaksi->sudahLunas() ? 'success' : 'galat', $pesan);
    }

    public function webhook(Request $request): JsonResponse
    {
        try {
            $this->midtrans->prosesWebhook($request->all());

            return response()->json(['status' => 'ok']);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
