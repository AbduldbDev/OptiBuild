@props([
    'name',
    'label' => null,
    'hint' => null,
    'options' => [],
    'value' => null,
    'placeholder' => null,
    'id' => null,
    'wrapperClass' => '',
])

@php
    $id = $id ?? $name;
    $errorKey = trim(preg_replace('/\[(.*?)\]/', '.$1', rtrim($name, '[]')), '.');
    $hasError = $errors->has($errorKey);
    $selected = collect(old($errorKey, $value))->map(fn ($v) => (string) $v)->all();
    $isMultiple = $attributes->has('multiple');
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
    <select
        id="{{ $id }}"
        name="{{ $name }}{{ $isMultiple && ! str_ends_with($name, '[]') ? '[]' : '' }}"
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->class([
            'w-full px-3 rounded-lg bg-surface-container-lowest border text-text-primary',
            'font-body-md text-[13px] focus:outline-none focus:ring-1 transition-colors',
            'disabled:opacity-60 disabled:cursor-not-allowed',
            'h-10' => ! $isMultiple,
            'py-2' => $isMultiple,
            'border-error focus:border-error focus:ring-error' => $hasError,
            'border-border focus:border-primary focus:ring-primary' => ! $hasError,
        ]) }}
    >
        @if ($placeholder && ! $isMultiple)
            <option value="" @selected(empty($selected) || $selected === [''])>{{ $placeholder }}</option>
        @endif

        @if ($slot->isEmpty())
            @foreach ($options as $optValue => $optLabel)
                <option value="{{ $optValue }}" @selected(in_array((string) $optValue, $selected, true))>{{ $optLabel }}</option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>
</x-form.field>