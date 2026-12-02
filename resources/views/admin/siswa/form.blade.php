<x-layouts.app :title="$siswa->exists ? 'Ubah Siswa' : 'Tambah Siswa'">
    <form method="POST" class="card max-w-2xl space-y-4" x-data="{ potongan: @js(old('potongan', $siswa->potongan)) }"
          action="{{ $siswa->exists ? route('admin.siswa.update', $siswa) : route('admin.siswa.store') }}">
        @csrf
        @if ($siswa->exists) @method('PUT') @endif
        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="nis" label="NIS (menjadi username)" :value="$siswa->nis" required maxlength="30" />
            <x-field name="nama" label="Nama siswa" :value="$siswa->nama" required maxlength="100" />
            <div>
                <label for="kelas_id" class="label">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="input" required>
                    <option value="">Pilih kelas</option>
                    @foreach ($daftarKelas as $kelas)
                        <option value="{{ $kelas->id }}" @selected(old('kelas_id', $siswa->kelas_id) == $kelas->id)>{{ $kelas->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="aktif" class="label">Status</label>
                <select id="aktif" name="aktif" class="input">
                    <option value="1" @selected(old('aktif', $siswa->aktif) == 1)>Aktif</option>
                    <option value="0" @selected(old('aktif', $siswa->aktif) == 0)>Nonaktif (tidak bisa login)</option>
                </select>
            </div>
            <x-field name="nama_wali" label="Nama wali" :value="$siswa->nama_wali" maxlength="100" />
            <x-field name="telepon_wali" label="Telepon wali" type="tel" :value="$siswa->telepon_wali" maxlength="20" />
            <x-field name="potongan" label="Potongan per bulan (Rp)" type="number" min="0" :value="$siswa->potongan" x-model="potongan" required />
            <div x-show="Number(potongan) > 0" x-cloak>
                <x-field name="keterangan_potongan" label="Keterangan potongan / beasiswa" :value="$siswa->keterangan_potongan" x-bind:required="Number(potongan) > 0" />
            </div>
        </div>
        <p class="text-sm text-slate-500">Perubahan potongan berlaku untuk tagihan yang dibuat setelahnya.</p>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</x-layouts.app>
