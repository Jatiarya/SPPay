<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusTagihan;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Services\PembayaranService;
use App\Services\TagihanGenerator;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TagihanController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'status' => ['nullable', Rule::enum(StatusTagihan::class)],
        ]);

        $daftar = Tagihan::with('siswa')
            ->when($filter['cari'] ?? null, fn($q, $cari) => $q->whereHas('siswa', fn($q) => $q
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('nis', 'like', "%{$cari}%")))
            ->when($filter['bulan'] ?? null, fn($q, $bulan) => $q->whereDate('periode', $bulan . '-01'))
            ->when($filter['status'] ?? null, fn($q, $status) => $q->where('status', $status))
            ->orderByDesc('periode')->orderBy('siswa_id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.tagihan.index', [
            'daftar' => $daftar,
            'filter' => $filter,
            'daftarTahun' => TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get(),
            'daftarKelas' => Kelas::orderBy('tingkat')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request, TagihanGenerator $generator): RedirectResponse
    {
        $data = $request->validate([
            'tahun_ajaran_id' => ['required', 'integer', 'exists:tahun_ajaran,id'],
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'bulan' => ['required', 'date_format:Y-m'],
            'jatuh_tempo' => ['required', 'date', 'after_or_equal:' . $request->string('bulan') . '-01'],
        ]);

        $hasil = $generator->buat(
            TahunAjaran::findOrFail($data['tahun_ajaran_id']),
            Carbon::createFromFormat('!Y-m', $data['bulan']),
            Carbon::parse($data['jatuh_tempo']),
            isset($data['kelas_id']) ? (int) $data['kelas_id'] : null,
        );

        return redirect()->route('admin.tagihan.index', ['bulan' => $data['bulan']])->with(
            'success',
            "{$hasil['dibuat']} tagihan dibuat, {$hasil['sudah_ada']} sudah ada, {$hasil['tanpa_tarif']} siswa belum punya tarif kelas.",
        );
    }

    public function show(Tagihan $tagihan): View
    {
        $tagihan->load(['siswa', 'tahunAjaran', 'pembayaran' => fn($q) => $q->with('pencatat')->latest('id')]);

        return view('admin.tagihan.show', [
            'tagihan' => $tagihan,
            'referensi' => (string) Str::uuid(),
        ]);
    }

    public function updateKebijakan(Request $request, Tagihan $tagihan, PembayaranService $layanan): RedirectResponse
    {
        $data = $request->validate([
            'potongan' => ['required', 'integer', 'min:0', 'max:' . $tagihan->nominal],
            'keterangan_dispensasi' => ['nullable', 'string', 'max:255'],
            'jatuh_tempo' => ['required', 'date'],
            'rencana_cicilan' => ['nullable', 'integer', 'min:2', 'max:12'],
            'catatan_cicilan' => ['nullable', 'string', 'max:255'],
        ]);

        $layanan->aturDispensasiCicilan(
            $tagihan,
            (int) $data['potongan'],
            $data['keterangan_dispensasi'] ?? null,
            $data['jatuh_tempo'],
            isset($data['rencana_cicilan']) ? (int) $data['rencana_cicilan'] : null,
            $data['catatan_cicilan'] ?? null,
        );

        return redirect()
            ->route('admin.tagihan.show', $tagihan)
            ->with('success', 'Kebijakan dispensasi dan rencana cicilan diperbarui.');
    }
}
