@props(['tagihan'])
@php
    $isLunas = $tagihan->status === \App\Enums\StatusTagihan::Lunas;
    $isTerlambat = $tagihan->sudahTerlambat();
@endphp

<span @class([
    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap',
    'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400' => $isLunas,
    'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400' => $isTerlambat,
    'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400' =>
        !$isLunas && !$isTerlambat,
])>
    <span @class([
        'h-1.5 w-1.5 rounded-full',
        'bg-success-500' => $isLunas,
        'bg-error-500' => $isTerlambat,
        'bg-warning-500' => !$isLunas && !$isTerlambat,
    ])></span>
    <span>{{ $tagihan->status->label() }}{{ $isTerlambat ? ' · Terlambat' : '' }}</span>
</span>
