<x-layouts.app title="Kelas">
    <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">Tambah kelas</a>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nama</th><th>Tingkat</th><th>Jumlah siswa</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($daftar as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->tingkat }}</td>
                        <td>{{ $item->siswa_count }}</td>
                        <td class="flex gap-3">
                            <a class="link" href="{{ route('admin.kelas.edit', $item) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.kelas.destroy', $item) }}" x-data
                                  x-on:submit="if (!confirm('Hapus kelas ini?')) $event.preventDefault()">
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
