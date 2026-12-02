@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
<div>
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if ($attributes->has('required'))
            <span class="text-error-500">*</span>
        @endif
    </label>

    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
        {{ $attributes->merge([
            'class' =>
                'form-input ' .
                ($errors->has($name)
                    ? 'border-error-500 focus:border-error-500 focus:ring-error-500/20 dark:border-error-500'
                    : ''),
        ]) }}>

    @if ($hint && !$errors->has($name))
        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="mt-1.5 flex items-center gap-1 text-xs font-medium text-error-600 dark:text-error-400">
            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
