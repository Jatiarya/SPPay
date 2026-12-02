<x-layouts.app title="Jejak Audit">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Keterangan</th></tr></thead>
            <tbody>
                @forelse ($daftar as $log)
                    <tr>
                        <td class="whitespace-nowrap">{{ $log->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                        <td class="font-mono text-xs">{{ $log->aksi }}</td>
                        <td>{{ $log->deskripsi }}
                            @if ($log->data)
                                <div x-data="{ buka: false }">
                                    <button type="button" class="link text-xs" x-on:click="buka = !buka">Rincian</button>
                                    <pre x-show="buka" x-cloak class="mt-1 max-w-md overflow-x-auto rounded bg-slate-100 p-2 text-xs">{{ json_encode($log->data, JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $daftar->links() }}
</x-layouts.app>
