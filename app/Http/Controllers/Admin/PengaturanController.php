<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function edit(): View
    {
        return view('admin.pengaturan.edit', [
            'namaSekolah' => Pengaturan::namaSekolah(),
            'subjudulSekolah' => Pengaturan::subjudulSekolah(),
            'logoUrl' => Pengaturan::logoUrl(),
        ]);
    }

    public function update(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:120'],
            'subjudul_sekolah' => ['nullable', 'string', 'max:120'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'hapus_logo' => ['nullable', 'boolean'],
        ], [
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus PNG, JPG, WEBP, atau SVG.',
            'logo.max' => 'Ukuran maksimal file logo adalah 2 MB.',
        ]);

        Pengaturan::simpan('nama_sekolah', trim($data['nama_sekolah']));
        Pengaturan::simpan('subjudul_sekolah', filled($data['subjudul_sekolah'] ?? null) ? trim($data['subjudul_sekolah']) : null);

        $logoLama = Pengaturan::ambil('logo_sekolah');

        if ($request->boolean('hapus_logo') && $logoLama) {
            Storage::disk('public')->delete($logoLama);
            Pengaturan::simpan('logo_sekolah', null);
        }

        if ($request->hasFile('logo')) {
            if ($logoLama) {
                Storage::disk('public')->delete($logoLama);
            }

            $pathBaru = $request->file('logo')->store('sekolah', 'public');
            Pengaturan::simpan('logo_sekolah', $pathBaru);
        }

        $audit->catat(
            'pengaturan.update',
            'Memperbarui identitas & logo sekolah: ' . $data['nama_sekolah'],
        );

        return redirect()
            ->route('admin.pengaturan.edit')
            ->with('success', 'Identitas dan logo sekolah berhasil diperbarui.');
    }
}
