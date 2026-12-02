<x-layouts.app title="Tahun Ajaran">
    <a href="{{ route('admin.tahun-ajaran.create') }}" class="btn btn-primary">Tambah tahun ajaran</a>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nama</th><th>Rentang</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($daftar as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->tanggal_mulai->translatedFormat('d M Y') }} – {{ $item->tanggal_selesai->translatedFormat('d M Y') }}</td>
                        <td>{{ $item->aktif ? 'Aktif' : 'Tidak aktif' }}</td>
                        <td class="flex gap-3">
                            <a class="link" href="{{ route('admin.tahun-ajaran.edit', $item) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.tahun-ajaran.destroy', $item) }}" x-data
                                  x-on:submit="if (!confirm('Hapus tahun ajaran ini?')) $event.preventDefault()">
                                @csrf @method('DELETE')
                                <button class="link-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $daftar->links() }}
</x-layouts.app>
