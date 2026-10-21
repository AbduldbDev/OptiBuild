@props([
    'title' => '',
    'subtitle' => '',
    'url' => '',
    'back' => 'false',
    'buttonText' => null,
    'buttonRoute' => null,
    'buttonParams' => [],
])

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
    <div class="flex items-center gap-space-sm">
        @if ($back !== 'false')
            <a href="{{ url()->previous() }}" aria-label="Go back" title="Go back"
                class="shrink-0 w-10 h-10 inline-flex items-center justify-center rounded-full bg-surface hover:bg-surface-container text-text-secondary hover:text-text-primary shadow-sm border border-border transition-colors">
                <span class="material-symbols-outlined text-[20px]">
                    arrow_back
                </span>
            </a>
        @endif

        <div class="flex flex-col">
            <h1 class="font-headline-md text-headline-md text-text-primary font-bold">
                {{ $title }}
            </h1>

            <span class="font-caption text-caption text-text-muted">
                {{ $subtitle }}
            </span>
        </div>
    </div>


    @if ($buttonText && $buttonRoute)
        <a href="{{ route($buttonRoute, $buttonParams) }}"
            class="shrink-0 h-10 sm:h-11 px-space-lg inline-flex items-center justify-center gap-space-sm rounded-full bg-linear-to-r from-primary to-primary-light text-on-primary font-label-md text-[13px] shadow-md hover:from-primary-dark hover:to-primary transition-all">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>{{ Str::title($buttonText) }}</span>
        </a>
    @endif
</div>
