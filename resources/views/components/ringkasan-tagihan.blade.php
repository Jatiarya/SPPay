@props(['tagihan'])
@use('App\Support\Rupiah')
@php
    $persenBayar = $tagihan->total > 0 ? min(100, round(($tagihan->terbayar / $tagihan->total) * 100)) : 100;
@endphp

<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
    {{-- Header Identitas Tagihan --}}
    <div
        class="flex flex-col justify-between gap-3 border-b border-gray-100 bg-gray-50/70 p-5 sm:flex-row sm:items-center dark:border-gray-800 dark:bg-white/[0.02] md:px-6">
        <div class="flex items-center gap-3.5">
            <div
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-base font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                {{ strtoupper(mb_substr($tagihan->siswa->nama, 0, 1)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-bold text-gray-900 dark:text-white">
                        SPP {{ $tagihan->periode->translatedFormat('F Y') }}
                    </h2>
                    <span class="badge badge-gray">{{ $tagihan->nama_kelas }}</span>
                </div>
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                    {{ $tagihan->siswa->nama }} &bull; NIS {{ $tagihan->siswa->nis }}
                </p>
            </div>
        </div>

        <div class="flex items-center justify-between gap-3 sm:justify-end">
            <div class="text-left sm:text-right">
                <span class="block text-[11px] text-gray-500 dark:text-gray-400">Jatuh Tempo</span>
                <span class="text-xs font-semibold text-gray-800 dark:text-gray-200">
                    {{ $tagihan->jatuh_tempo->translatedFormat('d F Y') }}
                </span>
            </div>
            <x-status :tagihan="$tagihan" />
        </div>
    </div>

    {{-- Rincian Nominal & Progress Pelunasan --}}
    <div class="space-y-5 p-5 md:p-6">
        {{-- 3 Sorotan Angka Utama --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div
                class="rounded-xl border border-gray-100 bg-gray-50/60 p-3.5 dark:border-gray-800 dark:bg-white/[0.02]">
                <span class="text-xs text-gray-500 dark:text-gray-400">Total Tagihan</span>
                <p class="mt-1 text-lg font-bold text-gray-900 dark:text-white">
                    {{ Rupiah::format($tagihan->total) }}
                </p>
                @if ($tagihan->potongan > 0)
                    <span class="mt-0.5 block text-[11px] text-success-600 dark:text-success-400">
                        Tarif {{ Rupiah::format($tagihan->nominal) }} &minus; Potongan
                        {{ Rupiah::format($tagihan->potongan) }}
                    </span>
                @endif
            </div>

            <div
                class="rounded-xl border border-gray-100 bg-gray-50/60 p-3.5 dark:border-gray-800 dark:bg-white/[0.02]">
                <span class="text-xs text-gray-500 dark:text-gray-400">Sudah Terbayar</span>
                <p class="mt-1 text-lg font-bold text-success-600 dark:text-success-400">
                    {{ Rupiah::format($tagihan->terbayar) }}
                </p>
                <span class="mt-0.5 block text-[11px] text-gray-500 dark:text-gray-400">
                    {{ $persenBayar }}% terbayar
                </span>
            </div>

            <div
                class="rounded-xl border p-3.5 {{ $tagihan->sisa() > 0 ? 'border-brand-200 bg-brand-50/50 dark:border-brand-500/30 dark:bg-brand-500/10' : 'border-success-200 bg-success-50/50 dark:border-success-500/30 dark:bg-success-500/10' }}">
                <span class="text-xs text-gray-600 dark:text-gray-300">Sisa Tagihan</span>
                <p
                    class="mt-1 text-xl font-extrabold {{ $tagihan->sisa() > 0 ? 'text-brand-600 dark:text-brand-400' : 'text-success-600 dark:text-success-400' }}">
                    {{ Rupiah::format($tagihan->sisa()) }}
                </p>
                <span class="mt-0.5 block text-[11px] text-gray-500 dark:text-gray-400">
                    {{ $tagihan->sisa() > 0 ? 'Menunggu pelunasan' : 'Tagihan lunas' }}
                </span>
            </div>
        </div>

        {{-- Progress Bar Pelunasan --}}
        <div>
            <div class="mb-1.5 flex items-center justify-between text-xs">
                <span class="font-medium text-gray-600 dark:text-gray-400">Progres Pelunasan</span>
                <span class="font-semibold text-gray-800 dark:text-gray-200">{{ $persenBayar }}%</span>
            </div>
            <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                <div class="h-full rounded-full transition-all duration-500 {{ $persenBayar >= 100 ? 'bg-success-500' : 'bg-brand-500' }}"
                    style="width: {{ $persenBayar }}%"></div>
            </div>
        </div>

        {{-- Keterangan Dispensasi (jika ada) --}}
        @if ($tagihan->keterangan_dispensasi)
            <div
                class="flex items-start gap-2.5 rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2.5 text-xs text-gray-700 dark:border-gray-800 dark:bg-white/[0.02] dark:text-gray-300">
                <span class="font-semibold text-gray-900 dark:text-white">Catatan Dispensasi:</span>
                <span>{{ $tagihan->keterangan_dispensasi }}</span>
            </div>
        @endif

        {{-- Banner Skema Cicilan Aktif --}}
        @if ($tagihan->rencana_cicilan)
            <div
                class="rounded-xl border border-brand-200 bg-brand-50/70 px-4 py-3 dark:border-brand-500/30 dark:bg-brand-500/10">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-brand-700 dark:text-brand-300">
                        Skema Cicilan Aktif: {{ $tagihan->rencana_cicilan }}x Termin
                        (~{{ Rupiah::format($tagihan->nominalPerCicilan()) }} / termin)
                    </span>
                    <span class="badge badge-info">
                        @if ($tagihan->sisa() > 0)
                            Menunggu Angsuran ke-{{ $tagihan->cicilanKeBerapa() }}
                        @else
                            Seluruh Termin Lunas
                        @endif
                    </span>
                </div>
                @if ($tagihan->catatan_cicilan)
                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-300">{{ $tagihan->catatan_cicilan }}</p>
                @endif
            </div>
        @endif
    </div>
</div>
