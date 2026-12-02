<x-layouts.app :title="$tahunAjaran->exists ? 'Ubah Tahun Ajaran' : 'Tambah Tahun Ajaran'">
    <form method="POST" class="card max-w-md space-y-4"
          action="{{ $tahunAjaran->exists ? route('admin.tahun-ajaran.update', $tahunAjaran) : route('admin.tahun-ajaran.store') }}">
        @csrf
        @if ($tahunAjaran->exists) @method('PUT') @endif
        <x-field name="nama" label="Nama (contoh: 2026/2027)" :value="$tahunAjaran->nama" required maxlength="20" />
        <x-field name="tanggal_mulai" label="Tanggal mulai" type="date" :value="$tahunAjaran->tanggal_mulai?->format('Y-m-d')" required />
        <x-field name="tanggal_selesai" label="Tanggal selesai" type="date" :value="$tahunAjaran->tanggal_selesai?->format('Y-m-d')" required />
        <div>
            <label for="aktif" class="label">Status</label>
            <select id="aktif" name="aktif" class="input">
                <option value="1" @selected(old('aktif', $tahunAjaran->aktif) == 1)>Aktif</option>
                <option value="0" @selected(old('aktif', $tahunAjaran->aktif) == 0)>Tidak aktif</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.tahun-ajaran.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</x-layouts.app>
