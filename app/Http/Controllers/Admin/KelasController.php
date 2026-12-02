<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index(): View
    {
        return view('admin.kelas.index', [
            'daftar' => Kelas::withCount('siswa')->orderBy('tingkat')->orderBy('nama')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.kelas.form', ['kelas' => new Kelas]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->simpan($request, new Kelas);
    }

    public function edit(Kelas $kelas): View
    {
        return view('admin.kelas.form', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        return $this->simpan($request, $kelas);
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        if ($kelas->siswa()->exists() || $kelas->tarif()->exists()) {
            return back()->with('error', 'Kelas masih memiliki siswa atau tarif sehingga tidak dapat dihapus.');
        }

        DB::transaction(function () use ($kelas) {
            $this->audit->catat('kelas.dihapus', "Menghapus kelas {$kelas->nama}", $kelas);
            $kelas->delete();
        });

        return back()->with('success', 'Kelas dihapus.');
    }

    private function simpan(Request $request, Kelas $kelas): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:30', Rule::unique('kelas', 'nama')->ignore($kelas->id)],
            'tingkat' => ['required', 'integer', Rule::in([10, 11, 12])],
        ]);

        DB::transaction(function () use ($data, $kelas) {
            $baru = ! $kelas->exists;
            $kelas->fill($data)->save();
            $this->audit->catat(
                $baru ? 'kelas.dibuat' : 'kelas.diubah',
                ($baru ? 'Menambah' : 'Mengubah')." kelas {$kelas->nama}",
                $kelas,
                $data,
            );
        });

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas disimpan.');
    }
}
