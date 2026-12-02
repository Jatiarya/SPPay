<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Tagihan;
use App\Services\PembayaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function __construct(private PembayaranService $layanan) {}

    public function store(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'referensi' => ['required', 'uuid'],
        ]);

        $this->layanan->catatTunai($tagihan, (int) $data['jumlah'], $data['referensi'], $request->user());

        return redirect()->route('admin.tagihan.show', $tagihan)->with('success', 'Pembayaran tunai dicatat.');
    }

    public function cancel(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $data = $request->validate(['alasan' => ['required', 'string', 'min:5', 'max:255']]);

        $this->layanan->batalkan($pembayaran, $data['alasan'], $request->user());

        return redirect()->route('admin.tagihan.show', $pembayaran->tagihan_id)
            ->with('success', 'Pembayaran dibatalkan.');
    }
}
