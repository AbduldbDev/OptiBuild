@extends('Layout.app')

@php
    $palette = [
        'emerald' => [
            'bar' => 'bg-emerald-500',
            'badge' => 'bg-emerald-100 text-emerald-700',
            'dot' => 'bg-emerald-500',
            'soft' => 'bg-emerald-50',
            'text' => 'text-emerald-700',
            'ring' => 'ring-emerald-200',
        ],
        'lime' => [
            'bar' => 'bg-lime-500',
            'badge' => 'bg-lime-100 text-lime-700',
            'dot' => 'bg-lime-500',
            'soft' => 'bg-lime-50',
            'text' => 'text-lime-700',
            'ring' => 'ring-lime-200',
        ],
        'amber' => [
            'bar' => 'bg-amber-500',
            'badge' => 'bg-amber-100 text-amber-700',
            'dot' => 'bg-amber-500',
            'soft' => 'bg-amber-50',
            'text' => 'text-amber-700',
            'ring' => 'ring-amber-200',
        ],
        'orange' => [
            'bar' => 'bg-orange-500',
            'badge' => 'bg-orange-100 text-orange-700',
            'dot' => 'bg-orange-500',
            'soft' => 'bg-orange-50',
            'text' => 'text-orange-700',
            'ring' => 'ring-orange-200',
        ],
        'red' => [
            'bar' => 'bg-red-600',
            'badge' => 'bg-red-100 text-red-700',
            'dot' => 'bg-red-500',
            'soft' => 'bg-red-50',
            'text' => 'text-red-700',
            'ring' => 'ring-red-200',
        ],
        'sky' => [
            'bar' => 'bg-sky-500',
            'badge' => 'bg-sky-100 text-sky-700',
            'dot' => 'bg-sky-500',
            'soft' => 'bg-sky-50',
            'text' => 'text-sky-700',
            'ring' => 'ring-sky-200',
        ],
        'gray' => [
            'bar' => 'bg-gray-400',
            'badge' => 'bg-gray-100 text-gray-700',
            'dot' => 'bg-gray-400',
            'soft' => 'bg-gray-50',
            'text' => 'text-gray-700',
            'ring' => 'ring-gray-200',
        ],
    ];

    $levelColors = \App\Models\RiskLevel::colorMap();
    $classicColors = [
        'Very Low' => 'emerald',
        'Low' => 'lime',
        'Moderate' => 'amber',
        'High' => 'orange',
        'Very High' => 'red',
    ];
    $colorFor = fn($label) => $levelColors[$label] ?? ($classicColors[$label] ?? 'gray');

    $usedLevels = collect([$assessment->disruption_level, $assessment->cost_overrun_level])
        ->merge(collect($assessment->disruption_breakdown)->pluck('level'))
        ->merge(collect($assessment->cost_breakdown)->pluck('level'))
        ->merge(collect($assessment->recommendations)->pluck('level'))
        ->filter()
        ->unique();

    $colors = $usedLevels
        ->mapWithKeys(fn($label) => [$label => $palette[$colorFor($label)] ?? $palette['gray']])
        ->all();

    $scores = [
        [
            'title' => 'Project Disruption Risk',
            'score' => $assessment->disruption_risk,
            'level' => $assessment->disruption_level,
            'note' => null,
            'regression' => $assessment->disruption_regression,
        ],
        [
            'title' => 'Cost Overrun Risk',
            'score' => $assessment->cost_overrun_risk,
            'level' => $assessment->cost_overrun_level,
            'note' => null,
            'regression' => $assessment->cost_regression,
        ],
    ];
    $breakdowns = [
        'Project Disruption Breakdown' => $assessment->disruption_breakdown,
        'Cost Overrun Breakdown' => $assessment->cost_breakdown,
    ];

    $opt = fn(string $key, $value) => $value !== null ? config("risk.options.$key.$value") ?? '—' : '—';

    $planned = (float) $assessment->planned_completion;
    $actual = (float) $assessment->actual_completion;
    $budgetUsed = (float) $assessment->budget_utilized;
    $equipment = (float) $assessment->equipment_availability;
    $available = (int) $assessment->available_workforce;
    $required = (int) $assessment->required_workforce;

    $behindSchedule = $actual < $planned;
    $overspending = $budgetUsed > $actual;
    $understaffed = $available < $required;
    $costVariance = (float) $assessment->material_cost_variance;

    $overview = [
        'Project Type' => $opt('project_type', $assessment->project_type),
        'Location' => $assessment->project_location ?: '—',
        'Contractor' => $assessment->contractor ?? '—',
        'Project Manager' => $assessment->project_manager ?: '—',
    ];

    $schedule = [
        'Start Date' => $assessment->start_date->format('M d, Y'),
        'Target Completion' => $assessment->target_completion_date->format('M d, Y'),
        'Assessed As Of' => $assessment->assessment_date?->format('M d, Y') ?? '—',
        'Total Budget' => '₱' . number_format($assessment->total_budget, 2),
    ];

    $conditions = [
        'Design Changes' => $opt('design_changes', $assessment->design_changes),
        'Scope Changes' => $opt('scope_adjustments', $assessment->scope_adjustments),
        'Permit Issues' => $opt('permit_issues', $assessment->permit_issues),
        'Material Delivery' => $opt('material_delivery_status', $assessment->material_delivery_status),
        'Subcontractor' => $opt('subcontractor_performance', $assessment->subcontractor_performance),
        'Cash Flow' => $opt('cash_flow_status', $assessment->cash_flow_status),
    ];

    $fmt = fn($n) => rtrim(rtrim(number_format($n, 1), '0'), '.');

    // Table 1 / Table 2 indicators rated on the form (empty for older assessments).
    $ratings = $assessment->factor_ratings ?? [];

    $fmtVar = fn($v) => $v === null ? 'Not provided' : ($v > 0 ? '+' : '') . $fmt((float) $v) . '%';

    // The scale (lowest band first) comes from the Risk Levels module, not from fixed names.
    $scale = \App\Models\RiskLevel::resolved();
    $levels = array_column($scale, 'label');

    // Current level = the one saved with this assessment. If it was renamed or deleted since,
    // place the saved score on the current scale instead of breaking the page.
    $level = $assessment->overall_level;
    if (!in_array($level, $levels, true)) {
        $level =
            collect($scale)->first(fn($l) => (float) $assessment->overall_risk <= $l['max'])['label'] ?? end($levels);
    }

    $index = array_search($level, $levels, true);
    $step = $index + 1;
    $ratio = count($levels) > 1 ? $index / (count($levels) - 1) : 0; // 0 = lowest band, 1 = highest
    $iconIdx = (int) round($ratio * 4); // picks one of the 5 icons below by position on the scale

    $p = $palette[$colorFor($level)] ?? $palette['gray'];
    $theme = [
        'bar' => $p['dot'],
        'soft' => $p['soft'],
        'text' => $p['text'],
        'ring' => $p['ring'],
    ];

    $icons = [
        'Very Low' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        'Low' =>
            '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
        'Moderate' =>
            '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
        'High' =>
            '<polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
        'Very High' =>
            '<polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>',
    ];

    $urgent = $ratio >= 0.75;
