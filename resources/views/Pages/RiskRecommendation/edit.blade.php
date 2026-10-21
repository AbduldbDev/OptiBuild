@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Risk Assessment', 'url' => url('/risk-assessment')],
                ['label' => 'Recommendations', 'url' => route('risk-recommendations.index')],
                ['label' => 'Edit'],
            ]" />

            <x-page-title title="Edit Recommendation" back="true"
                subtitle="Changes apply to new assessments. Saved assessments keep their original recommendations." />
        </div>

        <form method="POST" action="{{ route('risk-recommendations.update', $recommendation) }}"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b?.disabled) return false; if (b) { b.disabled = true; b.classList.add('cursor-not-allowed', 'opacity-70'); }"
            class="relative flex flex-col gap-space-lg overflow-hidden rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl max-w-3xl">
            @method('PUT')
            @csrf

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Recommendation Details"
                    subtitle="Update the risk category, severity, and suggested action." icon="fa-solid fa-shield-halved" />

                <x-form.select name="category_key" label="Risk Category" required placeholder="Select a category"
                    :value="old('category_key', $recommendation->category_key)" :options="collect($categories)->mapWithKeys(fn($cat, $key) => [$key => $cat['label']])->all()" />

                <x-form.select name="severity" label="Applies When Risk Is" required placeholder="Select severity"
                    :value="old('severity', $recommendation->severity)" :options="\App\Models\RiskRecommendation::SEVERITIES" />

                <x-form.textarea name="action" label="Recommendation" required
                    placeholder="e.g. Set aside a contingency for permit fees, taxes, and regulatory charges."
                    :value="old('action', $recommendation->action)" />

            </section>

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Display Settings"
                    subtitle="Control the recommendation's display order and availability." icon="fa-solid fa-sliders" />

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    <x-form.input name="sort_order" type="number" label="Display Order" :value="old('sort_order', $recommendation->sort_order ?? 0)" min="0"
                        max="9999" hint="Lower numbers appear first." />

                    <x-form.select name="is_active" label="Status" required :value="old('is_active', (int) $recommendation->is_active)" :options="[
                        1 => 'Active',
                        0 => 'Disabled',
                    ]"
                        hint="Active recommendations are shown in new assessments." />
                </div>
            </section>

            <div
                class="flex flex-col-reverse gap-space-sm border-t border-border/60 pt-space-lg sm:flex-row sm:justify-end">
                <x-ui.button-cancel text="Cancel" />

                <x-ui.button-blue icon="fa-solid fa-floppy-disk" text="Save Changes" loading-text="Saving Changes..." />
            </div>
        </form>
    </div>
@endsection
