@use('App\Support\Rupiah')
<x-layouts.app title="Siswa">
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">Tambah siswa</a>
        <a href="{{ route('admin.siswa.import.form') }}" class="btn btn-secondary">Impor Excel / CSV</a>
    </div>

    <form method="GET" class="card flex flex-wrap items-end gap-3">
        <div class="grow"><label for="cari" class="label">Cari nama atau NIS</label>
            <input id="cari" name="cari" value="{{ $cari }}" class="input">
        </div>
        <div><label for="kelas_id" class="label">Kelas</label>
            <select id="kelas_id" name="kelas_id" class="input">
                <option value="">Semua kelas</option>
                @foreach ($daftarKelas as $kelas)
                    <option value="{{ $kelas->id }}" @selected(request('kelas_id') == $kelas->id)>{{ $kelas->nama }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-secondary">Terapkan</button>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Wali</th>
                    <th>Potongan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $item)
                    <tr>
                        <td>{{ $item->nis }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->kelas->nama }}</td>
                        <td>{{ $item->nama_wali ?: '-' }}<br><span
                                class="text-slate-500">{{ $item->telepon_wali }}</span></td>
                        <td>{{ Rupiah::format($item->potongan) }}</td>
                        <td>{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="flex gap-3">
                            <a class="link" href="{{ route('admin.siswa.edit', $item) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.siswa.reset-password', $item) }}" x-data
                                x-on:submit="if (!confirm('Reset password akun ini?')) $event.preventDefault()">
                                @csrf
                                <button class="link whitespace-nowrap">Reset password</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Tidak ada siswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $daftar->links() }}
</x-layouts.app>
