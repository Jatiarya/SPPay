<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\SiswaRequest;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\SiswaImporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SiswaController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->toString();

        return view('admin.siswa.index', [
            'daftar' => Siswa::with('kelas')
                ->when($cari !== '', fn($q) => $q->where(fn($q) => $q
                    ->where('nama', 'like', "%{$cari}%")
                    ->orWhere('nis', 'like', "%{$cari}%")))
                ->when($request->integer('kelas_id'), fn($q, $id) => $q->where('kelas_id', $id))
                ->orderBy('nama')
                ->paginate(15)
                ->withQueryString(),
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('nama')->get(),
            'cari' => $cari,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Siswa(['potongan' => 0, 'aktif' => true]));
    }

    public function store(SiswaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $password = $data['nis'];

        DB::transaction(function () use ($data, $password) {
            $user = new User(['name' => $data['nama'], 'username' => $data['nis'], 'password' => $password]);
            $user->forceFill([
                'role' => Role::Siswa,
                'is_active' => (bool) $data['aktif'],
                'must_change_password' => true,
            ])->save();

            $siswa = new Siswa($data);
            $siswa->user()->associate($user);
            $siswa->save();

            $this->audit->catat('siswa.dibuat', "Menambah siswa {$siswa->nis}", $siswa, $data);
        });

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Siswa dan akun login dibuat (password awal = NIS).')
            ->with('akun', ['username' => $data['nis'], 'password' => $password]);
    }

    public function edit(Siswa $siswa): View
    {
        return $this->form($siswa);
    }

    public function update(SiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $siswa) {
            $siswa->update($data);
            $siswa->user->forceFill([
                'name' => $data['nama'],
                'username' => $data['nis'],
                'is_active' => (bool) $data['aktif'],
            ])->save();

            $this->audit->catat('siswa.diubah', "Mengubah siswa {$siswa->nis}", $siswa, $data);
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa disimpan.');
    }

    public function resetPassword(Siswa $siswa): RedirectResponse
    {
        $password = $siswa->nis;

        DB::transaction(function () use ($siswa, $password) {
            $siswa->user->forceFill([
                'password' => $password,
                'must_change_password' => true,
                'remember_token' => Str::random(60),
            ])->save();

            $this->audit->catat('siswa.password_direset', "Mereset password siswa {$siswa->nis}", $siswa);
        });

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Password direset ke NIS.')
            ->with('akun', ['username' => $siswa->nis, 'password' => $password]);
    }

    public function importForm(): View
    {
        return view('admin.siswa.import', [
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('nama')->get(),
        ]);
    }

    public function importStore(Request $request, SiswaImporter $importer): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:5120'],
            'update_jika_ada' => ['nullable', 'boolean'],
        ], [
            'file.required' => 'Pilih file Excel (.xlsx) atau CSV terlebih dahulu.',
            'file.mimes' => 'File harus berformat .xlsx atau .csv.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            $hasil = $importer->import(
                $request->file('file'),
                $request->boolean('update_jika_ada')
            );
        } catch (RuntimeException $e) {
            return back()->with('galat', $e->getMessage());
        }

        return redirect()
            ->route('admin.siswa.import.form')
            ->with('success', "Impor selesai: {$hasil['berhasil']} siswa berhasil diproses.")
            ->with('hasil_impor', $hasil);
    }

    public function importTemplate(Request $request): StreamedResponse
    {
        $sertakanDataDb = $request->boolean('dengan_data');
        $namaFile = $sertakanDataDb
            ? 'data-siswa-sppay-' . now()->format('Ymd') . '.csv'
            : 'template-impor-siswa.csv';

        return response()->streamDownload(function () use ($sertakanDataDb) {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'nis',
                'nama',
                'kelas',
                'nama_wali',
                'telepon_wali',
                'potongan',
                'keterangan_potongan',
                'aktif',
            ]);

            if ($sertakanDataDb) {
                Siswa::with('kelas')
                    ->orderBy('kelas_id')
                    ->orderBy('nama')
                    ->chunk(200, function ($daftarSiswa) use ($out) {
                        foreach ($daftarSiswa as $siswa) {
                            fputcsv($out, [
                                $siswa->nis,
                                $siswa->nama,
                                $siswa->kelas?->nama ?? '',
                                $siswa->nama_wali ?? '',
                                $siswa->telepon_wali ?? '',
                                $siswa->potongan,
                                $siswa->keterangan_potongan ?? '',
                                $siswa->aktif ? '1' : '0',
                            ]);
                        }
                    });
            }

            fclose($out);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function form(Siswa $siswa): View
    {
        return view('admin.siswa.form', [
            'siswa' => $siswa,
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('nama')->get(),
        ]);
    }
}
