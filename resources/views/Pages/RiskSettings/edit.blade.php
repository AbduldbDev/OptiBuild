@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Settings', 'url' => url('/configurations')],
                ['label' => 'R² & Thresholds'],
            ]" />
            <x-page-title url="/configurations" title="R² & Thresholds"
                subtitle="Update the regression R² values and scoring thresholds. Every save creates a new version, and the latest version is always used for new assessments." />
        </div>

        <form method="POST" action="{{ route('risk-settings.update') }}"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b.disabled) return false; b.disabled = true;"
            class="relative overflow-hidden bg-surface rounded-[20px] shadow-[0_4px_24px_rgba(23,69,121,0.06)] p-space-lg md:p-space-xl flex flex-col gap-space-md ">
            @csrf
            @method('PUT')

            <section class="relative flex flex-col gap-space-md">
                <h2 class="text-sm font-semibold text-primary-light">Regression RII per model</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                    <x-form.input name="r_squared_disruption" type="number" step="0.0001" min="0" max="1"
                        label="Disruption model RII" required :value="old('r_squared_disruption', $current->r_squared_disruption)" hint="Value between 0 and 1." />

                    <x-form.input name="r_squared_cost" type="number" step="0.0001" min="0" max="1"
                        label="Cost overrun model RII" required :value="old('r_squared_cost', $current->r_squared_cost)" hint="Value between 0 and 1." />
                </div>
            </section>

            <hr class="relative border-border/60">

            <section class="relative flex flex-col gap-space-md">
                <h2 class="text-sm font-semibold text-primary-light">Reliability thresholds (RII)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                    <x-form.input name="r_squared_strong" type="number" step="0.0001" min="0" max="1"
                        label="Strong fit at or above" required :value="old('r_squared_strong', $current->r_squared_strong)" />

                    <x-form.input name="r_squared_moderate" type="number" step="0.0001" min="0" max="1"
                        label="Moderate fit at or above" required :value="old('r_squared_moderate', $current->r_squared_moderate)"
                        hint="Must not be higher than the strong threshold." />
                </div>
            </section>

            <hr class="relative border-border/60">

            <section class="relative flex flex-col gap-space-md">
                <h2 class="text-sm font-semibold text-primary-light">Overall index weights</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                    <x-form.input name="overall_weight_disruption" type="number" step="0.0001" min="0"
                        max="1" label="Disruption weight" required :value="old('overall_weight_disruption', $current->overall_weight_disruption)"
                        hint="Weights are normalized automatically." />

                    <x-form.input name="overall_weight_cost" type="number" step="0.0001" min="0" max="1"
                        label="Cost overrun weight" required :value="old('overall_weight_cost', $current->overall_weight_cost)" />
                </div>
            </section>

            <hr class="relative border-border/60">

            <section class="relative flex flex-col gap-space-md">
                <h2 class="text-sm font-semibold text-primary-light">Recommendation thresholds (0-100)</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                    <x-form.input name="recommendation_threshold" type="number" step="1" min="0"
                        max="100" label="Recommend at or above" required :value="old('recommendation_threshold', $current->recommendation_threshold)"
                        hint="Categories at or above this score get a recommendation." />

                    <x-form.input name="high_threshold" type="number" step="1" min="0" max="100"
                        label="High severity at or above" required :value="old('high_threshold', $current->high_threshold)"
                        hint="Must be higher than the recommendation threshold." />
                </div>
            </section>

            <hr class="relative border-border/60">

            <x-form.input name="remarks" label="Reason for change" placeholder="e.g. Updated after new regression results"
                :value="old('remarks')" hint="Optional. Shown in the version history." />

            <div class="relative flex flex-col-reverse sm:flex-row sm:justify-end gap-space-sm pt-space-sm">
                <x-ui.button-cancel text="Cancel" />
                <x-ui.button-blue icon="fa-solid fa-floppy-disk" text="Save New Version" loading-text="Saving..." />
            </div>
        </form>
    </div>
@endsection
