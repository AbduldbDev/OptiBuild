@extends('Layout.app')

@section('content')
    @php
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
        $dots = [
            'emerald' => 'bg-emerald-500',
            'lime' => 'bg-lime-500',
            'amber' => 'bg-amber-500',
            'orange' => 'bg-orange-500',
            'red' => 'bg-red-500',
            'sky' => 'bg-sky-500',
            'gray' => 'bg-gray-400',
        ];
        $dotFor = fn($label) => $dots[$riskColors[$label] ?? ($classic[$label] ?? 'gray')] ?? $dots['gray'];

        $pill =
            'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full whitespace-nowrap font-caption text-caption font-semibold';

        $statusColor = fn($label) => match (strtolower($label)) {
            'active' => 'emerald',
            'archived' => 'amber',
            'deleted' => 'red',
            default => 'gray',
        };

    @endphp
    <div class="flex flex-col w-full gap-space-lg">
        <!-- 1. Top Header Area -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-2">
                    <span class="font-overline text-overline uppercase tracking-widest text-text-muted">Civil Engineering
                        Oversight
                        Portal</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-border"></span>

                </div>
                <h1 class="font-headline-lg text-headline-lg text-primary-container tracking-tight font-bold">
                    @auth
                        @php
                            $user = Auth::user();

                            $honorific = match ($user->designation) {
                                'Civil Engineer', 'Site / QA Engineer' => 'Engr.',
                                'Municipal Planning Officer' => 'Hon.',
                                'Project Manager' => 'PM',
                                default => match ($user->functional_role) {
                                    'Municipal Engineering Office (LGU)' => 'Hon.',
                                    'Technical Evaluator / Auditor' => 'Evaluator',
                                    default => 'Mr.',
                                },
                            };
                        @endphp
                    @endauth
                    Welcome, {{ $honorific ? $honorific . ' ' : '' }}{{ $user->name }}
                </h1>
                <p class="font-body-lg text-body-lg text-text-secondary">
                    Your projects, risk assessments, and
                    recommendations at a glance.
                </p>
            </div>
        </div>


        <div
            class="relative overflow-hidden bg-surface rounded-[20px] p-space-lg md:p-space-xl shadow-[0_4px_24px_rgba(23,69,121,0.06)] flex flex-col md:flex-row items-start md:items-center justify-between gap-space-lg">
            <div class="absolute -right-12 -top-12 w-64 h-64 bg-primary-tint/50 rounded-full blur-3xl pointer-events-none">
            </div>

            <div class="flex flex-col max-w-2xl z-10">
                <div class="inline-flex items-center gap-1.5 mb-1.5 text-primary-light font-overline text-[11px] uppercase">
                    <span class="material-symbols-outlined text-[16px]">verified</span>
                    <span>Standard Operating Procedures 1 &amp; 2 Active</span>
                </div>
                <h2 class="font-headline-md text-[20px] leading-tight text-text-primary tracking-tight font-bold mb-0.5">
                    Ready to assess a project?
                </h2>
                <p class="font-body-md text-[13px] leading-snug text-text-secondary">
                    Enter project conditions and evaluate disruption &amp; cost overrun risk levels in minutes with
                    calibrated Laguna engineering indices.
                </p>
            </div>

            <div class="flex items-center gap-space-sm z-10 shrink-0 w-full sm:w-auto">
                <a href="{{ route('projects.create') }}"
                    class="group flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-primary-container via-primary-light to-primary-container text-on-primary font-label-md text-[13px] shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-[0.99] transition-all w-full sm:w-auto"
                    type="button">
                    <span
                        class="material-symbols-outlined text-[18px] transition-transform group-hover:rotate-90">add_circle</span>
                    <span>Start new assessment</span>
                </a>
            </div>
        </div>


        <div class="flex flex-col gap-space-md">
            <div class="flex items-center justify-between">
                <div class="flex flex-col">
                    <h2 class="font-headline-md text-headline-md text-text-primary font-bold">
                        Recent Project Assessments
                    </h2>
                    <span class="font-caption text-caption text-text-muted">Calibrated under Laguna Province risk
                        weights</span>
                </div>
                <a class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container hover:bg-surface-container-high text-primary-container font-label-md text-label-md font-semibold transition-colors"
                    href="{{ route('projects.active') }}">
                    <span>View all projects</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            <div class="bg-surface rounded-[20px] shadow-[0_4px_20px_rgba(23,69,121,0.06)] overflow-hidden">
                <!-- Desktop Table View -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-surface-container-low text-text-muted font-overline text-overline uppercase tracking-wider">
                                <th class="py-4 px-6">
                                    Project &amp; Location
                                </th>
                                <th class="py-4 px-4">Type</th>
                                <th class="py-4 px-4">
                                    Disruption Risk
                                </th>
                                <th class="py-4 px-4">
                                    Cost Overrun Risk
                                </th>
                                <th class="py-4 px-4">
                                    Overall Risk
                                </th>
                                <th class="py-4 px-4">
                                    Last Assessed
                                </th>
                                <th class="py-4 px-6 text-right">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/60 font-body-md text-body-md ">

                            <x-table-skeleton :columns="7" :rows="5" />

                            @forelse($items as $item)
                                @php
                                    $created = $item->created_at ? \Carbon\Carbon::parse($item->created_at) : null;
                                @endphp
                                <tr class="hover:bg-bg-app transition-colors group">
                                    <td class="py-4 px-6">
                                        <div class="flex flex-col">
                                            <span
                                                class="font-label-md text-label-md text-text-primary font-bold group-hover:text-primary-light transition-colors">
                                                {{ $item->project_name }}
                                            </span>
                                            <span
                                                class="font-caption text-caption text-text-muted flex items-center gap-1 mt-0.5">
                                                <span
                                                    class="font-caption text-caption text-text-muted mt-0.5 flex items-center -ml-1">
                                                    <span class="material-symbols-outlined !text-[16px]">
                                                        pin_drop
                                                    </span>

                                                    {{ $item->project_location ?: 'Location not specified' }}
                                                </span>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="px-3 py-1 rounded-full bg-primary-tint text-primary-container font-caption text-caption font-semibold">
                                            {{ Str::title(str_replace('_', ' ', $item->project_type)) }}
                                        </span>
                                    </td>

                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="font-bold text-text-primary">{{ number_format($item->disruption_risk, 1) }}%</span>
                                            <span class="{{ $pill }} {{ $badgeFor($item->disruption_level) }}">
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full {{ $dotFor($item->disruption_level) }}"></span>
                                                {{ $item->disruption_level }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="font-bold text-text-primary">{{ number_format($item->cost_overrun_risk, 1) }}%</span>
                                            <span class="{{ $pill }} {{ $badgeFor($item->cost_overrun_level) }}">
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full {{ $dotFor($item->cost_overrun_level) }}"></span>
                                                {{ $item->cost_overrun_level }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="{{ $pill }} {{ $badgeFor($item->overall_level) }}">
                                            <span
                                                class="w-1.5 h-1.5 rounded-full {{ $dotFor($item->overall_level) }}"></span>
                                            {{ $item->overall_level }} · {{ number_format($item->overall_risk, 1) }}%
                                        </span>
                                    </td>

                                    <td class="py-4 px-4 font-caption text-caption text-text-muted">
                                        <div class="flex flex-col gap-0.5">
                                            <span class="font-caption text-caption text-text-primary">
                                                {{ $created?->format('M d, Y') ?? '—' }}
                                            </span>

                                            @if ($created)
                                                <span class="font-caption text-caption text-text-muted">
                                                    {{ $created->format('h:i A') }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <a class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-surface hover:bg-primary-tint text-primary-light font-label-md text-label-md font-semibold transition-colors shadow-sm"
                                            href="{{ route('risk-assessment.show', $item->id) }}">
                                            <span>View Results</span>
                                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-0">
                                        <div
                                            class="min-h-[30vh] flex flex-col items-center justify-center gap-space-sm px-space-lg py-space-xl text-center">
                                            <div
                                                class="relative flex items-center justify-center w-16 h-16 rounded-full bg-primary-tint/60">
                                                <span
                                                    class="material-symbols-outlined text-[32px] text-primary-light">assignment_add</span>
                                            </div>

                                            <div class="flex flex-col gap-1 max-w-sm">
                                                <h3
                                                    class="font-headline-md text-[16px] leading-tight font-bold text-text-primary">
                                                    No assessments yet
                                                </h3>
                                                <p class="font-body-md text-[13px] leading-snug text-text-muted">
                                                    Recent project assessments will show up here once you create one.
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
