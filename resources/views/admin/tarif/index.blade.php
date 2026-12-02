@use('App\Support\Rupiah')
<x-layouts.app title="Tarif SPP">
    <form method="POST" action="{{ route('admin.tarif.store') }}" class="card grid items-end gap-3 md:grid-cols-4">
        @csrf
        <div><label for="tahun_ajaran_id" class="label">Tahun ajaran</label>
            <select id="tahun_ajaran_id" name="tahun_ajaran_id" class="input" required>
                @foreach ($daftarTahun as $tahun)
                    <option value="{{ $tahun->id }}" @selected(old('tahun_ajaran_id') == $tahun->id)>{{ $tahun->nama }}</option>
                @endforeach
            </select></div>
        <div><label for="kelas_id" class="label">Kelas</label>
            <select id="kelas_id" name="kelas_id" class="input" required>
                @foreach ($daftarKelas as $kelas)
                    <option value="{{ $kelas->id }}" @selected(old('kelas_id') == $kelas->id)>{{ $kelas->nama }}</option>
                @endforeach
            </select></div>
        <x-field name="nominal" label="Nominal per bulan (Rp)" type="number" min="1000" required />
        <button class="btn btn-primary">Simpan tarif</button>
    </form>
    <p class="text-sm text-slate-500">Memilih tahun ajaran dan kelas yang sudah ada akan memperbarui tarifnya.</p>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Tahun ajaran</th><th>Kelas</th><th>Nominal</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($daftar as $item)
                    <tr>
                        <td>{{ $item->tahunAjaran->nama }}</td>
                        <td>{{ $item->kelas->nama }}</td>
                        <td>{{ Rupiah::format($item->nominal) }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.tarif.destroy', $item) }}" x-data
                                  x-on:submit="if (!confirm('Hapus tarif ini?')) $event.preventDefault()">
                                @csrf @method('DELETE')
                                <button class="link-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada tarif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $daftar->links() }}
</x-layouts.app>
