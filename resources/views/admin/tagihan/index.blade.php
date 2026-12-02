@use('App\Support\Rupiah')
@use('App\Enums\StatusTagihan')
<x-layouts.app title="Tagihan">
    <div x-data="{ buka: @js($errors->hasAny(['bulan', 'jatuh_tempo', 'tahun_ajaran_id'])) }">
        <button type="button" class="btn btn-primary" x-on:click="buka = !buka" x-bind:aria-expanded="buka">Buat tagihan bulanan</button>

        <form method="POST" action="{{ route('admin.tagihan.store') }}" x-show="buka" x-cloak
              x-on:submit="if (!confirm('Buat tagihan untuk pilihan ini?')) $event.preventDefault()"
              class="card mt-3 grid items-end gap-3 md:grid-cols-5">
            @csrf
            <div><label for="tahun_ajaran_id" class="label">Tahun ajaran</label>
                <select id="tahun_ajaran_id" name="tahun_ajaran_id" class="input" required>
                    @foreach ($daftarTahun as $tahun)
                        <option value="{{ $tahun->id }}" @selected(old('tahun_ajaran_id') == $tahun->id)>{{ $tahun->nama }}</option>
                    @endforeach
                </select></div>
            <div><label for="kelas_id" class="label">Kelas</label>
                <select id="kelas_id" name="kelas_id" class="input">
                    <option value="">Semua kelas</option>
                    @foreach ($daftarKelas as $kelas)
                        <option value="{{ $kelas->id }}" @selected(old('kelas_id') == $kelas->id)>{{ $kelas->nama }}</option>
                    @endforeach
                </select></div>
            <x-field name="bulan" label="Bulan" type="month" :value="now()->format('Y-m')" required />
            <x-field name="jatuh_tempo" label="Jatuh tempo" type="date" :value="now()->startOfMonth()->addDays(9)->format('Y-m-d')" required />
            <button class="btn btn-primary">Proses</button>
        </form>
    </div>

    <form method="GET" class="card flex flex-wrap items-end gap-3">
        <div class="grow"><label for="cari" class="label">Cari nama atau NIS</label>
            <input id="cari" name="cari" value="{{ $filter['cari'] ?? '' }}" class="input"></div>
        <div><label for="filter_bulan" class="label">Periode</label>
            <input id="filter_bulan" name="bulan" type="month" value="{{ $filter['bulan'] ?? '' }}" class="input"></div>
        <div><label for="status" class="label">Status</label>
            <select id="status" name="status" class="input">
                <option value="">Semua</option>
                @foreach (StatusTagihan::cases() as $status)
                    <option value="{{ $status->value }}" @selected(($filter['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select></div>
        <button class="btn btn-secondary">Terapkan</button>
        <a href="{{ route('admin.tagihan.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Siswa</th><th>Kelas</th><th>Periode</th><th>Total</th><th>Sisa</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($daftar as $item)
                    <tr>
                        <td>{{ $item->siswa->nama }}<br><span class="text-slate-500">{{ $item->siswa->nis }}</span></td>
                        <td>{{ $item->nama_kelas }}</td>
                        <td>{{ $item->periode->translatedFormat('F Y') }}</td>
                        <td>{{ Rupiah::format($item->total) }}</td>
                        <td>{{ Rupiah::format($item->sisa()) }}</td>
                        <td><x-status :tagihan="$item" /></td>
                        <td><a class="link" href="{{ route('admin.tagihan.show', $item) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">Tidak ada tagihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $daftar->links() }}
</x-layouts.app>
