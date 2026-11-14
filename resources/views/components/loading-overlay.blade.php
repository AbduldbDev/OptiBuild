@props([
    'id' => 'loading-overlay',
    'title' => 'Running Risk Assessment',
    'texts' => [
        'Collecting project conditions…',
        'Computing disruption risk…',
        'Evaluating cost overrun risk…',
        'Calibrating risk levels…',
        'Preparing recommendations…',
        'Almost done…',
    ],
    'icon' => 'fa-solid fa-gauge-high',
])

{{-- Full-screen loading overlay. Shown when a form with [data-loading-form]
     submits (bind via public/js/loader/loader.js). --}}
<div id="{{ $id }}" data-loading-overlay hidden role="status" aria-live="polite"
    data-overlay-texts='@json($texts)'
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/45 backdrop-blur-sm p-space-md opacity-0 pointer-events-none transition-opacity duration-300">

    <div
        class="w-full max-w-xs rounded-[20px] bg-surface p-space-xl shadow-[0_24px_60px_rgba(15,47,85,0.25)] flex flex-col items-center gap-space-md text-center">

        {{-- Animated icon with pulsing rings --}}
        <div class="relative flex items-center justify-center w-20 h-20" aria-hidden="true">
            <span class="absolute inset-0 rounded-full border-2 border-primary-light/40 ob-ring"></span>
            <span class="absolute inset-0 rounded-full border-2 border-primary-light/30 ob-ring"
                style="animation-delay: 0.8s"></span>
            <span class="relative flex items-center justify-center w-14 h-14 rounded-full bg-primary-tint">
                <i class="{{ $icon }} text-[26px] text-primary-light ob-gauge"></i>
            </span>
        </div>

        <h3 class="font-headline-md text-headline-md text-text-primary font-bold">
            {{ $title }}
        </h3>

        <p data-overlay-text
            class="ob-text-in min-h-5 font-body-lg text-body-lg text-text-secondary">
            {{ $texts[0] }}
        </p>

        {{-- Indeterminate progress bar --}}
        <div class="relative w-full h-1.5 rounded-full bg-surface-container overflow-hidden" aria-hidden="true">
            <span
                class="absolute inset-y-0 left-0 w-1/3 rounded-full bg-gradient-to-r from-primary to-primary-light ob-slide"></span>
        </div>
    </div>
</div>

@once
    <script src="{{ asset('/js/loader/loader.js') }}"></script>
@endonce
