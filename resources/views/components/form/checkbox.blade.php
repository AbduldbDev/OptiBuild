@props([
    'name',
    'label' => null,
    'value' => '1',
    'checked' => false,
    'id' => null,
    'wrapperClass' => '',
])

@php
    $id = $id ?? $name;
    $errorKey = trim(preg_replace('/\[(.*?)\]/', '.$1', $name), '.');
    $hasError = $errors->has($errorKey);
    $isChecked = session()->hasOldInput() ? (bool) old($errorKey) : (bool) $checked;
@endphp

<div class="flex flex-col gap-space-xs {{ $wrapperClass }}">
    <label for="{{ $id }}" class="flex items-center gap-space-sm cursor-pointer select-none">
        <input
            type="checkbox"
            id="{{ $id }}"
            name="{{ $name }}"
            value="{{ $value }}"
            @checked($isChecked)
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes->class([
                'w-4 h-4 rounded-lg bg-surface-container-lowest text-primary',
                'focus:ring-1 focus:ring-offset-0 disabled:opacity-60 disabled:cursor-not-allowed',
                'border-error focus:ring-error' => $hasError,
                'border-border focus:ring-primary' => ! $hasError,
            ]) }}
        />
        <span class="font-body-md text-xs sm:text-[13px] text-text-secondary">{{ $label ?? $slot }}</span>
    </label>

    @error($errorKey)
        <p id="{{ $id }}-error" class="font-caption text-xs text-error">{{ $message }}</p>
    @enderror
</div>