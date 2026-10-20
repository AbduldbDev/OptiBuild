@extends('Layout.app')

@section('content')
    @php
        $columns = [
            ['label' => 'Project', 'class' => 'px-6'],
            ['label' => 'Contractor'],
            ['label' => 'Disruption'],
            ['label' => 'Cost Overrun'],
            ['label' => 'Overall'],
            ['label' => 'Date'],
            ['label' => 'Action', 'class' => 'px-6', 'align' => 'right', 'sortable' => false, 'searchable' => false],
        ];
    @endphp

    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-page-title title="Risk Assessment" subtitle="History of project disruption and cost overrun risk assessments."
                button-text="Start New Assessments" button-route="risk-assessment.create" />
        </div>

        <x-sortable-table :columns="$columns" :per-page="10" search-placeholder="Search assessment..."
            empty="No assessment match your search.">
            @foreach ($items as $item)
                @php
                    $created = $item->created_at ? \Carbon\Carbon::parse($item->created_at) : null;
                @endphp
                <tr class="hover:bg-bg-app transition-colors group">
                    <td class="px-4 py-4 ">
                        <div class="flex flex-col">
                            <span
                                class="font-label-md text-label-md text-text-primary font-bold transition-colors group-hover:text-primary-light">
                                {{ $item->project_name }}
                            </span>

                            <span class="font-caption text-caption text-text-muted mt-0.5 flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-[12px]" aria-hidden="true"></i>
                                {{ $item->project_location }}
                            </span>
                        </div>
                    </td>
                    <td class="px-4 py-4">{{ $item->contractor?->business_name ?? '—' }}</td>
                    <td class="px-4 py-4">{{ number_format($item->disruption_risk, 1) }}% · {{ $item->disruption_level }}
                    </td>
                    <td class="px-4 py-4">{{ number_format($item->cost_overrun_risk, 1) }}% ·
                        {{ $item->cost_overrun_level }}</td>
                    <td class="px-4 py-4 font-semibold">{{ number_format($item->overall_risk, 1) }}% ·
                        {{ $item->overall_level }}</td>
                    <td class="px-4 py-4">{{ $item->created_at->format('M d, Y') }}</td>
                    <td class="py-4 px-6 text-right">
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
