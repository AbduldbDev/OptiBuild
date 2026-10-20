@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                // ['label' => 'Settings', 'url' => url('/settings')],
                ['label' => 'Risk Model Settings', 'url' => route('risk-settings.edit')],
                ['label' => 'Category & Indicator Weights'],
            ]" />

            <x-page-title url="{{ route('risk-settings.edit') }}" title="Category & Indicator Weights" back="true"
                subtitle="Set the RII / regression-based weights used by the scoring engine. Every save creates a new version, and the latest version is used for new assessments." />
        </div>

        <form method="POST" action="{{ route('risk-settings.weights.update') }}"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b.disabled) return false; b.disabled = true;"
            class="flex flex-col gap-space-lg">
            @csrf
            @method('PUT')

            <p class="text-xs text-text-muted">
                Currently using version <strong>#{{ $version ?? 'default' }}</strong>. Weights do not need to add up
                to 1 &mdash; they are normalized automatically. The running totals are shown for reference only.
            </p>

            @foreach ($models as $model => $definition)
                <section
                    class="bg-surface rounded-[20px] shadow-[0_4px_24px_rgba(23,69,121,0.06)] p-space-lg md:p-space-xl flex flex-col gap-space-lg">
                    <div class="flex items-center justify-between gap-space-sm">
                        <h2 class="text-base font-semibold text-primary-light">{{ $definition['label'] }}</h2>
                        <span class="text-xs text-text-muted" data-total-for="{{ $model }}">Category total: 0</span>
                    </div>

                    @foreach ($definition['categories'] as $cat => $category)
                        <div class="rounded-[14px] border border-border/60 p-space-md flex flex-col gap-space-md"
                            data-group="{{ $model }}.{{ $cat }}">
                            <div class="flex items-center justify-between gap-space-sm">
                                <h3 class="text-sm font-semibold">{{ $category['label'] }}</h3>
                                <span class="text-xs text-text-muted"
                                    data-indicator-total="{{ $model }}.{{ $cat }}">Indicator total:
                                    0</span>
                            </div>

                            <x-form.input name="weights[{{ $model }}][{{ $cat }}][weight]" type="number"
                                step="0.0001" min="0" max="1" label="Category weight" required
                                data-category-input="{{ $model }}" :value="old(
                                    'weights.' . $model . '.' . $cat . '.weight',
                                    $weights[$model][$cat]['weight'],
                                )"
                                hint="Share of this category within the model." />

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                                @foreach ($category['indicators'] as $indicator => $default)
                                    <x-form.input
                                        name="weights[{{ $model }}][{{ $cat }}][indicators][{{ $indicator }}]"
                                        type="number" step="0.0001" min="0" max="1" :label="\Illuminate\Support\Str::headline($indicator)"
                                        required data-indicator-input="{{ $model }}.{{ $cat }}"
                                        :value="old(
                                            'weights.' . $model . '.' . $cat . '.indicators.' . $indicator,
                                            $weights[$model][$cat]['indicators'][$indicator],
                                        )" />
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </section>
            @endforeach

            <section
                class="bg-surface rounded-[20px] shadow-[0_4px_24px_rgba(23,69,121,0.06)] p-space-lg md:p-space-xl flex flex-col gap-space-lg">
                <x-form.input name="remarks" label="Reason for change"
                    placeholder="e.g. Weights updated from Chapter 4 RII results" :value="old('remarks')"
                    hint="Optional. Shown in the version history." />

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-space-sm">
                    <x-ui.button-cancel text="Cancel" />
                    <x-ui.button-blue icon="fa-solid fa-floppy-disk" text="Save New Version" loading-text="Saving..." />
                </div>
            </section>
        </form>
    </div>

    <script src="{{ asset('/js/settings/weight.js') }}"></script>
@endsection
