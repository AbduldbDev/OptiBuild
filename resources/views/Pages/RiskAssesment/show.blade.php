@extends('Layout.app')

@php
    /* ---------------------------------------------------------------------
     | Shared helpers & styles
     |---------------------------------------------------------------------*/
    $card = 'rounded-[20px] border border-border/60 bg-surface shadow-[0_4px_24px_rgba(23,69,121,0.06)]';
    $cardPad = 'p-4 sm:p-space-lg';
    $tile = 'rounded-[20px] bg-black/3 px-3 py-2.5 sm:px-4 sm:py-3';
    $sectionTitle = 'text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-muted';

    $fmt = fn($n) => rtrim(rtrim(number_format((float) $n, 1), '0'), '.');
    $fmtVar = fn($v) => $v === null ? 'Not provided' : ($v > 0 ? '+' : '') . $fmt($v) . '%';
    $pct = fn($n) => min(100, max(0, (float) $n));
    $opt = fn(string $key, $value) => $value !== null ? config("risk.options.$key.$value") ?? '—' : '—';

    /* ---------------------------------------------------------------------
     | Color palette per risk level
     |---------------------------------------------------------------------*/
    $palette = collect([
        'emerald' => ['bar' => 'bg-emerald-500', 'badge' => 'bg-emerald-100 text-emerald-700'],
        'lime' => ['bar' => 'bg-lime-500', 'badge' => 'bg-lime-100 text-lime-700'],
        'amber' => ['bar' => 'bg-amber-500', 'badge' => 'bg-amber-100 text-amber-700'],
        'orange' => ['bar' => 'bg-orange-500', 'badge' => 'bg-orange-100 text-orange-700'],
        'red' => ['bar' => 'bg-red-600', 'badge' => 'bg-red-100 text-red-700'],
        'sky' => ['bar' => 'bg-sky-500', 'badge' => 'bg-sky-100 text-sky-700'],
        'gray' => ['bar' => 'bg-gray-400', 'badge' => 'bg-gray-100 text-gray-700'],
    ]);

    $levelColors = \App\Models\RiskLevel::colorMap();
    $classicColors = [
        'Very Low' => 'emerald',
        'Low' => 'lime',
        'Moderate' => 'amber',
        'High' => 'orange',
        'Very High' => 'red',
    ];

    // Returns ['bar' => ..., 'badge' => ...] for any level label (falls back to gray).
    $levelStyle = function ($label) use ($palette, $levelColors, $classicColors) {
        $name = $levelColors[$label] ?? ($classicColors[$label] ?? 'gray');
        return $palette[$name] ?? $palette['gray'];
    };

    /* ---------------------------------------------------------------------
     | Scores & breakdowns
     |---------------------------------------------------------------------*/
    $scores = [
        [
            'title' => 'Project Disruption Risk',
            'score' => $assessment->disruption_risk,
            'level' => $assessment->disruption_level,
            'regression' => $assessment->disruption_regression,
        ],
        [
            'title' => 'Cost Overrun Risk',
            'score' => $assessment->cost_overrun_risk,
            'level' => $assessment->cost_overrun_level,
            'regression' => $assessment->cost_regression,
        ],
    ];

    $breakdowns = [
        'Project Disruption Breakdown' => $assessment->disruption_breakdown,
        'Cost Overrun Breakdown' => $assessment->cost_breakdown,
    ];

    $regressionScores = collect($scores)->filter(fn($s) => !empty($s['regression']));

    /* ---------------------------------------------------------------------
     | Submitted information
     |---------------------------------------------------------------------*/
    $planned = (float) $assessment->planned_completion;
    $actual = (float) $assessment->actual_completion;
    $budgetUsed = (float) $assessment->budget_utilized;
    $equipment = (float) $assessment->equipment_availability;
    $available = (int) $assessment->available_workforce;
    $required = (int) $assessment->required_workforce;
    $costVariance = (float) $assessment->material_cost_variance;

    $behindSchedule = $actual < $planned;
    $overspending = $budgetUsed > $actual;
    $understaffed = $available < $required;

    $flags = array_filter([
        $behindSchedule ? ['Behind schedule', 'bg-red-50 text-red-700 ring-red-200'] : null,
        $overspending ? ['Spend ahead of progress', 'bg-amber-50 text-amber-700 ring-amber-200'] : null,
        $understaffed ? ['Workforce shortfall', 'bg-amber-50 text-amber-700 ring-amber-200'] : null,
    ]);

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

    $meters = [
        [
            'label' => 'Completion (actual vs planned)',
            'value' => $fmt($actual) . '%',
            'sub' => '/ ' . $fmt($planned) . '%',
            'valueClass' => $behindSchedule ? 'text-red-600' : 'text-emerald-600',
            'bar' => $behindSchedule ? 'bg-red-500' : 'bg-emerald-500',
            'width' => $pct($actual),
            'marker' => $pct($planned),
            'markerTitle' => 'Planned ' . $fmt($planned) . '%',
            'note' => 'Dark marker shows the planned completion.',
        ],
        [
            'label' => 'Budget Utilized',
            'value' => $fmt($budgetUsed) . '%',
            'sub' => null,
            'valueClass' => $overspending ? 'text-amber-600' : '',
            'bar' => $budgetUsed > 100 ? 'bg-red-500' : ($overspending ? 'bg-amber-500' : 'bg-blue-500'),
            'width' => $pct($budgetUsed),
            'marker' => null,
            'note' => $overspending ? 'Spending is ahead of actual progress.' : 'Spending is in line with progress.',
        ],
        [
            'label' => 'Workforce (available / required)',
            'value' => (string) $available,
            'sub' => '/ ' . $required,
            'valueClass' => $understaffed ? 'text-red-600' : 'text-emerald-600',
            'bar' => $understaffed ? 'bg-red-500' : 'bg-emerald-500',
            'width' => $required > 0 ? $pct(round(($available / $required) * 100)) : 100,
            'marker' => null,
            'note' => null,
        ],
        [
            'label' => 'Equipment Availability',
            'value' => $fmt($equipment) . '%',
            'sub' => null,
            'valueClass' => '',
            'bar' => $equipment < 70 ? 'bg-amber-500' : 'bg-blue-500',
            'width' => $pct($equipment),
            'marker' => null,
            'note' => null,
        ],
    ];

    $quickStats = [
        ['Delays Encountered', $assessment->delays_count, $assessment->delays_count > 0 ? 'text-amber-600' : ''],
        ['Weather Delay Days', $assessment->weather_delay_days, ''],
        [
            'Material Cost Variance',
            ($costVariance > 0 ? '+' : '') . $fmt($costVariance) . '%',
            $costVariance > 0 ? 'text-red-600' : ($costVariance < 0 ? 'text-emerald-600' : ''),
        ],
        ['Labor Cost Variance', $fmtVar($assessment->labor_cost_variance), ''],
        ['Equipment Cost Variance', $fmtVar($assessment->equipment_cost_variance), ''],
    ];

    $conditions = [
        'Design Changes' => $opt('design_changes', $assessment->design_changes),
        'Scope Changes' => $opt('scope_adjustments', $assessment->scope_adjustments),
        'Permit Issues' => $opt('permit_issues', $assessment->permit_issues),
        'Material Delivery' => $opt('material_delivery_status', $assessment->material_delivery_status),
        'Subcontractor' => $opt('subcontractor_performance', $assessment->subcontractor_performance),
        'Cash Flow' => $opt('cash_flow_status', $assessment->cash_flow_status),
    ];

    // Table 1 / Table 2 indicators rated on the form (empty for older assessments).
    $ratings = $assessment->factor_ratings ?? [];
    $ratedFactors = collect(config('risk.factors'))->filter(fn($f, $key) => isset($ratings[$key]));

    /* ---------------------------------------------------------------------
     | Disruption–cost correlation
     |---------------------------------------------------------------------*/
    $correlation = config('correlation');
    $disruptionCategories = config('risk.models.disruption.categories');
    $costCategories = config('risk.models.cost.categories');

    $getBand = function ($rho) use ($correlation) {
        foreach ($correlation['bands'] as $band) {
            if ($rho >= $band['min']) {
                return $band['label'];
            }
        }
        return 'Weak Positive';
    };

    $disruptionLevel = $assessment->disruption_level;
    $costLevel = $assessment->cost_overrun_level;
    $disruptionScore = (float) $assessment->disruption_risk;
    $costScore = (float) $assessment->cost_overrun_risk;

    $scoreDiff = abs($disruptionScore - $costScore);
    $avgScore = ($disruptionScore + $costScore) / 2;
    $similarity = 100 - ($scoreDiff / max($avgScore, 1)) * 100;

    // Rank levels by their position on the current Risk Levels scale (falls back to the classic names).
    $scaleLabels = array_column(\App\Models\RiskLevel::resolved(), 'label');
    $rank = function ($label) use ($scaleLabels) {
        $i = array_search($label, $scaleLabels, true);
        if ($i !== false) {
            return $i;
        }
        return ['Very Low' => 0, 'Low' => 1, 'Moderate' => 2, 'High' => 3, 'Very High' => 4][$label] ?? 2;
    };
    $levelGap = abs($rank($disruptionLevel) - $rank($costLevel));

    // Values are escaped; the result is marked safe so the <strong> tags render.
    $dl = '<strong>' . e($disruptionLevel) . '</strong>';
    $cl = '<strong>' . e($costLevel) . '</strong>';
    $ds = number_format($disruptionScore, 1);
    $cs = number_format($costScore, 1);

    if ($disruptionLevel === $costLevel) {
        $interpretation =
            $similarity >= 90
                ? "Both risks are classified as {$dl} with very similar scores (Disruption: {$ds}%, Cost: {$cs}%). This close alignment is consistent with the strong correlation observed in historical data."
                : "Both risks are classified as {$dl} (Disruption: {$ds}%, Cost: {$cs}%). While the levels match, the score difference suggests some project-specific factors at play.";
    } elseif ($levelGap >= 2) {
        $interpretation = "The levels show significant divergence: {$dl} disruption ({$ds}%) vs {$cl} cost overrun ({$cs}%). This is unusual given the typical correlation. Investigate project-specific factors that may explain this gap.";
    } else {
        $interpretation = "The levels differ: {$dl} disruption ({$ds}%) vs {$cl} cost overrun ({$cs}%). This is within normal variation. While the {$correlation['overall_rho']} correlation suggests a strong tendency, individual projects can vary. Review both risks independently.";
    }
    $interpretation = new \Illuminate\Support\HtmlString($interpretation);

    /* ---------------------------------------------------------------------
     | AI feedback
     |---------------------------------------------------------------------*/
    $ai = $assessment->ai_status === 'completed' ? $assessment->ai_feedback : null;
    $aiColumns = $ai
        ? [
            'Key Risk Drivers' => $ai['key_drivers'] ?? [],
            'Additional Actions' => $ai['additional_actions'] ?? [],
            'What to Monitor' => $ai['watch_items'] ?? [],
        ]
        : [];
