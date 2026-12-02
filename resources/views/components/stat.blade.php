@props(['label', 'nilai', 'sub' => null, 'warna' => 'brand'])
@php
    $aksen = match ($warna) {
        'success' => 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400',
        'warning' => 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400',
        'error' => 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400',
        default => 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
    };
@endphp

<div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $label }}</p>
            <p class="mt-1.5 truncate text-2xl font-bold text-gray-900 dark:text-white">{{ $nilai }}</p>
            @if ($sub)
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $sub }}</p>
            @endif
        </div>

        @if (isset($ikon))
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $aksen }}">
                {{ $ikon }}
            </div>
        @endif
    </div>
</div>
