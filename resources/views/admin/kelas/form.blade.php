<x-layouts.app :title="$kelas->exists ? 'Ubah Kelas' : 'Tambah Kelas'">
    <form method="POST" class="card max-w-md space-y-4"
          action="{{ $kelas->exists ? route('admin.kelas.update', $kelas) : route('admin.kelas.store') }}">
        @csrf
        @if ($kelas->exists) @method('PUT') @endif
        <x-field name="nama" label="Nama kelas (contoh: X-1)" :value="$kelas->nama" required maxlength="30" />
        <div>
            <label for="tingkat" class="label">Tingkat</label>
            <select id="tingkat" name="tingkat" class="input">
                @foreach ([10, 11, 12] as $tingkat)
                    <option value="{{ $tingkat }}" @selected(old('tingkat', $kelas->tingkat) == $tingkat)>{{ $tingkat }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</x-layouts.app>
