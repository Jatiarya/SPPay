<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\TarifSpp;
use App\Services\AuditLogger;
use App\Support\Rupiah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TarifSppController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index(): View
    {
        return view('admin.tarif.index', [
            'daftar' => TarifSpp::with(['tahunAjaran', 'kelas'])
                ->orderByDesc('tahun_ajaran_id')->orderBy('kelas_id')->paginate(15),
            'daftarTahun' => TahunAjaran::orderByDesc('tanggal_mulai')->get(),
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('nama')->get(),
        ]);
    }

    /** Membuat tarif baru atau memperbarui tarif pasangan tahun ajaran dan kelas. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tahun_ajaran_id' => ['required', 'integer', 'exists:tahun_ajaran,id'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'nominal' => ['required', 'integer', 'min:1000', 'max:100000000'],
        ]);

        DB::transaction(function () use ($data) {
            $tarif = TarifSpp::updateOrCreate(
                ['tahun_ajaran_id' => $data['tahun_ajaran_id'], 'kelas_id' => $data['kelas_id']],
                ['nominal' => $data['nominal']],
            );

            $this->audit->catat('tarif.disimpan', 'Menyimpan tarif '.Rupiah::format((int) $data['nominal']), $tarif, $data);
        });

        return back()->with('success', 'Tarif disimpan. Tagihan yang sudah dibuat tidak berubah.');
    }

    public function destroy(TarifSpp $tarif): RedirectResponse
    {
        DB::transaction(function () use ($tarif) {
            $this->audit->catat('tarif.dihapus', 'Menghapus tarif SPP', $tarif, $tarif->only(['tahun_ajaran_id', 'kelas_id', 'nominal']));
            $tarif->delete();
        });

        return back()->with('success', 'Tarif dihapus. Tagihan yang sudah dibuat tidak berubah.');
    }
}
