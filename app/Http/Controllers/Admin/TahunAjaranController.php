<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TahunAjaranController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index(): View
    {
        return view('admin.tahun-ajaran.index', [
            'daftar' => TahunAjaran::orderByDesc('tanggal_mulai')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.tahun-ajaran.form', ['tahunAjaran' => new TahunAjaran]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->simpan($request, new TahunAjaran);
    }

    public function edit(TahunAjaran $tahunAjaran): View
    {
        return view('admin.tahun-ajaran.form', compact('tahunAjaran'));
    }

    public function update(Request $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        return $this->simpan($request, $tahunAjaran);
    }

    public function destroy(TahunAjaran $tahunAjaran): RedirectResponse
    {
        if ($tahunAjaran->tarif()->exists() || $tahunAjaran->tagihan()->exists()) {
            return back()->with('error', 'Tahun ajaran sudah dipakai sehingga tidak dapat dihapus.');
        }

        DB::transaction(function () use ($tahunAjaran) {
            $this->audit->catat('tahun_ajaran.dihapus', "Menghapus tahun ajaran {$tahunAjaran->nama}", $tahunAjaran);
            $tahunAjaran->delete();
        });

        return back()->with('success', 'Tahun ajaran dihapus.');
    }

    private function simpan(Request $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:20', Rule::unique('tahun_ajaran', 'nama')->ignore($tahunAjaran->id)],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
            'aktif' => ['required', 'boolean'],
        ]);

        // Rentang baru tidak boleh meninggalkan tagihan di luar tahun ajaran.
        if ($tahunAjaran->exists && $tahunAjaran->tagihan()
            ->where(fn ($q) => $q
                ->whereDate('periode', '<', substr($data['tanggal_mulai'], 0, 7).'-01')
                ->orWhereDate('periode', '>', $data['tanggal_selesai']))
            ->exists()) {
            throw ValidationException::withMessages([
                'tanggal_mulai' => 'Rentang tanggal tidak mencakup tagihan yang sudah dibuat.',
            ]);
        }

        DB::transaction(function () use ($data, $tahunAjaran) {
            // Hanya satu tahun ajaran yang aktif.
            if ($data['aktif']) {
                TahunAjaran::query()->whereKeyNot($tahunAjaran->id ?? 0)->update(['aktif' => false]);
            }

            $baru = ! $tahunAjaran->exists;
            $tahunAjaran->fill($data)->save();

            $this->audit->catat(
                $baru ? 'tahun_ajaran.dibuat' : 'tahun_ajaran.diubah',
                ($baru ? 'Menambah' : 'Mengubah')." tahun ajaran {$tahunAjaran->nama}",
                $tahunAjaran,
                $data,
            );
        });

        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran disimpan.');
    }
}
