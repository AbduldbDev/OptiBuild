@extends('Layout.app')

@section('content')
    @php
        $columns = [
            ['label' => 'Project', 'class' => 'px-6'],
            ['label' => 'Type'],
            ['label' => 'Disruption'],
            ['label' => 'Cost Overrun'],
            ['label' => 'Overall'],
            ['label' => 'Date Assessed'],
            [
                'label' => 'Action',
                'class' => 'px-6',
                'align' => 'right',
                'sortable' => false,
                'searchable' => false,
            ],
        ];

        $riskColorClasses = [
            'emerald' => [
                'badge' => 'bg-emerald-100 text-emerald-700',
                'dot' => 'bg-emerald-500',
            ],
            'lime' => [
                'badge' => 'bg-lime-100 text-lime-700',
                'dot' => 'bg-lime-500',
            ],
            'amber' => [
                'badge' => 'bg-amber-100 text-amber-700',
                'dot' => 'bg-amber-500',
            ],
            'orange' => [
                'badge' => 'bg-orange-100 text-orange-700',
                'dot' => 'bg-orange-500',
            ],
            'red' => [
                'badge' => 'bg-red-100 text-red-700',
                'dot' => 'bg-red-500',
            ],
            'sky' => [
                'badge' => 'bg-sky-100 text-sky-700',
                'dot' => 'bg-sky-500',
            ],
            'gray' => [
                'badge' => 'bg-gray-100 text-gray-700',
                'dot' => 'bg-gray-500',
            ],
        ];

        $getRiskStyle = function ($level) use ($riskColors, $riskColorClasses) {
            $label = trim((string) $level);

            $color = collect($riskColors)->first(
                fn($value, $key) => strtolower(trim((string) $key)) === strtolower($label),
            );

            $color = strtolower((string) ($color ?? 'gray'));

            return $riskColorClasses[$color] ?? $riskColorClasses['gray'];
        };
    @endphp

    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-page-title title="Risk Assessment" subtitle="History of project disruption and cost overrun risk assessments."
                button-text="Start New Assessments" button-route="risk-assessment.create" :access="['user', 'admin']" />
        </div>

        <x-sortable-table :columns="$columns" :per-page="10" search-placeholder="Search assessment..."
            empty="No assessment match your search.">
            @foreach ($items as $item)
                @php
                    $disruptionStyle = $getRiskStyle($item->disruption_level);
                    $costOverrunStyle = $getRiskStyle($item->cost_overrun_level);
                    $overallStyle = $getRiskStyle($item->overall_level);

                    $created = $item->created_at;
                @endphp

                <tr class="hover:bg-bg-app transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span
                                class="font-label-md text-label-md text-text-primary font-bold transition-colors group-hover:text-primary-light">
                                {{ $item->project_name }}
                            </span>

                            <span class="font-caption text-caption text-text-muted mt-0.5 flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-[12px]" aria-hidden="true"></i>

                                {{ $item->project_location ?: 'Location not specified' }}
                            </span>
                        </div>
                    </td>

                    <td class="px-4 py-4">
                        <span
                            class="px-3 py-1 rounded-full text-nowrap bg-surface-container text-text-primary font-caption text-caption font-semibold">
                            {{ Str::title(str_replace('_', ' ', $item->project_type)) }}

                        </span>
                    </td>

                    <td class="px-4 py-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-bold text-text-primary">
                                {{ number_format($item->disruption_risk, 1) }}%
                            </span>

                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-caption text-caption font-semibold {{ $disruptionStyle['badge'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $disruptionStyle['dot'] }}"
                                    aria-hidden="true"></span>

                                {{ $item->disruption_level }}
                            </span>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-bold text-text-primary">
                                {{ number_format($item->cost_overrun_risk, 1) }}%
                            </span>

                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-caption text-caption font-semibold {{ $costOverrunStyle['badge'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $costOverrunStyle['dot'] }}"
                                    aria-hidden="true"></span>

                                {{ $item->cost_overrun_level }}
                            </span>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-caption text-caption font-bold {{ $overallStyle['badge'] }}">
                            {{ $item->overall_level }}
                            ({{ number_format($item->overall_risk, 1) }}%)
                        </span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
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

                    <td class="px-6 py-4 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <a href="{{ url('/risk-assessment/' . $item->id) . '/details' }}" title="View"
                                aria-label="View {{ $item->name }}"
                                class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-surface hover:bg-primary-tint text-primary-light shadow-sm transition-colors">
                                <i class="fa-solid fa-eye text-[13px]"></i>
                            </a>

                            <x-alert.delete-confirmation :action="url('/risk-assessment/delete/' . $item->id)" :name="$item->project_name" title="Delete assessment?" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-sortable-table>
    </div>
@endsection
