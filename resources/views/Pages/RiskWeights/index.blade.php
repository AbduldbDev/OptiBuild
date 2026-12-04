@extends('Layout.app')

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Settings', 'url' => url('/configurations')],
                ['label' => 'Risk Model'],
            ]" />

            <x-page-title url="/configurations" title="Risk Model" back="true"
                subtitle="Set the RII / regression-based weights used by the scoring engine. Every save creates a new version, and the latest version is used for new assessments." />
        </div>

        <form method="POST" action="{{ route('risk-weights.update') }}"
            onsubmit="const b = this.querySelector('button[type=submit]'); if (b.disabled) return false; b.disabled = true;"
            class="flex flex-col gap-space-lg">
            @csrf
            @method('PUT')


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
                {{-- <x-form.input name="remarks" label="Reason for change" placeholder="e.g. Weights updated from RII results"
                    :value="old('remarks')" hint="Optional. Shown in the version history." /> --}}

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-space-sm">
                    <x-ui.button-cancel text="Cancel" />
                    <x-ui.button-blue icon="fa-solid fa-floppy-disk" text="Save New Version" loading-text="Saving..." />
                </div>
            </section>
        </form>

        {{-- Version History --}}
        <section
            class="bg-surface rounded-[20px] shadow-[0_4px_24px_rgba(23,69,121,0.06)] p-space-lg md:p-space-xl flex flex-col gap-space-md">
            <h2 class="text-base font-semibold text-primary-light">Version History</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-border text-text-muted">
                            <th class="py-2 pr-3 font-semibold">Version</th>
                            <th class="py-2 pr-3 font-semibold">Date</th>
                            <th class="py-2 pr-3 font-semibold">Updated by</th>
                            <th class="py-2 font-semibold">Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($history as $row)
                            <tr class="border-b border-border/50 align-top">
                                <td class="py-2 pr-3 whitespace-nowrap">
                                    #{{ $row->version }}
                                    @if ($row->version == $latestVersion)
                                        <span
                                            class="ml-1 rounded-full bg-primary-light/10 px-2 py-0.5 text-[10px] font-semibold text-primary-light">Current</span>
                                    @endif
                                </td>
                                <td class="py-2 pr-3 whitespace-nowrap">
                                    {{ $row->created_at->format('M d, Y h:i A') }}
                                </td>
                                <td class="py-2 pr-3">{{ $row->user->name ?? 'System' }}</td>
                                <td class="py-2">{{ $row->remarks ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-text-muted">
                                    No versions yet. Run the seeder to create the default version.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $history->links() }}
        </section>
    </div>

    <script src="{{ asset('/js/settings/weight.js') }}"></script>
@endsection
