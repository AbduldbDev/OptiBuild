{{--
    Table 1 / Table 2 indicators, generated from config('risk.factors').
    Include inside the create form, after "Resource Availability":
        @include('Pages.RiskAssesment._factor-fields')
    Field names are flat (factor_<key>) so old() and validation errors work with x-form.select.
--}}
@php
    $sections = [
        'disruption' => [
            'title' => 'Disruption Risk Factors',
            'subtitle' => 'Rate each condition from 1 (best) to 5 (worst). Leave blank if unknown.',
            'icon' => 'fa-solid fa-triangle-exclamation',
        ],
        'cost' => [
            'title' => 'Cost Overrun Risk Factors',
            'subtitle' => 'Rate each condition from 1 (best) to 5 (worst). Leave blank if unknown.',
            'icon' => 'fa-solid fa-peso-sign',
        ],
    ];
    $allFactors = collect(config('risk.factors'));
@endphp

@foreach ($sections as $model => $section)
    <hr class="border-border/60">

    <section class="flex flex-col gap-space-md">
        <x-ui.panel-title :title="$section['title']" :subtitle="$section['subtitle']" :icon="$section['icon']" />

        @foreach (config("risk.models.$model.categories") as $categoryKey => $category)
            @php
                $items = $allFactors->filter(fn($f) => $f['model'] === $model && $f['category'] === $categoryKey);
            @endphp

            @continue($items->isEmpty())

            <div class="flex flex-col gap-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-muted">{{ $category['label'] }}</h4>

                <div class="grid grid-cols-1 gap-space-md sm:grid-cols-2">
                    @foreach ($items as $key => $factor)
                        <x-form.select :name="'factor_' . $key" :label="$factor['label']" placeholder="Select rating"
                            :options="config('risk.scales.' . $factor['scale'])" />
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>
@endforeach
