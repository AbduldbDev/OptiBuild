@props([
    'name',
    'label' => null,
    'hint' => null,
    'type' => 'text',
    'value' => null,
    'id' => null,
    'wrapperClass' => '',
])

@php
    $id = $id ?? $name;
    $errorKey = trim(preg_replace('/\[(.*?)\]/', '.$1', $name), '.');
    $hasError = $errors->has($errorKey);
    $current = $type === 'password' ? null : old($errorKey, $value);
@endphp

<x-form.field
    :id="$id"
    :name="$name"
    :error-key="$errorKey"
    :label="$label"
    :hint="$hint"
    :required="$attributes->has('required')"
    :wrapper-class="$wrapperClass"
>
    <input
        type="{{ $type }}"
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($current !== null) value="{{ $current }}" @endif
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->class([
            'w-full h-10 px-3 rounded-lg bg-surface-container-lowest border text-text-primary',
            'placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px]',
            'focus:outline-none focus:ring-1 transition-colors',
            'disabled:opacity-60 disabled:cursor-not-allowed',
            'border-error focus:border-error focus:ring-error' => $hasError,
            'border-border focus:border-primary focus:ring-primary' => ! $hasError,
        ]) }}
    />
</x-form.field>