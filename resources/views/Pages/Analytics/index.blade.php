@extends('Layout.app')

@section('content')
    @php
        $isAdmin = $scope === 'admin';

        // Risk badges (same pattern as the dashboard, colors from RiskLevel::colorMap()).
        $riskColors = \App\Models\RiskLevel::colorMap();
        $badge = [
            'emerald' => 'bg-emerald-100 text-emerald-700',
            'lime' => 'bg-lime-100 text-lime-700',
            'amber' => 'bg-amber-100 text-amber-700',
            'orange' => 'bg-orange-100 text-orange-700',
            'red' => 'bg-red-100 text-red-700',
            'sky' => 'bg-sky-100 text-sky-700',
            'gray' => 'bg-gray-100 text-gray-700',
        ];
        $classic = [
            'Very Low' => 'emerald',
            'Low' => 'lime',
            'Moderate' => 'amber',
            'High' => 'orange',
            'Very High' => 'red',
        ];
        $badgeFor = fn($label) => $badge[$riskColors[$label] ?? ($classic[$label] ?? 'gray')] ?? $badge['gray'];
        $pill =
            'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full whitespace-nowrap font-caption text-caption font-semibold';

        $statCard = function (string $label, string $value, string $subtitle, string $icon) {
            echo <<<HTML
            <div class="bg-surface rounded-[20px] p-space-md sm:p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] flex flex-col gap-1 min-w-0">
                <div class="flex items-center gap-2 mb-1 min-w-0">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-primary-tint text-primary-light">
                        <span class="material-symbols-outlined text-[18px]">{$icon}</span>
                    </div>
                    <span class="font-overline text-overline uppercase tracking-wider text-text-muted truncate" title="{$label}">{$label}</span>
                </div>
                <span class="font-stat-number text-stat-number-mobile md:text-stat-number text-text-primary font-bold leading-none truncate" title="{$value}">{$value}</span>
                <span class="font-caption text-caption text-text-muted mt-1 line-clamp-2">{$subtitle}</span>
            </div>
            HTML;
        };

        $rangeOptions = [
            '' => 'All time',
            'today' => 'Today',
            '7d' => 'Last 7 days',
            '30d' => 'Last 30 days',
            '3m' => 'Last 3 months',
            '6m' => 'Last 6 months',
            'year' => 'This year',
            'custom' => 'Custom range',
        ];

        $levelOptions = collect($options['levels'])->combine($options['levels'])->all();
        $isCustom = request('range') === 'custom';
        $periodText = $period['label'];
    @endphp

    <div class="flex flex-col w-full gap-space-lg">
        <x-page-title title="Analytics"
            subtitle="{{ $isAdmin ? 'System-wide insights into risk assessments, projects and users.' : 'Insights into your projects and risk assessments.' }}" />

        {{-- FILTERS --}}
        <form method="GET" action="{{ route('analytics.index') }}" data-analytics-filters
            class="bg-surface rounded-[20px] p-space-md sm:p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-space-md items-end">
            <x-form.select name="range" label="Period" :options="$rangeOptions" :value="request('range')" data-range-select />

            <div data-custom-date @unless ($isCustom) hidden @endunless>
                <x-form.input type="date" name="start_date" label="From" :value="request('start_date')" />
            </div>

            <div data-custom-date @unless ($isCustom) hidden @endunless>
                <x-form.input type="date" name="end_date" label="To" :value="request('end_date')" />
            </div>

            <x-form.select name="project_type" label="Project type" placeholder="All types" :options="$options['types']"
                :value="request('project_type')" />

            <x-form.select name="risk_level" label="Risk level" placeholder="All levels" :options="$levelOptions"
                :value="request('risk_level')" />

            <x-form.select name="location" label="Location" placeholder="All municipalities" :options="collect($options['locations'])->combine($options['locations'])->all()"
                :value="request('location')" />

            <div class="flex flex-col sm:flex-row sm:items-center gap-space-sm sm:col-span-2 lg:col-span-2 xl:col-span-1">
                <button type="submit"
                    class="cursor-pointer h-10 px-space-lg inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-full bg-linear-to-r from-primary to-primary-light text-on-primary text-[13px] shadow-md transition-all hover:from-primary-dark hover:to-primary">
                    <span class="material-symbols-outlined text-[18px]">filter_alt</span>
                    <span>Apply</span>
                </button>

                <a href="{{ route('analytics.index') }}" title="Reset filters"
                    class="h-10 px-space-lg inline-flex w-full sm:w-auto items-center justify-center rounded-full bg-surface-container hover:bg-surface-container-high text-primary-container font-label-md text-[13px] font-semibold transition-colors">
                    Reset
                </a>
            </div>
        </form>

        @if ($empty)
            {{-- EMPTY STATE: no assessments in scope for the selected filters --}}
            <div
                class="bg-surface rounded-[20px] shadow-[0_4px_24px_rgba(23,69,121,0.06)] min-h-[40vh] flex flex-col items-center justify-center gap-space-sm px-space-lg py-space-xl text-center">
                <div class="relative flex items-center justify-center w-16 h-16 rounded-full bg-primary-tint/60">
                    <span class="material-symbols-outlined text-[32px] text-primary-light">query_stats</span>
                </div>

                <div class="flex flex-col gap-1 max-w-md">
                    <h3 class="font-headline-md text-[16px] leading-tight font-bold text-text-primary">
                        No analytics to show yet
                    </h3>
                    <p class="font-body-md text-[13px] leading-snug text-text-muted">
                        @if ($isAdmin)
                            No risk assessments match the selected filters. Widen the period or clear the filters to
                            see system-wide analytics.
                        @else
                            No risk assessments of yours match the selected filters. Run an assessment or widen the
                            period to see your analytics.
                        @endif
                    </p>
                </div>

                <a href="{{ route('analytics.index') }}"
                    class="mt-2 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container hover:bg-surface-container-high text-primary-container font-label-md text-label-md font-semibold transition-colors">
                    <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                    <span>Clear filters</span>
                </a>
            </div>
        @else
            {{-- OVERVIEW STAT CARDS --}}
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-space-md">
                @if ($isAdmin)
                    {!! $statCard('Registered Users', number_format($stats['users']), 'All time', 'group') !!}
                    {!! $statCard('Projects Assessed', number_format($stats['projects']), $periodText, 'folder_open') !!}
                    {!! $statCard('Risk Assessments', number_format($stats['all_time']), 'All time', 'assignment') !!}
                    {!! $statCard('Assessments in Period', number_format($stats['assessments']), $periodText, 'event_available') !!}
                    {!! $statCard(
                        'Projects w/ Disruption Risks',
                        number_format($stats['disruption_projects']),
                        implode(' & ', $elevatedLabels) . ' disruption · ' . $periodText,
                        'running_with_errors',
                    ) !!}
                    {!! $statCard(
                        'Projects w/ Cost Overrun Risks',
                        number_format($stats['cost_projects']),
                        implode(' & ', $elevatedLabels) . ' cost overrun · ' . $periodText,
                        'payments',
                    ) !!}
                    {!! $statCard(
                        'High & Critical Assessments',
                        number_format($stats['elevated']),
                        implode(' & ', $elevatedLabels) . ' overall · ' . $periodText,
                        'warning',
                    ) !!}
                    {!! $statCard(
                        'Average Overall Risk',
                        $stats['avg_overall'] === null ? '—' : number_format($stats['avg_overall'], 1) . '%',
                        $periodText,
                        'speed',
                    ) !!}
                @else
                    {!! $statCard('Projects Assessed', number_format($stats['projects']), $periodText, 'folder_open') !!}
                    {!! $statCard(
                        'Risk Assessments',
                        number_format($stats['assessments']),
                        $stats['last_at'] ? 'Last: ' . $stats['last_at'] : $periodText,
                        'assignment',
                    ) !!}
                    {!! $statCard(
                        'Avg Disruption Risk',
                        $stats['avg_disruption'] === null ? '—' : number_format($stats['avg_disruption'], 1) . '%',
                        $periodText,
                        'running_with_errors',
                    ) !!}
                    {!! $statCard(
                        'Avg Cost Overrun Risk',
                        $stats['avg_cost'] === null ? '—' : number_format($stats['avg_cost'], 1) . '%',
                        $periodText,
                        'payments',
                    ) !!}
                    {!! $statCard(
                        'Avg Overall Risk',
                        $stats['avg_overall'] === null ? '—' : number_format($stats['avg_overall'], 1) . '%',
                        $periodText,
                        'speed',
                    ) !!}
                    {!! $statCard(
                        'High & Critical Assessments',
                        number_format($stats['elevated']),
                        implode(' & ', $elevatedLabels) . ' overall · ' . $periodText,
                        'warning',
                    ) !!}
                @endif
            </div>

            {{-- RISK DISTRIBUTION --}}
            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Risk Distribution"
                    subtitle="How the {{ number_format($stats['assessments']) }} assessment(s) in the selected period classify by configured risk level."
                    icon="fa-solid fa-chart-pie" />

                <div class="grid gap-space-md md:grid-cols-2 xl:grid-cols-3">
                    <x-analytics.chart-card id="overall-distribution" class="donut" title="Overall Risk"
                        :subtitle="$periodText" />
                    <x-analytics.chart-card id="disruption-distribution" class="donut" title="Disruption Risk"
                        :subtitle="$periodText" />
                    <x-analytics.chart-card id="cost-distribution" class="donut" title="Cost Overrun Risk"
                        :subtitle="$periodText" />
                </div>
            </section>

            {{-- TRENDS --}}
            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Assessment Trends"
                    subtitle="Monthly activity and average risk scores. Months without assessments are left empty."
                    icon="fa-solid fa-chart-line" />

                <div class="grid gap-space-md md:grid-cols-2">
                    <x-analytics.chart-card id="activity" title="Monthly Assessment Activity" :subtitle="$periodText" />
                    <x-analytics.chart-card id="trend-scores" title="Average Risk Scores Over Time"
                        subtitle="Disruption vs cost overrun vs overall" />
                </div>
            </section>

            {{-- RISK FACTORS --}}
            @if (isset($charts['disruption-factors']) || isset($charts['cost-factors']))
                <section class="flex flex-col gap-space-md">
                    <x-ui.panel-title title="Risk Factor Insights"
                        subtitle="Average contribution of the rated form factors (1–5 scale, normalized to the model's 0–100 scale). Top 8 shown."
                        icon="fa-solid fa-list-check" />

                    <div class="grid gap-space-md md:grid-cols-2">
                        <x-analytics.chart-card id="disruption-factors" title="Disruption Factors"
                            subtitle="By average contribution" />
                        <x-analytics.chart-card id="cost-factors" title="Cost Overrun Factors"
                            subtitle="By average contribution" />
                    </div>
                </section>
            @endif

            {{-- PROJECT, LOCATION & USER INSIGHTS --}}
            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="{{ $isAdmin ? 'Projects, Locations & Users' : 'Projects And Locations' }}"
                    subtitle="Projects use their latest assessment in the selected period only."
                    icon="fa-solid fa-folder-tree" />

                <div class="grid gap-space-md lg:grid-cols-2">
                    <x-analytics.chart-card id="top-projects" title="Projects by Overall Risk"
                        subtitle="Highest risk first (latest assessment per project)" height="300px" />
                    <x-analytics.chart-card id="by-type" title="Assessments by Project Type" :subtitle="$periodText" />
                    <x-analytics.chart-card id="by-location" title="Assessments by Location" :subtitle="$periodText . ' · Top 8 municipalities'" />
                    @if ($isAdmin)
                        <x-analytics.chart-card id="by-users" title="Assessments by User"
                            subtitle="Most active assessors" />
                    @endif
                </div>
            </section>

            {{-- RECENT ASSESSMENTS --}}
            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Recent Assessments" subtitle="The latest assessments in the selected period."
                    icon="fa-solid fa-clock-rotate-left" />

                @php
                    $columns = [
                        ['label' => 'Project', 'class' => 'px-6'],
                        ['label' => 'Type'],
                        ['label' => 'Disruption'],
                        ['label' => 'Cost Overrun'],
                        ['label' => 'Overall'],
                        ['label' => 'Assessed On'],
                        [
                            'label' => 'Action',
                            'class' => 'px-6',
                            'align' => 'right',
                            'sortable' => false,
                            'searchable' => false,
                        ],
                    ];

                    if ($isAdmin) {
                        array_splice($columns, 5, 0, [['label' => 'Assessed By', 'sortable' => false]]);
                    }
                @endphp

                <x-sortable-table :columns="$columns" :per-page="8" search-placeholder="Search assessments..."
                    empty="No assessment match your search.">
                    @foreach ($recent as $item)
                        <tr class="hover:bg-bg-app transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span
                                        class="font-label-md text-label-md text-text-primary font-bold group-hover:text-primary-light transition-colors">
                                        {{ $item->project_name }}
                                    </span>
                                    <span
                                        class="font-caption text-caption text-text-muted mt-0.5">{{ $item->project_location ?: 'Location not specified' }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <span
                                    class="px-3 py-1 rounded-full bg-primary-tint text-primary-container font-caption text-caption font-semibold">
                                    {{ Str::title(str_replace('_', ' ', $item->project_type)) }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="{{ $pill }} {{ $badgeFor($item->disruption_level) }}">
                                    {{ $item->disruption_level }} · {{ number_format($item->disruption_risk, 1) }}%
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="{{ $pill }} {{ $badgeFor($item->cost_overrun_level) }}">
                                    {{ $item->cost_overrun_level }} · {{ number_format($item->cost_overrun_risk, 1) }}%
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="{{ $pill }} {{ $badgeFor($item->overall_level) }}">
                                    {{ $item->overall_level }} · {{ number_format($item->overall_risk, 1) }}%
                                </span>
                            </td>
                            @if ($isAdmin)
                                <td class="py-4 px-4 font-caption text-caption text-text-secondary">
                                    {{ $item->user?->name ?? '—' }}
                                </td>
                            @endif
                            <td class="py-4 px-4 font-caption text-caption text-text-muted">
                                {{ optional($item->assessment_date ?? $item->created_at)->format('M d, Y') ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-surface hover:bg-primary-tint text-primary-light font-label-md text-label-md font-semibold transition-colors shadow-sm"
                                    href="{{ route('risk-assessment.show', $item->id) }}">
                                    <span>View Results</span>
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </x-sortable-table>
            </section>
        @endif


        <script id="analytics-payload" type="application/json"
            >{!! json_encode(['charts' => $charts], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>

        @once
            <script src="{{ asset('vendor/apexcharts.min.js') }}"></script>
            <script src="{{ asset('js/analytics/main.js') }}"></script>
        @endonce
    </div>
@endsection
