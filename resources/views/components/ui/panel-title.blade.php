@props([
    'title' => '',
    'subtitle' => '',
])

<div class="mb-space-md">
    <h2 class="text-[18px] font-semibold text-on-surface leading-tight">
        {{ $title }}
    </h2>
    <p class="mt-1 text-[13px] text-on-surface-variant">
        {{ $subtitle }}
    </p>
</div>
