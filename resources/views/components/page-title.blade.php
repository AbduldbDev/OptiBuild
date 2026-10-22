@props([
    'title' => '',
    'subtitle' => '',
    'url' => '',
    'back' => 'false',
    'buttonText' => null,
    'buttonRoute' => null,
    'buttonParams' => [],
    'access' => [],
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
        @if (Auth::check() && in_array(Auth::user()->user_type, $access))
            <a href="{{ route($buttonRoute, $buttonParams) }}"
                class="group flex items-center justify-center shrink-0 h-10 gap-space-sm sm:h-11 px-space-lg rounded-full bg-linear-to-r from-primary-container via-primary-light to-primary-container text-on-primary font-label-md text-label-md shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-[0.99] transition-all w-full sm:w-auto"
                type="button">
                <span
                    class="material-symbols-outlined text-[20px] transition-transform group-hover:rotate-90">add_circle</span>
                <span>{{ Str::title($buttonText) }}</span>
            </a>
        @endif
    @endif
</div>
