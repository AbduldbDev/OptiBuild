@props(['id', 'title', 'subtitle' => '', 'class' => '', 'height' => '260px'])

<div {{ $attributes->merge(['class' => 'bg-surface rounded-[20px] p-space-md sm:p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] flex flex-col gap-space-md min-w-0 w-full ' . $class]) }}
    data-chart-card>
    <div class="flex flex-col gap-0.5 min-w-0">
        <h3 class="font-headline-sm text-[15px] text-text-primary font-bold truncate">
            {{ $title }}
        </h3>
        @if ($subtitle)
            <span class="font-caption text-caption text-text-muted truncate"
                title="{{ $subtitle }}">{{ $subtitle }}</span>
        @endif
    </div>

    <div class="relative" data-chart-container data-chart-id="{{ $id }}">
        <div data-chart class="w-full min-w-0 overflow-hidden" style="height: {{ $height }}"></div>

        <div data-chart-skeleton aria-hidden="true"
            class="absolute inset-0 bg-surface flex flex-col justify-center gap-3">
            @if (str_contains($class, 'donut'))
                <div class="flex items-center justify-center gap-space-lg w-full">
                    <div class="size-40 rounded-full bg-surface-container animate-pulse"></div>
                    <div class="hidden sm:flex flex-col gap-2 w-28">
                        <div class="h-3 rounded-full bg-surface-container animate-pulse"></div>
                        <div class="h-3 rounded-full bg-surface-container animate-pulse w-4/5"></div>
                        <div class="h-3 rounded-full bg-surface-container animate-pulse w-3/5"></div>
                    </div>
                </div>
            @else
                <div class="flex flex-col justify-end gap-2 h-full opacity-80">
                    <div class="flex items-end gap-2 h-full">
                        <div class="flex-1 bg-surface-container rounded-md animate-pulse" style="height: 45%"></div>
                        <div class="flex-1 bg-surface-container rounded-md animate-pulse" style="height: 70%"></div>
                        <div class="flex-1 bg-surface-container rounded-md animate-pulse" style="height: 35%"></div>
                        <div class="flex-1 bg-surface-container rounded-md animate-pulse" style="height: 85%"></div>
                        <div class="flex-1 bg-surface-container rounded-md animate-pulse" style="height: 55%"></div>
                        <div class="flex-1 bg-surface-container rounded-md animate-pulse" style="height: 65%"></div>
                    </div>
                    <div class="h-3 w-3/4 rounded-full bg-surface-container animate-pulse"></div>
                </div>
            @endif
        </div>

        <div data-chart-empty hidden
            class="absolute inset-0 flex flex-col items-center justify-center gap-1.5 text-center px-space-md">
            <span class="material-symbols-outlined text-[28px] text-text-muted">bar_chart_off</span>
            <p class="font-body-md text-[12px] text-text-muted">
                No data for the selected filters.
            </p>
        </div>

        <div data-chart-error hidden
            class="absolute inset-0 flex flex-col items-center justify-center gap-1.5 text-center px-space-md">
            <span class="material-symbols-outlined text-[28px] text-error">error</span>
            <p class="font-body-md text-[12px] text-text-muted">
                Chart could not be loaded.
            </p>
        </div>
    </div>
</div>
