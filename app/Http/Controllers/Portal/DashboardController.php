<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $siswa = $request->user()->siswa->load('kelas');

        return view('portal.dashboard', [
            'siswa' => $siswa,
            'totalSisa' => (int) $siswa->tagihan()->selectRaw('COALESCE(SUM(total - terbayar), 0) as jumlah')->value('jumlah'),
            'jumlahTerlambat' => $siswa->tagihan()->terlambat()->count(),
            'daftar' => $siswa->tagihan()->orderByDesc('periode')->paginate(12),
        ]);
    }
}
