<x-layouts.app title="Kelola Admin">
    <div class="card">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('admin.admins.index') }}"
                class="flex w-full max-w-md items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Cari nama, username, atau email..." class="form-input">
                <button type="submit" class="btn btn-secondary shrink-0">Cari</button>
                @if (request()->filled('q'))
                    <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary shrink-0">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.admins.create') }}" class="btn btn-primary shrink-0">
                + Tambah Admin
            </a>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($admins as $admin)
                        <tr>
                            <td class="font-medium text-gray-900 dark:text-white">
                                {{ $admin->name }}
                                @if ($admin->id === auth()->id())
                                    <span class="badge badge-brand ms-1.5">Akun Anda</span>
                                @endif
                            </td>
                            <td class="font-mono text-xs">{{ $admin->username }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>
                                @if ($admin->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-gray">Nonaktif</span>
                                @endif
                            </td>
                            <td>{{ $admin->created_at?->format('d M Y') ?? '-' }}</td>
                            <td class="text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.admins.edit', $admin) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>

                                    @if ($admin->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus akun admin {{ addslashes($admin->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data akun admin ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($admins->hasPages())
            <div class="mt-4">
                {{ $admins->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
