@props([
    'tone' => 'red',
    'action',
    'button',
    'method' => 'PATCH',
])

@php

    $tones = [
        'red' => [
            'wrapper' => 'border-red-200 bg-red-50 text-red-800',
            'button' => 'bg-red-600',
        ],
        'amber' => [
            'wrapper' => 'border-amber-200 bg-amber-50 text-amber-800',
            'button' => 'bg-amber-600',
        ],
    ];
    $t = $tones[$tone] ?? $tones['red'];
@endphp

<div
    {{ $attributes->class([
        'flex flex-col gap-2 rounded-lg border p-4 text-sm sm:flex-row sm:items-center sm:justify-between',
        $t['wrapper'],
    ]) }}>
    <p>{{ $slot }}</p>

    <form method="POST" action="{{ $action }}">
        @csrf
        @method($method)
        <button class="rounded-lg px-3 py-1.5 text-xs font-semibold text-white {{ $t['button'] }}">
            {{ $button }}
        </button>
    </form>
</div>
