<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use App\Models\TransaksiMidtrans;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TagihanController extends Controller
{
    public function __invoke(Tagihan $tagihan, MidtransService $midtrans): View
    {
        Gate::authorize('view', $tagihan);

        $tagihan->load(['pembayaran' => fn($q) => $q->latest('id')]);

        $transaksiPending = TransaksiMidtrans::where('tagihan_id', $tagihan->id)
            ->where('status', 'pending')
            ->latest('id')
            ->first();

        return view('portal.tagihan', [
            'tagihan' => $tagihan,
            'midtransAktif' => $midtrans->aktif(),
            'daftarChannel' => MidtransService::CHANNEL_TERSEDIA,
            'transaksiPending' => $transaksiPending,
        ]);
    }
}
