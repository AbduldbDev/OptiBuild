@props([
    'text' => 'Back',
])

<button type="button" onclick="history.back()"
    class="cursor-pointer h-10 sm:h-11 px-space-lg inline-flex items-center justify-center rounded-full bg-surface-container hover:bg-surface-container-high text-text-secondary font-label-md text-[13px] transition-colors">
    <i class="fa-solid fa-arrow-left mr-2"></i>
    {{ $text }}
</button>
