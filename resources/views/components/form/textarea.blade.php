
@props([
    'name',
    'label' => null,
    'hint' => null,
    'value' => null,
    'id' => null,
    'wrapperClass' => '',
])

@php
    $id = $id ?? $name;
    $errorKey = trim(preg_replace('/\[(.*?)\]/', '.$1', $name), '.');
    $hasError = $errors->has($errorKey);
    $current = old($errorKey, $value);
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
    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->class([
            'w-full min-h-24 px-3 py-2 rounded-md bg-surface-container-lowest border text-text-primary',
            'placeholder:text-text-muted placeholder:text-xs font-body-md text-[13px]',
            'focus:outline-none focus:ring-1 transition-colors resize-y',
            'disabled:opacity-60 disabled:cursor-not-allowed',
            'border-error focus:border-error focus:ring-error' => $hasError,
            'border-border focus:border-primary focus:ring-primary' => ! $hasError,
        ]) }}
    >{{ $current }}</textarea>
</x-form.field>