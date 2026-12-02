@use('App\Support\Rupiah')
<x-layouts.app title="Detail Tagihan">
    <a href="{{ route('admin.tagihan.index') }}" class="link">← Kembali ke daftar tagihan</a>
    <x-ringkasan-tagihan :tagihan="$tagihan" />

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Form Pembayaran Tunai --}}
        @if ($tagihan->sisa() > 0)
            @php
                $saranCicilan = $tagihan->nominalPerCicilan()
                    ? min($tagihan->nominalPerCicilan(), $tagihan->sisa())
                    : null;
            @endphp
            <form method="POST" action="{{ route('admin.pembayaran.store', $tagihan) }}" class="card space-y-4"
                x-data="{ jumlah: @js(old('jumlah', '')), kirim: false }"
                x-on:submit="if (!confirm('Catat pembayaran tunai ini?')) { $event.preventDefault() } else { kirim = true }">
                @csrf
                <input type="hidden" name="referensi" value="{{ old('referensi', $referensi) }}">
                <div>
                    <h2 class="text-lg font-semibold">Catat pembayaran tunai</h2>
                    <p class="text-xs text-slate-500">Mendukung pembayaran penuh maupun angsuran bertahap.</p>
                </div>

                <x-field name="jumlah" label="Jumlah (Rp)" type="number" min="1" :max="$tagihan->sisa()"
                    x-model="jumlah" required />

                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary" x-bind:disabled="kirim">Catat
                        pembayaran</button>
                    <button type="button" class="btn btn-secondary" x-on:click="jumlah = {{ $tagihan->sisa() }}">Isi
                        lunas</button>
                    @if ($saranCicilan && $saranCicilan < $tagihan->sisa())
                        <button type="button" class="btn btn-secondary" x-on:click="jumlah = {{ $saranCicilan }}">
                            Isi 1x cicilan ({{ Rupiah::format($saranCicilan) }})
                        </button>
                    @endif
                </div>
            </form>
        @endif

        {{-- Form Dispensasi & Rencana Cicilan --}}
        <form method="POST" action="{{ route('admin.tagihan.kebijakan', $tagihan) }}" class="card space-y-4">
            @csrf
            @method('PUT')
            <div>
                <h2 class="text-lg font-semibold">Dispensasi &amp; Rencana Cicilan</h2>
                <p class="text-xs text-slate-500">Atur keringanan potongan khusus, perpanjangan jatuh tempo, atau skema
                    termin cicilan.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="potongan" class="form-label">Potongan / Dispensasi (Rp)</label>
                    <input id="potongan" type="number" name="potongan" min="0" max="{{ $tagihan->nominal }}"
                        value="{{ old('potongan', $tagihan->potongan) }}" required class="form-input">
                    @error('potongan')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jatuh_tempo" class="form-label">Tanggal Jatuh Tempo</label>
                    <input id="jatuh_tempo" type="date" name="jatuh_tempo"
                        value="{{ old('jatuh_tempo', $tagihan->jatuh_tempo->toDateString()) }}" required
                        class="form-input">
                    @error('jatuh_tempo')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="keterangan_dispensasi" class="form-label">Alasan / Keterangan Dispensasi</label>
                <input id="keterangan_dispensasi" type="text" name="keterangan_dispensasi" maxlength="255"
                    value="{{ old('keterangan_dispensasi', $tagihan->keterangan_dispensasi) }}"
                    placeholder="Contoh: Keringanan kondisi ekonomi / beasiswa khusus" class="form-input">
                @error('keterangan_dispensasi')
                    <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="rencana_cicilan" class="form-label">Skema Cicilan (Termin)</label>
                    <select id="rencana_cicilan" name="rencana_cicilan" class="form-input">
                        <option value="">Tanpa skema cicilan khusus</option>
                        @foreach ([2, 3, 4, 6] as $termin)
                            <option value="{{ $termin }}" @selected((int) old('rencana_cicilan', $tagihan->rencana_cicilan) === $termin)>
                                {{ $termin }}x Angsuran
                            </option>
                        @endforeach
                    </select>
                    @error('rencana_cicilan')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="catatan_cicilan" class="form-label">Catatan Kesepakatan Cicilan</label>
                    <input id="catatan_cicilan" type="text" name="catatan_cicilan" maxlength="255"
                        value="{{ old('catatan_cicilan', $tagihan->catatan_cicilan) }}"
                        placeholder="Contoh: Dibayar tiap tanggal 10 & 25" class="form-input">
                    @error('catatan_cicilan')
                        <p class="mt-1 text-xs text-error-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-1">
                <button type="submit" class="btn btn-primary">Simpan Kebijakan</button>
            </div>
        </form>
    </div>

    <h2 class="text-lg font-semibold">Transaksi</h2>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Waktu</th>
                    <th>Jumlah</th>
                    <th>Dicatat oleh</th>
                    <th>Status</th>
                    <th class="text-right">Kuitansi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tagihan->pembayaran as $item)
                    <tr>
                        <td class="font-mono text-xs">{{ $item->nomor }}</td>
                        <td>{{ $item->dibayar_pada->translatedFormat('d M Y H:i') }}</td>
                        <td>{{ Rupiah::format($item->jumlah) }}</td>
                        <td>{{ $item->pencatat?->name ?? '-' }}</td>
                        <td>
                            @if ($item->dibatalkan())
                                <span class="font-semibold text-red-700">Dibatalkan</span><br>{{ $item->alasan_batal }}
                            @else
                                <div x-data="{ buka: false }">
                                    <span class="font-semibold text-green-700">Berlaku</span>
                                    @if ($item->metode === 'tunai')
                                        <button type="button" class="link-danger ml-2" x-show="!buka"
                                            x-on:click="buka = true">Batalkan</button>
                                        <form method="POST" action="{{ route('admin.pembayaran.cancel', $item) }}"
                                            x-show="buka" x-cloak class="mt-2 space-y-2">
                                            @csrf
                                            <input name="alasan" class="input" required minlength="5"
                                                maxlength="255" placeholder="Alasan pembatalan"
                                                aria-label="Alasan pembatalan">
                                            <button class="btn btn-danger">Konfirmasi batal</button>
                                            <button type="button" class="btn btn-secondary"
                                                x-on:click="buka = false">Tutup</button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="text-right">
                            @if (!$item->dibatalkan())
                                <a href="{{ route('kuitansi.show', $item) }}" target="_blank"
                                    class="btn btn-secondary btn-sm">
                                    Kuitansi PDF
                                </a>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