@endphp

@section('content')
    <div class="flex w-full flex-col gap-space-md text-sm sm:gap-space-lg sm:text-base">

        {{-- Header --}}
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Projects', 'url' => route('projects.active')],
                ['label' => $assessment->project_name, 'url' => route('projects.show', $assessment->project_id)],
                ['label' => 'Assessment Result'],
            ]" />

            <x-page-title :title="$assessment->project_name" back="true"
                subtitle="Risk assessment result and recommended mitigation actions." />
        </div>

        {{-- Score cards --}}
        <div class="grid grid-cols-1 gap-space-sm sm:grid-cols-2 sm:gap-space-md">
            @foreach ($scores as $s)
                @php $style = $levelStyle($s['level']); @endphp
                <div class="{{ $card }} {{ $cardPad }} flex flex-col gap-2 sm:gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-xs font-semibold sm:text-sm">{{ $s['title'] }}</h3>
                        <span
                            class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-semibold sm:px-2.5 sm:text-xs {{ $style['badge'] }}">
                            {{ $s['level'] }}
                        </span>
                    </div>

                    <p class="text-3xl font-bold sm:text-4xl">{{ number_format($s['score'], 1) }}%</p>

                    <div class="h-2 w-full overflow-hidden rounded-full bg-surface-container">
                        <div class="h-full rounded-full {{ $style['bar'] }}" style="width: {{ $pct($s['score']) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Regression model details --}}
        @if ($regressionScores->isNotEmpty())
            <section class="{{ $card }} {{ $cardPad }} flex flex-col gap-space-md">
                <x-ui.panel-title title="Regression Model Details"
                    subtitle="Statistical information used in the assessment scoring model."
                    icon="fa-solid fa-chart-line" />

                <div class="flex flex-col gap-3 sm:gap-4">
                    @foreach ($regressionScores as $s)
                        @php $reg = $s['regression']; @endphp
                        <div
                            class="flex flex-col gap-3 rounded-[20px] border border-border/60 bg-surface-container/30 p-3 sm:gap-4 sm:p-4">
                            <h4 class="text-xs font-semibold sm:text-sm">{{ $s['title'] }}</h4>

                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-3">
                                @foreach (['Y Value' => $reg['y'], 'Intercept' => $reg['intercept'], 'R² (Variance Explained)' => $reg['r_squared']] as $label => $value)
                                    @continue($value === null)
                                    <div class="rounded-xl bg-surface-container/50 p-3">
                                        <p class="text-[11px] text-muted sm:text-xs">{{ $label }}</p>
                                        <p class="mt-1 font-mono text-xs font-semibold sm:text-sm">
                                            {{ number_format($value, 4) }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-t border-border/60 pt-3 sm:pt-4">
                                <p class="mb-2 text-[11px] font-semibold text-muted sm:mb-3 sm:text-xs">
                                    Domain Means &amp; Coefficients
                                </p>

                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                    @foreach ($reg['coefficients'] as $domain => $coef)
                                        @php $mean = $reg['domain_means'][$domain] ?? null; @endphp
                                        <div
                                            class="flex items-center justify-between gap-3 rounded-lg bg-surface-container/50 px-3 py-2">
                                            <span class="min-w-0 break-words text-[11px] capitalize text-muted sm:text-xs">
                                                {{ str_replace('_', ' ', ucfirst($domain)) }}
                                            </span>
                                            <span
                                                class="shrink-0 whitespace-nowrap font-mono text-[11px] font-semibold sm:text-xs">
                                                {{ $mean !== null ? number_format($mean, 2) : 'N/A' }} ×
                                                {{ number_format($coef, 4) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Disruption-cost correlation --}}
        <section class="{{ $card }} {{ $cardPad }} flex flex-col gap-space-md md:p-space-xl">
            <x-ui.panel-title title="Disruption-Cost Relationship"
                subtitle="Correlation analysis based on historical Laguna Province construction projects"
                icon="fa-solid fa-chart-line" />

            <div class="flex flex-col gap-3 sm:gap-4">
                <div class="rounded-[20px] border border-border/60 bg-surface-container/30 p-3 sm:p-4">
                    <p class="text-xs sm:text-sm">
                        <strong>Historical Pattern:</strong> Analysis of 390 Laguna Province construction projects shows
                        a correlation of
                        <span class="font-mono font-semibold">{{ $correlation['overall_rho'] }}</span>
                        ({{ $getBand($correlation['overall_rho']) }}) between disruption and cost overrun risks.
                        <span class="text-muted">This means projects with high disruption risk <em>tend to</em> also have
                            high cost overrun risk, but individual projects can vary.</span>
                    </p>
                </div>

                <div class="rounded-[20px] border border-border/60 bg-surface-container/30 p-3 sm:p-4">
                    <p class="text-xs sm:text-sm"><strong>Your Project:</strong> {{ $interpretation }}</p>
                </div>

                <div>
                    <p class="mb-2 text-[11px] font-semibold text-muted sm:text-xs">Domain-Level Correlations</p>
                    <div class="overflow-x-auto rounded-[10px] border border-border/60">
                        <table class="w-full min-w-[420px] text-[10px] sm:text-xs">
                            <thead>
                                <tr class="border-b border-border/60">
                                    <th class="p-1.5 text-left font-semibold sm:p-2">Disruption ↓ / Cost →</th>
                                    @foreach ($costCategories as $cat)
                                        <th class="p-1.5 text-center font-semibold sm:p-2">{{ $cat['label'] }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($disruptionCategories as $dKey => $dCat)
                                    <tr class="border-b border-border/60 last:border-b-0">
                                        <td class="p-1.5 font-semibold sm:p-2">{{ $dCat['label'] }}</td>
                                        @foreach ($costCategories as $cKey => $cCat)
                                            @php
                                                $rho = $correlation['matrix'][$dKey][$cKey] ?? null;
                                                $bgClass = match (true) {
                                                    $rho === null => '',
                                                    $rho >= 0.7 => 'bg-emerald-100',
                                                    $rho >= 0.4 => 'bg-amber-100',
                                                    default => 'bg-gray-100',
                                                };
                                            @endphp
                                            <td class="p-1.5 text-center sm:p-2 {{ $bgClass }}">
                                                @if ($rho !== null)
                                                    <div class="font-mono font-semibold">{{ number_format($rho, 2) }}</div>
                                                    <div class="text-[9px] text-muted sm:text-[10px]">{{ $getBand($rho) }}
                                                    </div>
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
            </div>
        </section>

        {{-- Recommendations --}}
        <section class="{{ $card }} {{ $cardPad }} flex flex-col gap-space-md md:p-space-xl">
            <x-ui.panel-title title="Recommendations"
                subtitle="Prioritized by risk score. Only categories at Moderate risk or above are listed."
                icon="fa-solid fa-lightbulb" />

            @forelse ($assessment->recommendations as $rec)
                @php
                    // New assessments store a list; older ones only have a single 'action' text.
                    $actions = array_values($rec['actions'] ?? array_filter([$rec['action'] ?? null]));
                @endphp
                <div class="flex flex-col gap-1 rounded-lg border border-border/60 p-3 sm:p-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="rounded-full px-2 py-0.5 text-[11px] font-semibold sm:px-2.5 sm:text-xs {{ $levelStyle($rec['level'])['badge'] }}">
                            {{ $rec['level'] }} · {{ number_format($rec['score'], 1) }}%
                        </span>
                        <span class="text-[11px] text-muted sm:text-xs">{{ $rec['type'] }}</span>
                    </div>

                    <h4 class="text-xs font-semibold sm:text-sm">{{ $rec['category'] }}</h4>

                    @if (count($actions) > 1)
                        <ul class="list-disc space-y-1 pl-4 text-xs text-muted sm:text-sm">
                            @foreach ($actions as $action)
                                <li>{{ $action }}</li>
                            @endforeach
                        </ul>
                    @elseif (count($actions) === 1)
                        <p class="text-xs text-muted sm:text-sm">{{ $actions[0] }}</p>
                    @else
                        <p class="text-xs text-muted sm:text-sm">No recommendation is configured for this category.</p>
                    @endif
                </div>
            @empty
                <p class="text-xs text-muted sm:text-sm">No category reached the mitigation threshold. Continue regular
                    monitoring.</p>
            @endforelse
        </section>

        {{-- AI feedback --}}
        @if ($ai)
            <section class="{{ $card }} {{ $cardPad }} flex flex-col gap-space-md md:p-space-xl">
                <x-ui.panel-title title="AI Feedback"
                    subtitle="Supplementary AI analysis. It explains the results above and does not change them."
                    icon="fa-solid fa-wand-magic-sparkles" />

                @if (!empty($ai['summary']))
                    <p class="text-xs sm:text-sm">{{ $ai['summary'] }}</p>
                @endif

                <div class="grid grid-cols-1 gap-space-sm sm:gap-space-md lg:grid-cols-3">
                    @foreach ($aiColumns as $heading => $items)
                        @continue(!count($items))
                        <div class="flex flex-col gap-2 rounded-lg border border-border/60 p-3 sm:p-4">
                            <h4 class="text-xs font-semibold sm:text-sm">{{ $heading }}</h4>
                            <ul class="list-disc space-y-1 pl-4 text-xs text-muted sm:text-sm">
                                @foreach ($items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                <p class="text-[11px] text-muted sm:text-xs">
                    AI-generated by {{ $assessment->ai_model }} on
                    {{ $assessment->ai_generated_at?->format('M d, Y h:i A') }}.
                    Verify before acting; the system recommendations above remain the basis of this assessment.
                </p>
            </section>
        @endif

        {{-- Category breakdowns --}}
        <div class="grid grid-cols-1 gap-space-sm sm:gap-space-md lg:grid-cols-2">
            @foreach ($breakdowns as $title => $categories)
                <section class="{{ $card }} {{ $cardPad }} flex flex-col gap-space-sm sm:gap-space-md">
                    <h3 class="text-xs font-semibold sm:text-sm">{{ $title }}</h3>

                    @foreach ($categories as $cat)
                        @php $noData = !empty($cat['no_data']); @endphp
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center justify-between gap-2 text-xs sm:text-sm">
                                <span class="min-w-0">{{ $cat['label'] }}</span>
                                @if ($noData)
                                    <span class="shrink-0 text-[11px] text-muted sm:text-xs">Not assessed</span>
                                @else
                                    <span class="shrink-0 font-semibold">
                                        {{ number_format($cat['score'], 1) }}% · {{ $cat['level'] }}
                                    </span>
                                @endif
                            </div>

                            @unless ($noData)
                                <div class="h-2 w-full overflow-hidden rounded-full bg-surface-container">
                                    <div class="h-full rounded-full {{ $levelStyle($cat['level'])['bar'] }}"
                                        style="width: {{ $pct($cat['score']) }}%"></div>
                                </div>
                            @endunless
                        </div>
                    @endforeach
                </section>
            @endforeach
        </div>

        {{-- Submitted information --}}
        <section class="{{ $card }} {{ $cardPad }} flex flex-col gap-space-md sm:gap-space-lg">
            <header class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-sm font-semibold sm:text-base">Submitted Information</h3>
                    <p class="text-[11px] text-muted sm:text-xs">Data provided for this risk assessment</p>
                </div>

                @if ($flags)
                    <div class="flex flex-wrap gap-2">
                        @foreach ($flags as [$text, $classes])
                            <span
                                class="rounded-full px-2.5 py-1 text-[11px] font-medium ring-1 sm:px-3 sm:text-xs {{ $classes }}">
                                {{ $text }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </header>

            {{-- Overview --}}
            <div class="flex flex-col gap-2 sm:gap-3">
                <h4 class="{{ $sectionTitle }}">Project Overview</h4>
                <dl class="grid grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-3 lg:grid-cols-4">
                    @foreach ($overview as $label => $value)
                        <div class="{{ $tile }}">
                            <dt class="text-[11px] text-muted sm:text-xs">{{ $label }}</dt>
                            <dd class="mt-0.5 truncate text-xs font-medium sm:text-sm" title="{{ $value }}">
                                {{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Schedule & budget --}}
            <div class="flex flex-col gap-2 sm:gap-3">
                <h4 class="{{ $sectionTitle }}">Schedule &amp; Budget</h4>
                <dl class="grid grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-3 lg:grid-cols-4">
                    @foreach ($schedule as $label => $value)
                        <div class="{{ $tile }}">
                            <dt class="text-[11px] text-muted sm:text-xs">{{ $label }}</dt>
                            <dd class="mt-0.5 break-words text-xs font-semibold tabular-nums sm:text-sm">
                                {{ $value }}
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Progress & resources --}}
            <div class="flex flex-col gap-2 sm:gap-3">
                <h4 class="{{ $sectionTitle }}">Progress &amp; Resources</h4>

                <div class="grid grid-cols-1 gap-3 sm:gap-4 lg:grid-cols-2">
                    @foreach ($meters as $m)
                        <div class="rounded-lg border border-border/60 p-3 sm:p-4">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="text-[11px] text-muted sm:text-xs">{{ $m['label'] }}</span>
                                <span
                                    class="shrink-0 text-xs font-semibold tabular-nums sm:text-sm {{ $m['valueClass'] }}">
                                    {{ $m['value'] }}
                                    @if ($m['sub'])
                                        <span class="font-normal text-muted">{{ $m['sub'] }}</span>
                                    @endif
                                </span>
                            </div>

                            <div class="relative mt-3 h-2 rounded-full bg-black/6">
                                <div class="absolute inset-y-0 left-0 rounded-full {{ $m['bar'] }}"
                                    style="width: {{ $m['width'] }}%"></div>
                                @if ($m['marker'] !== null)
                                    <div class="absolute -top-1 h-4 w-0.5 rounded bg-gray-800"
                                        style="left: {{ $m['marker'] }}%" title="{{ $m['markerTitle'] }}"></div>
                                @endif
                            </div>

                            @if ($m['note'])
                                <p class="mt-2 text-[10px] text-muted sm:text-[11px]">{{ $m['note'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <dl class="grid grid-cols-1 gap-2 min-[420px]:grid-cols-2 sm:gap-3 lg:grid-cols-3">
                    @foreach ($quickStats as [$label, $value, $class])
                        <div class="{{ $tile }}">
                            <dt class="text-[11px] text-muted sm:text-xs">{{ $label }}</dt>
                            <dd class="mt-0.5 text-base font-semibold tabular-nums sm:text-lg {{ $class }}">
                                {{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Conditions --}}
            <div class="flex flex-col gap-2 sm:gap-3">
                <h4 class="{{ $sectionTitle }}">Project Conditions</h4>
                <dl class="grid grid-cols-1 gap-x-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($conditions as $label => $value)
                        <div
                            class="flex items-center justify-between gap-3 border-b border-border/50 py-2 text-xs sm:py-2.5 sm:text-sm">
                            <dt class="min-w-0 text-muted">{{ $label }}</dt>
                            <dd
                                class="shrink-0 rounded-full bg-black/5 px-2 py-0.5 text-[11px] font-medium sm:px-2.5 sm:text-xs">
                                {{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Risk factor ratings (collapsed by default) --}}
            @if ($ratedFactors->isNotEmpty())
                <details class="group rounded-[20px] border border-border/60">
                    <summary
                        class="flex cursor-pointer list-none items-center justify-between gap-3 rounded-[20px] px-3 py-2.5 hover:bg-black/3 sm:px-4 sm:py-3 [&::-webkit-details-marker]:hidden">
                        <span class="flex flex-wrap items-center gap-2">
                            <span class="{{ $sectionTitle }}">Risk Factor Ratings</span>
                            <span
                                class="rounded-full bg-black/5 px-2 py-0.5 text-[10px] font-medium text-muted sm:text-[11px]">
                                {{ $ratedFactors->count() }} rated
                            </span>
                        </span>
                        <i
                            class="fa-solid fa-chevron-down text-xs text-muted transition-transform duration-200 group-open:rotate-180"></i>
                    </summary>

                    <dl
                        class="grid grid-cols-1 gap-x-6 border-t border-border/60 px-3 pb-1 sm:grid-cols-2 sm:px-4 lg:grid-cols-3">
                        @foreach ($ratedFactors as $key => $factor)
                            <div
                                class="flex items-center justify-between gap-3 border-b border-border/50 py-2 text-xs sm:py-2.5 sm:text-sm">
                                <dt class="min-w-0 text-muted">{{ $factor['label'] }}</dt>
                                <dd
                                    class="shrink-0 rounded-full bg-black/5 px-2 py-0.5 text-[11px] font-medium sm:px-2.5 sm:text-xs">
                                    {{ config("risk.scales.{$factor['scale']}.{$ratings[$key]}") }}
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </details>
            @endif
        </section>

        {{-- Project outcome (close-out): actual results, used later to validate prediction accuracy --}}
        <section class="{{ $card }} {{ $cardPad }} flex flex-col gap-space-sm sm:gap-space-md">
            <div>
                <h3 class="text-sm font-semibold sm:text-base">Project Outcome</h3>
                <p class="text-[11px] text-muted sm:text-xs">Record what actually happened once the project is finished.
                </p>
            </div>

            @if ($assessment->isClosed())
                <dl class="grid grid-cols-1 gap-2 min-[420px]:grid-cols-2 sm:grid-cols-3 sm:gap-3">
                    <div class="{{ $tile }}">
                        <dt class="text-[11px] text-muted sm:text-xs">Actual Delay (days)</dt>
                        <dd class="mt-0.5 text-base font-semibold tabular-nums sm:text-lg">
                            {{ $assessment->actual_delay_days }}</dd>
                    </div>
                    <div class="{{ $tile }}">
                        <dt class="text-[11px] text-muted sm:text-xs">Actual Cost Overrun</dt>
                        <dd class="mt-0.5 text-base font-semibold tabular-nums sm:text-lg">
                            {{ $fmtVar($assessment->actual_cost_overrun_percent) }}</dd>
                    </div>
                    <div class="{{ $tile }}">
                        <dt class="text-[11px] text-muted sm:text-xs">Recorded On</dt>
                        <dd class="mt-0.5 text-xs font-semibold sm:text-sm">
                            {{ $assessment->closed_at->format('M d, Y') }}</dd>
                    </div>
                </dl>
            @else
                <form method="POST" action="{{ route('risk-assessment.close-out', $assessment->id) }}"
                    class="flex flex-col gap-space-sm sm:gap-space-md">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 gap-space-sm sm:grid-cols-2 sm:gap-space-md">
                        <x-form.input name="actual_delay_days" type="number" min="0" label="Actual Delay (days)"
                            required placeholder="e.g. 14" />

                        <x-form.input name="actual_cost_overrun_percent" type="number" step="0.01"
                            label="Actual Cost Overrun (%)" required
                            hint="Final cost vs. approved budget. Use a negative value if under budget."
                            placeholder="e.g. 6.5" />
                    </div>

                    <div class="flex sm:justify-end">
                        <x-ui.button-blue class="w-full sm:w-auto" icon="fa-solid fa-flag-checkered" text="Save Outcome"
                            loading-text="Saving..." />
                    </div>
                </form>
            @endif
        </section>
    </div>
@endsection
