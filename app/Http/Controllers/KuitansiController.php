<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class KuitansiController extends Controller
{
    public function show(Request $request, Pembayaran $pembayaran): View
    {
        $pembayaran->load(['tagihan.siswa.kelas', 'tagihan.tahunAjaran', 'pencatat']);

        if (! $request->user()->isAdmin()) {
            Gate::authorize('view', $pembayaran->tagihan);
        }

        return view('kuitansi.index', [
            'pembayaran' => $pembayaran,
            'tagihan' => $pembayaran->tagihan,
            'siswa' => $pembayaran->tagihan->siswa,
            'autoPrint' => $request->boolean('print'),
        ]);
    }
}
