@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg ">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Risk Assessment', 'url' => url('/risk-assessment')],
                ['label' => 'New Assessment'],
            ]" />

            <x-page-title title="New Risk Assessment" back="true"
                subtitle="Enter the current project status. The system computes the disruption and cost overrun risk and generates recommendations." />
        </div>

        <form method="POST" action="{{ route('risk-assessment.store') }}"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b?.disabled) return false; if (b) { b.disabled = true; b.classList.add('cursor-not-allowed', 'opacity-70'); }"
            class="relative flex flex-col gap-space-xl overflow-hidden rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl">
            @csrf

            {{-- PROJECT INFORMATION --}}
            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Project Information" subtitle="Basic details of the project being assessed."
                    icon="fa-solid fa-diagram-project" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="project_name" label="Project Name" required placeholder="Enter project name"
                        wrapper-class="sm:col-span-2" />

                    <x-form.select name="project_type" label="Project Type" required placeholder="Select project type"
                        :options="config('risk.options.project_type')" />

                    {{-- Study scope is Laguna only: dropdown of Laguna cities / municipalities --}}
                    <x-form.select name="project_location" label="Project Location" required
                        placeholder="Select city / municipality" :options="$municipalities" />

                    <x-form.input name="start_date" type="date" label="Project Start Date" required
                        min="{{ config('risk.scope_years.from') }}-01-01" max="{{ config('risk.scope_years.to') }}-12-31" />

                    <x-form.input name="target_completion_date" type="date" label="Target Completion Date" required />

                    {{-- Optional: when blank the system uses today's date --}}
                    <x-form.input name="assessment_date" type="date" label="Assessment Date"
                        max="{{ now()->toDateString() }}"
                        hint="The date the progress figures below are as of. Leave blank to use today." />

                    <x-form.input name="total_budget" type="number" step="0.01" min="1"
                        label="Total Budget (PHP)" required placeholder="e.g. 25000000" />

                    <x-form.select name="contractor_id" label="Contractor" required placeholder="Select contractor"
                        :options="$contractors" />

                    <x-form.input name="project_manager" label="Project Manager" required
                        placeholder="Full name of project manager" />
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

            {{-- DISRUPTION + COST RISK FACTORS (Table 1 / Table 2), generated from config('risk.factors') --}}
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
                    <span>
                        I agree that the information entered will be used for academic research purposes only
                        and stored securely.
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
    </div>
@endsection
