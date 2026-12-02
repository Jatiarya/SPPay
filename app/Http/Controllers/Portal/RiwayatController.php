<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function __invoke(Request $request): View
    {
        $siswaId = $request->user()->siswa->id;

        return view('portal.riwayat', [
            'daftar' => Pembayaran::with('tagihan')
                ->whereHas('tagihan', fn ($q) => $q->where('siswa_id', $siswaId))
                ->latest('id')
                ->paginate(15),
        ]);
    }
}
