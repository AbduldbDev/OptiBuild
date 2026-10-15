@props([
    'id',
    'name' => null,
    'errorKey' => null,
    'label' => null,
    'hint' => null,
    'required' => false,
    'wrapperClass' => '',
])

<div {{ $attributes->only('data-aos')->merge(['class' => 'flex flex-col gap-space-xs ' . $wrapperClass]) }}>
    @if ($label)
        <label for="{{ $id }}" class="font-label-md text-[13px] text-text-primary">
            {{ $label }}
            @if ($required)
                <span class="text-error" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    {{ $slot }}

    @if ($errorKey)
        @error($errorKey)
            <p id="{{ $id }}-error" class="font-caption text-xs text-error">{{ $message }}</p>
        @else
            @if ($hint)
                <p class="font-caption text-xs text-text-muted">{{ $hint }}</p>
            @endif
        @enderror
    @elseif ($hint)
        <p class="font-caption text-xs text-text-muted">{{ $hint }}</p>
    @endif
</div>