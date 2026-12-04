@extends('Layout.app')

@php
    $stats = $stats ?? [];

    $modules = [
        [
            'key' => 'weights',
            'title' => 'Risk Model',
            'description' => 'Category and indicator weights used to calculate disruption and cost overrun risk.',
            'icon' => 'fa-solid fa-chart-line',
            'route' => 'risk-weights.index',
            'tint' => 'bg-primary-tint text-primary',
            'stat' => $stats['weights'] ?? null,
            'unit' => null,
        ],
        [
            'key' => 'rsquared',
            'title' => 'R² & Thresholds',
            'description' => 'Regression R² values, reliability thresholds, and overall risk scoring parameters.',
          'icon' => 'fa-solid fa-sliders',
            'route' => 'risk-settings.edit',
            'tint' => 'bg-primary-tint text-primary',
            'stat' => $stats['rsquared'] ?? null,
            'unit' => null,
        ],
        [
            'key' => 'levels',
            'title' => 'Risk Levels',
            'description' => 'Names, score ranges and colors of the risk scale from lowest to highest.',
            'icon' => 'fa-solid fa-layer-group',
            'route' => 'risk-levels.index',
            'tint' => 'bg-accent-tint text-tertiary',
            'stat' => $stats['levels'] ?? null,
            'unit' => 'levels',
        ],
        [
            'key' => 'caps',
            'title' => 'Risk Caps',
            'description' => 'Upper limits applied to category scores and input values before scoring.',
            'icon' => 'fa-solid fa-gauge-high',
            'route' => 'risk-caps.index',
            'tint' => 'bg-risk-high-tint text-risk-high',
            'stat' => $stats['caps'] ?? null,
            'unit' => 'caps',
        ],
        [
            'key' => 'recommendations',
            'title' => 'Risk Recommendations',
            'description' => 'Mitigation actions shown on the assessment result for each category and level.',
            'icon' => 'fa-solid fa-lightbulb',
            'route' => 'risk-recommendations.index',
            'tint' => 'bg-secondary-tint text-secondary',
            'stat' => $stats['recommendations'] ?? null,
            'unit' => 'recommendations',
        ],
    ];

    $flow = [
        ['title' => 'Caps', 'text' => 'Inputs and category scores are limited.'],
        ['title' => 'Weights', 'text' => 'Category and indicator weights turn inputs into risk scores.'],
        // ['title' => 'R² & Thresholds', 'text' => 'Regression reliability and scoring thresholds are applied.'],
        ['title' => 'Levels', 'text' => 'Each score is placed on the risk scale.'],
        ['title' => 'Recommendations', 'text' => 'Actions are listed for Moderate and above.'],
    ];
@endphp

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-page-title title="System Configuration"
                subtitle="Choose a module to configure how risk is calculated and rated." />
        </div>

        {{-- Heads-up: changes affect new assessments only --}}
        <div class="flex items-start gap-3 rounded-[20px] lg:rounded-lg border border-secondary-container bg-secondary-tint px-4 py-3">
            <i class="fa-solid fa-circle-info mt-0.5 text-sm text-secondary" aria-hidden="true"></i>
            <p class="text-xs leading-relaxed text-text-secondary">
                Changes made in these modules apply to assessments created afterward. Saved assessments keep their
                original scores and are only re-placed on the current risk scale when viewed.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-space-md md:grid-cols-2">
            @foreach ($modules as $module)
                @php
                    $url = Route::has($module['route']) ? route($module['route']) : '#';
                    $updated = $stats['updated'][$module['key']] ?? null;
                @endphp

                <a href="{{ $url }}"
                    class="group flex flex-col gap-4 rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] transition hover:-translate-y-0.5 hover:border-primary-light hover:shadow-[0_8px_28px_rgba(23,69,121,0.12)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-light motion-reduce:transition-none motion-reduce:hover:translate-y-0 {{ $loop->last ? 'md:col-span-2' : '' }}">

                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $module['tint'] }}">
                            <i class="{{ $module['icon'] }} text-lg" aria-hidden="true"></i>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-semibold text-text-primary">{{ $module['title'] }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-muted">{{ $module['description'] }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-border/60 pt-3">
                        <div class="flex min-w-0 flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                            @if ($module['stat'] !== null)
                                <span class="font-medium text-text-secondary tabular-nums">
                                    {{ $module['stat'] }}{{ $module['unit'] ? ' ' . $module['unit'] : '' }}
                                </span>
                            @endif

                            @if ($updated)
                                <span>Updated {{ $updated->diffForHumans() }}</span>
                            @endif

                            @if ($module['stat'] === null && !$updated)
                                <span>Not yet configured</span>
                            @endif
                        </div>

                        <span class="flex shrink-0 items-center gap-1.5 text-xs font-medium text-primary-light group-hover:text-primary">
                            Manage
                            <i class="fa-solid fa-chevron-right text-[10px] transition-transform group-hover:translate-x-0.5 motion-reduce:transition-none"
                                aria-hidden="true"></i>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

        <section
            class="flex flex-col gap-space-md rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)]">
            <div>
                <h3 class="text-sm font-semibold">How a score is produced</h3>
                <p class="text-xs text-muted">Each module controls one step. Change one and the steps after it are affected.
                </p>
            </div>

            <ol class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($flow as $i => $step)
                    <li class="relative flex gap-3 rounded-[20px] bg-bg-app px-4 py-3">
                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-xs font-semibold text-on-primary tabular-nums">
                            {{ $i + 1 }}
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-text-primary">{{ $step['title'] }}</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-muted">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>
@endsection
