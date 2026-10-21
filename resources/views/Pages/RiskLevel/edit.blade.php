@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Risk Assessment', 'url' => url('/risk-assessment')],
                ['label' => 'Risk Levels', 'url' => route('risk-levels.index')],
                ['label' => 'Edit'],
            ]" />

            <x-page-title title="Edit Risk Level" back="true"
                subtitle="Changes apply to new assessments. Saved assessments keep their original level names." />
        </div>

        <form method="POST" action="{{ route('risk-levels.update', $level) }}"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b?.disabled) return false; if (b) { b.disabled = true; b.classList.add('cursor-not-allowed', 'opacity-70'); }"
            class="relative flex flex-col gap-space-lg overflow-hidden rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl max-w-3xl">
            @method('PUT')
            @csrf

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Risk Level Details"
                    subtitle="Update the level name, score boundary, and interpretation."
                    icon="fa-solid fa-shield-halved" />

                <x-form.input name="label" label="Level Name" required maxlength="40" placeholder="e.g. Moderate"
                    :value="old('label', $level->label)" />

                <x-form.input name="max_score" type="number" label="Upper Limit (%)" required min="1" max="100"
                    placeholder="e.g. 60" :value="old('max_score', $level->max_score)"
                    hint="Scores up to and including this value fall in this level, starting just above the previous level." />

                <x-form.select name="color" label="Color" required :value="old('color', $level->color)" :options="\App\Models\RiskLevel::COLORS"
                    hint="Used for the badges and bars on the assessment results." />

                <x-form.input name="interpretation" label="Interpretation" required maxlength="255"
                    placeholder="e.g. Noticeable risk, mitigation recommended." :value="old('interpretation', $level->interpretation)" />
            </section>

            <hr class="border-border/60">

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="Summary Message"
                    subtitle="Update the message displayed when the overall project risk falls within this level."
                    icon="fa-solid fa-message" />

                <x-form.textarea name="summary" label="Overall Summary Message" rows="3" maxlength="500" required
                    placeholder="Shown at the top of the result page when the overall project risk falls in this level."
                    :value="old('summary', $level->summary)" />
            </section>

            <div
                class="flex flex-col-reverse gap-space-sm border-t border-border/60 pt-space-lg sm:flex-row sm:justify-end">
                <x-ui.button-cancel text="Cancel" />

                <x-ui.button-blue icon="fa-solid fa-floppy-disk" text="Save Changes" loading-text="Saving Changes..." />
            </div>
        </form>
    </div>
@endsection
