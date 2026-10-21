@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Risk Assessment', 'url' => url('/risk-assessment')],
                ['label' => 'Risk Caps', 'url' => route('risk-caps.index')],
                ['label' => 'Edit'],
            ]" />

            <x-page-title title="Edit Risk Cap" back="true"
                subtitle="Changes apply to new assessments. Saved assessments keep their original scores." />
        </div>

        <form method="POST" action="{{ route('risk-caps.update', $item) }}"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b?.disabled) return false; if (b) { b.disabled = true; b.classList.add('cursor-not-allowed', 'opacity-70'); }"
            class="relative flex flex-col gap-space-lg overflow-hidden rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)] md:p-space-xl max-w-3xl">
            @method('PUT')
            @csrf

            <section class="flex flex-col gap-space-md">
                <x-ui.panel-title title="{{ $item->label }}" subtitle="{{ $item->description }}"
                    icon="fa-solid fa-gauge-high" />

                <x-form.input name="value" type="number" step="0.01" min="0.01"
                    label="Cap Value{{ $item->unit ? ' (' . $item->unit . ')' : '' }}" required :value="old('value', $item->value)"
                    hint="Indicator risk = value / cap x 100, limited to 100%. It must be greater than 0." />
            </section>

            <div
                class="flex flex-col-reverse gap-space-sm border-t border-border/60 pt-space-lg sm:flex-row sm:justify-end">
                <x-ui.button-cancel text="Cancel" />

                <x-ui.button-blue icon="fa-solid fa-floppy-disk" text="Save Changes" loading-text="Saving Changes..." />
            </div>
        </form>
    </div>
@endsection
