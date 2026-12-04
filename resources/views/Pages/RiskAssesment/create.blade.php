@extends('Layout.app')

@section('content')
    @php
        $start = $project->start_date;
        $end = $project->target_completion_date;
        $totalDays = max($start->diffInDays($end), 1);
        $elapsedDays = min(max($start->diffInDays(now(), false), 0), $totalDays);
        $progress = round(($elapsedDays / $totalDays) * 100);
        $daysLeft = (int) now()
            ->startOfDay()
            ->diffInDays($end->copy()->startOfDay(), false);

        $levelStyles = [
            'low' => ['badge' => 'bg-emerald-50 text-emerald-700', 'bar' => 'bg-emerald-500'],
            'medium' => ['badge' => 'bg-amber-50 text-amber-700', 'bar' => 'bg-amber-500'],
            'high' => ['badge' => 'bg-orange-50 text-orange-700', 'bar' => 'bg-orange-500'],
            'critical' => ['badge' => 'bg-red-50 text-red-700', 'bar' => 'bg-red-500'],
        ];
        $level = $previous
            ? $levelStyles[strtolower($previous->overall_level)] ?? [
                    'badge' => 'bg-black/5 text-muted',
                    'bar' => 'bg-primary',
                ]
            : null;
        $risk = $previous ? min(max($previous->overall_risk, 0), 100) : 0;
    @endphp

    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Projects', 'url' => route('projects.active')],
                ['label' => $project->name, 'url' => route('projects.show', $project->id)],
                ['label' => 'New Assessment'],
            ]" />


            <x-page-title title="New Risk Assessment" back="true"
                subtitle="Enter the current status of {{ $project->name }}. The system computes the disruption and cost overrun risk and generates recommendations." />
        </div>


        <div class="grid grid-cols-1 items-stretch gap-space-md lg:grid-cols-3">

            {{-- Project overview --}}
            <section class="flex flex-col rounded-[20px] border border-border/60 bg-surface p-space-lg lg:col-span-2">
                <header class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-medium uppercase tracking-wide text-muted">Project</p>
                        <h3 class="truncate text-base font-semibold">{{ $project->name }}</h3>
                    </div>
                    <a href="{{ route('projects.edit', $project->id) }}"
                        class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-border px-2.5 py-1 text-xs font-medium transition hover:bg-black/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <i class="fa-solid fa-pen text-[10px] text-muted"></i> Edit
                    </a>
                </header>

                <dl class="mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2 pb-2">
                    @foreach ([['fa-location-dot', 'Location', $project->location], ['fa-helmet-safety', 'Contractor', $project->contractor], ['fa-calendar-day', 'Start', $start->format('M d, Y')], ['fa-flag-checkered', 'Target completion', $end->format('M d, Y')]] as [$icon, $label, $value])
                        <div class="flex items-center gap-3">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-black/5 text-muted">
                                <i class="fa-solid {{ $icon }} text-xs"></i>
                            </span>
                            <div class="min-w-0">
                                <dt class="text-xs text-muted">{{ $label }}</dt>
                                <dd class="truncate font-medium">{{ $value }}</dd>
                            </div>
                        </div>
                    @endforeach
                </dl>

                {{-- Timeline pinned to the bottom --}}
                <div class="mt-auto border-t border-border/60 pt-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium">Timeline · {{ $progress }}% elapsed</span>
                        <span class="{{ $daysLeft < 0 ? 'text-red-600' : 'text-muted' }}">
                            @if ($daysLeft < 0)
                                {{ abs($daysLeft) }} {{ Str::plural('day', abs($daysLeft)) }} overdue
                            @elseif ($daysLeft === 0)
                                Due today
                            @else
                                {{ $daysLeft }} {{ Str::plural('day', $daysLeft) }} left
                            @endif
                        </span>
                    </div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-black/5" role="progressbar" aria-valuemin="0"
                        aria-valuemax="100" aria-valuenow="{{ $progress }}" aria-label="Project timeline elapsed">
                        <div class="h-full rounded-full {{ $daysLeft < 0 ? 'bg-red-500' : 'bg-primary' }}"
                            style="width: {{ $progress }}%"></div>
                    </div>
                </div>
            </section>

            {{-- Previous assessment --}}
            <section class="flex flex-col rounded-[20px] border border-border/60 bg-surface p-space-lg">
                <header class="flex items-center justify-between gap-2">
                    <p class="text-xs font-medium uppercase tracking-wide text-muted">Previous assessment</p>
                    @if ($previous)
                        <span
                            class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $level['badge'] }}">
                            {{ $previous->overall_level }}
                        </span>
                    @endif
                </header>

                @if ($previous)
                    {{-- Score: takes the free space and centers itself --}}
                    <div class="flex flex-1 items-center py-4">
                        <p class="text-5xl font-bold leading-none tracking-tight">
                            {{ number_format($previous->overall_risk, 1) }}<span
                                class="ml-0.5 text-2xl font-semibold text-muted">%</span>
                        </p>
                    </div>

                    {{-- Meter + date pinned to the bottom, aligned with the timeline --}}
                    <div class="border-t border-border/60 pt-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="flex items-center gap-1.5 text-muted">
                                <i class="fa-regular fa-clock text-[10px]"></i>
                                As of {{ ($previous->assessment_date ?? $previous->created_at)->format('M d, Y') }}
                            </span>
                            <span class="font-medium">Overall risk</span>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-black/5" role="progressbar" aria-valuemin="0"
                            aria-valuemax="100" aria-valuenow="{{ round($risk) }}" aria-label="Overall risk">
                            <div class="h-full rounded-full {{ $level['bar'] }}" style="width: {{ $risk }}%">
                            </div>
                        </div>
                        <div class="mt-1 flex justify-between text-[10px] text-muted" aria-hidden="true">
                            <span>0</span><span>50</span><span>100</span>
                        </div>
                    </div>
                @else
                    {{-- Empty state fills the card --}}
                    <div
                        class="mt-3 flex flex-1 flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-border px-3 py-6 text-center">
                        <span class="flex size-9 items-center justify-center rounded-lg bg-black/5 text-muted">
                            <i class="fa-solid fa-clipboard-list text-sm"></i>
                        </span>
                        <p class="text-sm font-medium">No previous assessment</p>
                        <p class="text-xs text-muted">This is the first assessment for this project.</p>
                    </div>
                @endif
            </section>
        </div>

        <form method="POST" action="{{ route('risk-assessment.store', $project->id) }}"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b?.disabled) return false; if (b) { b.disabled = true; b.classList.add('cursor-not-allowed', 'opacity-70'); }"
            data-loading-form
            class="relative flex flex-col gap-space-xl overflow-hidden rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl">
            @csrf

            {{-- ASSESSMENT DATE --}}
            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Assessment Date" subtitle="The date the progress figures below are as of."
                    icon="fa-solid fa-calendar-day" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="assessment_date" type="date" label="Assessment Date"
                        min="{{ $project->start_date->toDateString() }}" max="{{ now()->toDateString() }}"
                        hint="Leave blank to use today." />
                </div>
            </section>

            <hr class="border-border/60">

            {{-- PROGRESS & BUDGET STATUS --}}
            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Progress & Budget Status"
                    subtitle="Current schedule, cost, and regulatory condition of the project."
                    icon="fa-solid fa-chart-line" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="planned_completion" type="number" step="0.01" min="0" max="100"
                        label="Planned Completion (%)" required placeholder="0 - 100" />

                    <x-form.input name="actual_completion" type="number" step="0.01" min="0" max="100"
                        label="Actual Completion (%)" required placeholder="0 - 100" />

                    <x-form.input name="budget_utilized" type="number" step="0.01" min="0" max="100"
                        label="Budget Utilized (%)" required placeholder="0 - 100" />

                    <x-form.input name="delays_count" type="number" min="0" label="No. of Delays Encountered"
                        required placeholder="e.g. 3" />

                    <x-form.select name="design_changes" label="Design Changes" required placeholder="Select severity"
                        :options="config('risk.options.design_changes')" />

                    <x-form.select name="scope_adjustments" label="Scope Changes" required placeholder="Select severity"
                        :options="config('risk.options.scope_adjustments')" />

                    <x-form.select name="permit_issues" label="Permit / Regulatory Issues" required
                        placeholder="Select status" :options="config('risk.options.permit_issues')" />

                    <x-form.input name="weather_delay_days" type="number" min="0"
                        label="Weather-Related Delays (days)" required placeholder="e.g. 5" />

                    <x-form.input name="material_cost_variance" type="number" step="0.01"
                        label="Material Cost Variance (%)" required
                        hint="Actual vs. estimated material cost. Use a negative value if cheaper."
                        placeholder="e.g. 8.5" />

                    <x-form.input name="labor_cost_variance" type="number" step="0.01"
                        label="Labor Cost Variance (%)"
                        hint="Optional. Leave blank if unknown; blank fields are left out of the score."
                        placeholder="e.g. 4" />

                    <x-form.input name="equipment_cost_variance" type="number" step="0.01"
                        label="Equipment / Logistics Cost Variance (%)"
                        hint="Optional. Rental, hauling and transport cost variance. Leave blank if unknown."
                        placeholder="e.g. 3" />
                </div>
            </section>

            <hr class="border-border/60">

            {{-- RESOURCE AVAILABILITY --}}
            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Resource Availability"
                    subtitle="Workforce, equipment, materials, subcontractors, and cash flow."
                    icon="fa-solid fa-people-carry-box" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="required_workforce" type="number" min="1"
                        label="Required Workforce (workers/day)" required placeholder="e.g. 50" />

                    <x-form.input name="available_workforce" type="number" min="0"
                        label="Available Workforce (workers/day)" required placeholder="e.g. 42" />

                    <x-form.input name="equipment_availability" type="number" step="0.01" min="0"
                        max="100" label="Equipment Availability (%)" required placeholder="0 - 100" />

                    <x-form.select name="material_delivery_status" label="Material Delivery Status" required
                        placeholder="Select status" :options="config('risk.options.material_delivery_status')" />

                    <x-form.select name="subcontractor_performance" label="Subcontractor Performance" required
                        placeholder="Select rating" :options="config('risk.options.subcontractor_performance')" />

                    <x-form.select name="cash_flow_status" label="Cash Flow Status" required placeholder="Select status"
                        :options="config('risk.options.cash_flow_status')" />
                </div>
            </section>

            {{-- DISRUPTION + COST RISK FACTORS --}}
            @include('Pages.RiskAssesment._factor-fields')

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Additional Notes" subtitle="Anything else relevant to this assessment."
                    icon="fa-solid fa-note-sticky" />

                <x-form.textarea name="remarks" label="Remarks" placeholder="Enter additional notes (optional)" />
            </section>

            {{-- DATA PRIVACY CONSENT --}}
            <div class="flex flex-col gap-1">
                <label class="flex items-start gap-2 text-sm">
                    <input type="checkbox" name="privacy_consent" value="1" required
                        class="mt-1 rounded border-border" {{ old('privacy_consent') ? 'checked' : '' }}>
                    <span class=" text-xs text-on-surface-variant mt-0.5 sm:text-[13px]"> I have read and agree to
                        the
                        <button type="button" onclick="openPrivacyModal()"
                            class="font-medium text-primary-light underline underline-offset-2 hover:text-primary">
                            Privacy Policy
                        </button>.
                        I consent to the collection, processing, storage, and use of my personal information
                        for project management, risk assessment, and related system services in accordance
                        with the stated purposes and applicable data protection laws.
                    </span>
                </label>
                @error('privacy_consent')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div
                class="flex flex-col-reverse gap-space-sm border-t border-border/60 pt-space-lg sm:flex-row sm:justify-end">
                <x-ui.button-cancel text="Cancel" />

                <x-ui.button-blue icon="fa-solid fa-gauge-high" text="Run Risk Assessment"
                    loading-text="Computing Risk..." />
            </div>
        </form>

        {{-- Full-screen loader with rotating status texts while the model runs --}}
        <x-loading-overlay />
    </div>

    @include('Pages.RiskAssesment._privacy')
@endsection
