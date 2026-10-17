@props([
    'title' => '',
    'subtitle' => '',
    'icon' => '',
])

<div class="flex items-start md:items-center gap-space-sm">
    @if ($icon)
        <div
            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary sm:h-10 sm:w-10 sm:rounded-xl">
            <i class="{{ $icon }} text-sm sm:text-lg"></i>
        </div>
    @endif

    <div class="min-w-0">
        <h2 class="text-sm font-semibold text-text-primary sm:text-base">
            {{ $title }}
        </h2>
        <p class="mt-0.5 text-xs text-on-surface-variant sm:mt-1 sm:text-[13px]">
            {{ $subtitle }}
        </p>
    </div>
</div>
