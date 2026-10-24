@props([
    'action',
    'method' => 'DELETE',
    'title' => null,
    'message' => null,
    'confirm' => null,
    'cancel' => null,
    'label' => 'Delete',
    'variant' => 'compact',
])

@php
    $buttonClasses =
        $variant === 'block'
            ? 'inline-flex w-full items-center justify-center gap-1.5 rounded-md border border-red-200 px-3 py-2 font-medium text-red-600 transition hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400'
            : 'inline-flex items-center gap-1 rounded-md border border-red-200 px-2 py-1 font-medium text-red-600 transition hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400';
@endphp

<form method="POST" action="{{ $action }}" data-delete-confirm
    @if ($title) data-dc-title="{{ $title }}" @endif
    @if ($message) data-dc-message="{{ $message }}" @endif
    @if ($confirm) data-dc-confirm="{{ $confirm }}" @endif
    @if ($cancel) data-dc-cancel="{{ $cancel }}" @endif {{ $attributes }}>
    @csrf
    @method($method)

    @if ($slot->isEmpty())
        <button type="submit" class="{{ $buttonClasses }}">
            <i class="fa-solid fa-trash-can text-[10px]"></i> {{ $label }}
        </button>
    @else
        {{ $slot }}
    @endif
</form>