@endphp

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Projects', 'url' => route('projects.active')],
                ['label' => $assessment->project_name, 'url' => route('projects.show', $assessment->project_id)],
                ['label' => 'Assessment Result'],
            ]" />

            <x-page-title :title="$assessment->project_name" back="true"
                subtitle="Risk assessment result and recommended mitigation actions." />
        </div>


        <div
            class="relative overflow-hidden rounded-lg border border-border/60 bg-surface shadow-[0_4px_24px_rgba(23,69,121,0.06)]">
            <div class="flex flex-col gap-3 p-4 pl-5 sm:flex-row sm:items-start sm:gap-4">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ring-1 {{ $theme['soft'] }} {{ $theme['text'] }} {{ $theme['ring'] }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        {!! array_values($icons)[$iconIdx] !!}
                    </svg>
                </div>

                <div class="min-w-0 flex-1 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-muted">
                                Assessment summary
                            </h3>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-xs font-semibold ring-1 {{ $theme['soft'] }} {{ $theme['text'] }} {{ $theme['ring'] }}">
                                <span
                                    class="h-1.5 w-1.5 rounded-full {{ $theme['bar'] }} {{ $urgent ? 'animate-pulse' : '' }}"></span>
                                {{ $level }} risk
                            </span>
                        </div>

                        <span class="text-xs tabular-nums text-muted">
                            Level {{ $step }} of {{ count($levels) }}
                        </span>
                    </div>

                    <p class="text-sm leading-relaxed text-foreground">
                        {{ $assessment->summary }}
                    </p>

                    <div class="pt-1" role="img"
                        aria-label="Risk level {{ $level }}, {{ $step }} of {{ count($levels) }}">
                        <div class="flex gap-1">
                            @foreach ($levels as $i => $name)
                                <span
                                    class="h-1.5 flex-1 rounded-full transition-colors {{ $i <= $index ? $theme['bar'] : 'bg-border/60' }}"></span>
                            @endforeach
                        </div>

                        <div class="mt-1 flex justify-between text-[10px] text-muted">
                            <span>{{ $levels[0] }}</span>
                            <span>{{ end($levels) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-space-md md:grid-cols-2">
            @foreach ($scores as $s)
                <div
                    class="flex flex-col gap-3 rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)]">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold">{{ $s['title'] }}</h3>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $colors[$s['level']]['badge'] }}">
                            {{ $s['level'] }}
                        </span>
                    </div>
                    <p class="text-4xl font-bold">{{ number_format($s['score'], 1) }}%</p>
                    <div class="h-2 w-full overflow-hidden rounded-full bg-surface-container">
                        <div class="h-full rounded-full {{ $colors[$s['level']]['bar'] }}"
                            style="width: {{ $s['score'] }}%"></div>
                    </div>
                    
                    @if (!empty($s['regression']))
                        <div class="mt-2 space-y-1 border-t border-border/60 pt-3">
                            <p class="text-xs font-semibold text-muted">Regression Model Details</p>
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <span class="text-muted">Y value:</span>
                                    <span class="font-mono font-semibold">{{ number_format($s['regression']['y'], 4) }}</span>
                                </div>
                                <div>
                                    <span class="text-muted">Intercept:</span>
                                    <span class="font-mono font-semibold">{{ number_format($s['regression']['intercept'], 4) }}</span>
                                </div>
                            </div>
                            
                            @if ($s['regression']['r_squared'] !== null)
                                <div class="text-xs">
                                    <span class="text-muted">R² (variance explained):</span>
                                    <span class="font-mono font-semibold">{{ number_format($s['regression']['r_squared'], 4) }}</span>
                                </div>
                            @endif
                            
                            <details class="text-xs">
                                <summary class="cursor-pointer text-muted hover:text-foreground">Domain Means & Coefficients</summary>
                                <div class="mt-2 space-y-1">
                                    @foreach ($s['regression']['coefficients'] as $domain => $coef)
                                        @php
                                            $mean = $s['regression']['domain_means'][$domain] ?? null;
                                            $label = str_replace('_', ' ', ucfirst($domain));
                                        @endphp
                                        <div class="flex justify-between gap-2 rounded bg-surface-container/50 px-2 py-1">
                                            <span class="text-muted">{{ $label }}:</span>
                                            <span class="font-mono">
                                                {{ $mean !== null ? number_format($mean, 2) : 'N/A' }} × {{ number_format($coef, 4) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </details>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- SOP 4: Spearman Correlation Card --}}
        @php
            $correlation = config('correlation');
            $disruptionCategories = config('risk.models.disruption.categories');
            $costCategories = config('risk.models.cost.categories');
            
            // Determine interpretation based on actual levels
            $disruptionLevel = $assessment->disruption_level;
            $costLevel = $assessment->cost_overrun_level;
            $levelsMatch = $disruptionLevel === $costLevel;
            
            $interpretation = $levelsMatch
                ? "Both risks are classified as {$disruptionLevel}, consistent with the study's strong positive relationship (rho = 0.85)."
                : "The levels differ ({$disruptionLevel} disruption vs {$costLevel} cost overrun). The correlation is a tendency, not a rule; review both risks separately.";
            
            // Helper to get band label for a rho value
            $getBand = function($rho) use ($correlation) {
                foreach ($correlation['bands'] as $band) {
                    if ($rho >= $band['min']) {
                        return $band['label'];
                    }
                }
                return 'Weak Positive';
            };
        @endphp
        
        <section class="flex flex-col gap-space-md rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl">
            <x-ui.panel-title 
                title="Disruption-Cost Relationship (SOP 4)" 
                subtitle="Spearman correlation analysis from the validation study (N=390, p<0.001)"
                icon="fa-solid fa-chart-line" />
            
            <div class="space-y-4">
                <div class="rounded-lg border border-border/60 bg-surface-container/30 p-4">
                    <p class="text-sm">
                        <strong>Study finding:</strong> Overall disruption vs overall cost overrun, 
                        Spearman rho = <span class="font-mono font-semibold">{{ $correlation['overall_rho'] }}</span> 
                        ({{ $getBand($correlation['overall_rho']) }}, p &lt; 0.001, Significant).
                    </p>
                </div>
                
                <div class="rounded-lg border border-border/60 bg-surface-container/30 p-4">
                    <p class="text-sm"><strong>This project:</strong> {{ $interpretation }}</p>
                </div>
                
                <div class="overflow-x-auto">
                    <p class="mb-2 text-xs font-semibold text-muted">Domain-Level Correlations</p>
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b border-border/60">
                                <th class="p-2 text-left font-semibold">Disruption ↓ / Cost →</th>
                                @foreach ($costCategories as $key => $cat)
                                    <th class="p-2 text-center font-semibold">{{ $cat['label'] }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($disruptionCategories as $dKey => $dCat)
                                <tr class="border-b border-border/60">
                                    <td class="p-2 font-semibold">{{ $dCat['label'] }}</td>
                                    @foreach ($costCategories as $cKey => $cCat)
                                        @php
                                            $rho = $correlation['matrix'][$dKey][$cKey] ?? null;
                                            $band = $rho !== null ? $getBand($rho) : 'N/A';
                                            $bgClass = match(true) {
                                                $rho >= 0.70 => 'bg-emerald-100',
                                                $rho >= 0.40 => 'bg-amber-100',
                                                default => 'bg-gray-100',
                                            };
                                        @endphp
                                        <td class="p-2 text-center {{ $bgClass }}">
                                            @if ($rho !== null)
                                                <div class="font-mono font-semibold">{{ number_format($rho, 2) }}</div>
                                                <div class="text-[10px] text-muted">{{ $band }}</div>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section
            class="flex flex-col gap-space-md rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl">
            <x-ui.panel-title title="Recommendations"
                subtitle="Prioritized by risk score. Only categories at Moderate risk or above are listed."
                icon="fa-solid fa-lightbulb" />

            @forelse ($assessment->recommendations as $rec)
                <div class="flex flex-col gap-1 rounded-lg border border-border/60 p-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $colors[$rec['level']]['badge'] }}">
                            {{ $rec['level'] }} · {{ number_format($rec['score'], 1) }}%
                        </span>
                        <span class="text-xs text-muted">{{ $rec['type'] }}</span>
                    </div>
                    <h4 class="text-sm font-semibold">{{ $rec['category'] }}</h4>
                    @php
                        // New assessments store a list; older ones only have a single 'action' text.
                        $actions = $rec['actions'] ?? array_filter([$rec['action'] ?? null]);
                    @endphp
                    @if (count($actions) > 1)
                        <ul class="list-disc space-y-1 pl-4 text-sm text-muted">
                            @foreach ($actions as $action)
                                <li>{{ $action }}</li>
                            @endforeach
                        </ul>
                    @elseif (count($actions) === 1)
                        <p class="text-sm text-muted">{{ reset($actions) }}</p>
                    @else
                        <p class="text-sm text-muted">No recommendation is configured for this category.</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-muted">No category reached the mitigation threshold. Continue regular monitoring.</p>
            @endforelse
        </section>

        @if ($assessment->ai_status === 'completed')
            <section
                class="flex flex-col gap-space-md rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl">
                <x-ui.panel-title title="AI Feedback"
                    subtitle="Supplementary AI analysis. It explains the results above and does not change them."
                    icon="fa-solid fa-wand-magic-sparkles" />

                @if ($assessment->ai_status === 'completed' && $assessment->ai_feedback)
                    @php $ai = $assessment->ai_feedback; @endphp

                    @if (!empty($ai['summary']))
                        <p class="text-sm">{{ $ai['summary'] }}</p>
                    @endif

                    <div class="grid grid-cols-1 gap-space-md lg:grid-cols-3">
                        @foreach (['Key Risk Drivers' => $ai['key_drivers'] ?? [], 'Additional Actions' => $ai['additional_actions'] ?? [], 'What to Monitor' => $ai['watch_items'] ?? []] as $heading => $items)
                            @if (count($items))
                                <div class="flex flex-col gap-2 rounded-lg border border-border/60 p-4">
                                    <h4 class="text-sm font-semibold">{{ $heading }}</h4>
                                    <ul class="list-disc space-y-1 pl-4 text-sm text-muted">
                                        @foreach ($items as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <p class="text-xs text-muted">
                        AI-generated by {{ $assessment->ai_model }} on
                        {{ $assessment->ai_generated_at?->format('M d, Y h:i A') }}.
                        Verify before acting; the system recommendations above remain the basis of this assessment.
                    </p>
                @elseif ($assessment->ai_status === 'failed')
                    <p class="text-sm text-muted">AI feedback could not be generated for this assessment. The system
                        recommendations above are complete and unaffected.</p>
                @else
                    <p class="text-sm text-muted">AI feedback is not available (not configured). The system recommendations
                        above are complete.</p>
                @endif
            </section>
        @endif

        {{-- Category breakdowns --}}
        <div class="grid grid-cols-1 gap-space-md lg:grid-cols-2">
            @foreach ($breakdowns as $title => $categories)
                <section
                    class="flex flex-col gap-space-md rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)]">
                    <h3 class="text-sm font-semibold">{{ $title }}</h3>

                    @foreach ($categories as $cat)
                        @php $noData = !empty($cat['no_data']); @endphp
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center justify-between text-sm">
                                <span>{{ $cat['label'] }}</span>
                                @if ($noData)
                                    <span class="text-xs text-muted">Not assessed</span>
                                @else
                                    <span class="font-semibold">{{ number_format($cat['score'], 1) }}% ·
                                        {{ $cat['level'] }}</span>
                                @endif
                            </div>
                            @unless ($noData)
                                <div class="h-2 w-full overflow-hidden rounded-full bg-surface-container">
                                    <div class="h-full rounded-full {{ $colors[$cat['level']]['bar'] }}"
                                        style="width: {{ $cat['score'] }}%"></div>
                                </div>
                            @endunless
                        </div>
                    @endforeach
                </section>
            @endforeach
        </div>

        <section
            class="flex flex-col gap-space-lg rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)]">

            <header class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-semibold">Submitted Information</h3>
                    <p class="text-xs text-muted">Data provided for this risk assessment</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if ($behindSchedule)
                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700 ring-1 ring-red-200">
                            Behind schedule
                        </span>
                    @endif
                    @if ($overspending)
                        <span
                            class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 ring-1 ring-amber-200">
                            Spend ahead of progress
                        </span>
                    @endif
                    @if ($understaffed)
                        <span
                            class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 ring-1 ring-amber-200">
                            Workforce shortfall
                        </span>
                    @endif
                </div>
            </header>

            {{-- Overview --}}
            <div class="flex flex-col gap-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-muted">Project Overview</h4>
                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($overview as $label => $value)
                        <div class="rounded-xl bg-black/3 px-4 py-3">
                            <dt class="text-xs text-muted">{{ $label }}</dt>
                            <dd class="mt-0.5 truncate text-sm font-medium" title="{{ $value }}">
                                {{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Schedule & budget --}}
            <div class="flex flex-col gap-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-muted">Schedule &amp; Budget</h4>
                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($schedule as $label => $value)
                        <div class="rounded-xl bg-black/3 px-4 py-3">
                            <dt class="text-xs text-muted">{{ $label }}</dt>
                            <dd class="mt-0.5 text-sm font-semibold tabular-nums">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Progress --}}
            <div class="flex flex-col gap-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-muted">Progress &amp; Resources</h4>
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

                    {{-- Completion --}}
                    <div class="rounded-lg border border-border/60 p-4">
                        <div class="flex items-baseline justify-between">
                            <span class="text-xs text-muted">Completion (actual vs planned)</span>
                            <span
                                class="text-sm font-semibold tabular-nums {{ $behindSchedule ? 'text-red-600' : 'text-emerald-600' }}">
                                {{ $fmt($actual) }}% <span class="font-normal text-muted">/
                                    {{ $fmt($planned) }}%</span>
                            </span>
                        </div>
                        <div class="relative mt-3 h-2 rounded-full bg-black/6">
                            <div class="absolute inset-y-0 left-0 rounded-full {{ $behindSchedule ? 'bg-red-500' : 'bg-emerald-500' }}"
                                style="width: {{ min(100, max(0, $actual)) }}%"></div>
                            <div class="absolute -top-1 h-4 w-0.5 rounded bg-gray-800"
                                style="left: {{ min(100, max(0, $planned)) }}%" title="Planned {{ $fmt($planned) }}%">
                            </div>
                        </div>
                        <p class="mt-2 text-[11px] text-muted">Dark marker shows the planned completion.</p>
                    </div>

                    {{-- Budget --}}
                    <div class="rounded-lg border border-border/60 p-4">
                        <div class="flex items-baseline justify-between">
                            <span class="text-xs text-muted">Budget Utilized</span>
                            <span class="text-sm font-semibold tabular-nums {{ $overspending ? 'text-amber-600' : '' }}">
                                {{ $fmt($budgetUsed) }}%
                            </span>
                        </div>
                        <div class="mt-3 h-2 rounded-full bg-black/6">
                            <div class="h-full rounded-full {{ $budgetUsed > 100 ? 'bg-red-500' : ($overspending ? 'bg-amber-500' : 'bg-blue-500') }}"
                                style="width: {{ min(100, max(0, $budgetUsed)) }}%"></div>
                        </div>
                        <p class="mt-2 text-[11px] text-muted">
                            {{ $overspending ? 'Spending is ahead of actual progress.' : 'Spending is in line with progress.' }}
                        </p>
                    </div>

                    {{-- Workforce --}}
                    <div class="rounded-lg border border-border/60 p-4">
                        <div class="flex items-baseline justify-between">
                            <span class="text-xs text-muted">Workforce (available / required)</span>
                            <span
                                class="text-sm font-semibold tabular-nums {{ $understaffed ? 'text-red-600' : 'text-emerald-600' }}">
                                {{ $available }} <span class="font-normal text-muted">/ {{ $required }}</span>
                            </span>
                        </div>
                        <div class="mt-3 h-2 rounded-full bg-black/6">
                            <div class="h-full rounded-full {{ $understaffed ? 'bg-red-500' : 'bg-emerald-500' }}"
                                style="width: {{ $required > 0 ? min(100, round(($available / $required) * 100)) : 100 }}%">
                            </div>
                        </div>
                    </div>

                    {{-- Equipment --}}
                    <div class="rounded-lg border border-border/60 p-4">
                        <div class="flex items-baseline justify-between">
                            <span class="text-xs text-muted">Equipment Availability</span>
                            <span class="text-sm font-semibold tabular-nums">{{ $fmt($equipment) }}%</span>
                        </div>
                        <div class="mt-3 h-2 rounded-full bg-black/6">
                            <div class="h-full rounded-full {{ $equipment < 70 ? 'bg-amber-500' : 'bg-blue-500' }}"
                                style="width: {{ min(100, max(0, $equipment)) }}%"></div>
                        </div>
                    </div>
                </div>

                {{-- Quick stats --}}
                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-xl bg-black/3 px-4 py-3">
                        <dt class="text-xs text-muted">Delays Encountered</dt>
                        <dd
                            class="mt-0.5 text-lg font-semibold tabular-nums {{ $assessment->delays_count > 0 ? 'text-amber-600' : '' }}">
                            {{ $assessment->delays_count }}
                        </dd>
                    </div>
                    <div class="rounded-xl bg-black/3 px-4 py-3">
                        <dt class="text-xs text-muted">Weather Delay Days</dt>
                        <dd class="mt-0.5 text-lg font-semibold tabular-nums">{{ $assessment->weather_delay_days }}
                        </dd>
                    </div>
                    <div class="rounded-xl bg-black/3 px-4 py-3">
                        <dt class="text-xs text-muted">Material Cost Variance</dt>
                        <dd
                            class="mt-0.5 text-lg font-semibold tabular-nums {{ $costVariance > 0 ? 'text-red-600' : ($costVariance < 0 ? 'text-emerald-600' : '') }}">
                            {{ $costVariance > 0 ? '+' : '' }}{{ $fmt($costVariance) }}%
                        </dd>
                    </div>
                    <div class="rounded-xl bg-black/3 px-4 py-3">
                        <dt class="text-xs text-muted">Labor Cost Variance</dt>
                        <dd class="mt-0.5 text-lg font-semibold tabular-nums">
                            {{ $fmtVar($assessment->labor_cost_variance) }}</dd>
                    </div>
                    <div class="rounded-xl bg-black/3 px-4 py-3">
                        <dt class="text-xs text-muted">Equipment Cost Variance</dt>
                        <dd class="mt-0.5 text-lg font-semibold tabular-nums">
                            {{ $fmtVar($assessment->equipment_cost_variance) }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Conditions --}}
            <div class="flex flex-col gap-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-muted">Project Conditions</h4>
                <dl class="grid grid-cols-1 gap-x-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($conditions as $label => $value)
                        <div class="flex items-center justify-between gap-3 border-b border-border/50 py-2.5 text-sm">
                            <dt class="text-muted">{{ $label }}</dt>
                            <dd class="rounded-full bg-black/5 px-2.5 py-0.5 text-xs font-medium">{{ $value }}
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Factor ratings (Table 1 / Table 2 indicators) --}}
            @if ($ratings)
                <div class="flex flex-col gap-3">
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-muted">Risk Factor Ratings</h4>
                    <dl class="grid grid-cols-1 gap-x-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach (config('risk.factors') as $key => $factor)
                            @continue(!isset($ratings[$key]))
                            <div class="flex items-center justify-between gap-3 border-b border-border/50 py-2.5 text-sm">
                                <dt class="text-muted">{{ $factor['label'] }}</dt>
                                <dd class="rounded-full bg-black/5 px-2.5 py-0.5 text-xs font-medium">
                                    {{ config("risk.scales.{$factor['scale']}.{$ratings[$key]}") }}
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            @endif
        </section>

        {{-- Project outcome (close-out): actual results, used later to validate prediction accuracy --}}
        <section
            class="flex flex-col gap-space-md rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)]">
            <div>
                <h3 class="text-base font-semibold">Project Outcome</h3>
                <p class="text-xs text-muted">Record what actually happened once the project is finished.</p>
            </div>

            @if ($assessment->isClosed())
                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-xl bg-black/3 px-4 py-3">
                        <dt class="text-xs text-muted">Actual Delay (days)</dt>
                        <dd class="mt-0.5 text-lg font-semibold tabular-nums">{{ $assessment->actual_delay_days }}
                        </dd>
                    </div>
                    <div class="rounded-xl bg-black/3 px-4 py-3">
                        <dt class="text-xs text-muted">Actual Cost Overrun</dt>
                        <dd class="mt-0.5 text-lg font-semibold tabular-nums">
                            {{ $fmtVar($assessment->actual_cost_overrun_percent) }}</dd>
                    </div>
                    <div class="rounded-xl bg-black/3 px-4 py-3">
                        <dt class="text-xs text-muted">Recorded On</dt>
                        <dd class="mt-0.5 text-sm font-semibold">{{ $assessment->closed_at->format('M d, Y') }}</dd>
                    </div>
                </dl>
            @else
                <form method="POST" action="{{ route('risk-assessment.close-out', $assessment->id) }}"
                    class="flex flex-col gap-space-md">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                        <x-form.input name="actual_delay_days" type="number" min="0" label="Actual Delay (days)"
                            required placeholder="e.g. 14" />

                        <x-form.input name="actual_cost_overrun_percent" type="number" step="0.01"
                            label="Actual Cost Overrun (%)" required
                            hint="Final cost vs. approved budget. Use a negative value if under budget."
                            placeholder="e.g. 6.5" />
                    </div>

                    <div class="flex sm:justify-end">
                        <x-ui.button-blue icon="fa-solid fa-flag-checkered" text="Save Outcome"
                            loading-text="Saving..." />
                    </div>
                </form>
            @endif
        </section>
    </div>
@endsection
