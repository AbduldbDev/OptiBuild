@extends('Layout.app')

@php
    $severityBadge = [
        'moderate' => 'bg-amber-100 text-amber-700',
        'high' => 'bg-orange-100 text-orange-700',
    ];

    $columns = [
        ['label' => 'Category'],
        ['label' => 'Recommendation'],
        ['label' => 'Severity'],
        ['label' => 'Status'],
        ['label' => 'Action', 'class' => 'px-4', 'align' => 'right', 'sortable' => false, 'searchable' => false],
    ];
@endphp

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Settings', 'url' => url('/configurations')],
                ['label' => 'Risk Recommendations'],
            ]" />
            <x-page-title title="Recommendations"
                subtitle="Changes apply to new assessments only. Saved assessments keep their original recommendations. If no active recommendation exists for a severity, no suggested action is shown."
                button-text="Add recommendation" button-route="risk-recommendations.create" :access="['admin']" />
        </div>

        <x-sortable-table :columns="$columns" :per-page="10" search-placeholder="Search recommendation…"
            empty="No recommendation match your search.">
            @foreach ($items as $item)
                @php
                    $created = $item->created_at ? \Carbon\Carbon::parse($item->created_at) : null;
                @endphp
                <tr class="hover:bg-bg-app transition-colors group">
                    <td class="py-4 px-4 font-semibold">
                        {{ $categories[$item->category_key]['label'] ?? $item->category_key }}
                        <div class="text-xs font-normal text-muted">
                            {{ $categories[$item->category_key]['model'] ?? '' }}</div>
                    </td>
                    <td class="max-w-xl px-4 py-4">{{ $item->action }}</td>
                    <td class="py-4 px-4">
                        <span
                            class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $severityBadge[$item->severity] ?? '' }}">
                            {{ ucfirst($item->severity) }}
                        </span>
                    </td>
                    <td class="max-w-xl px-4 py-4">
                        <span
                            class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold
                            {{ $item->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $item->is_active ? 'Active' : 'Disabled' }}
                        </span>
                    </td>

                    <td class="py-4 px-4 text-right">
                        <div class="inline-flex items-center gap-1.5">

                            <a href="{{ url('/risk-recommendations/' . $item->id . '/edit') }}" title="Edit"
                                aria-label="Edit {{ $item->name }}"
                                class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-surface hover:bg-risk-moderate-tint text-risk-moderate shadow-sm transition-colors">
                                <i class="fa-solid fa-pen-to-square text-[13px]"></i>
                            </a>

                            <x-alert.delete-confirmation :action="url('/risk-recommendations/delete/' . $item->id)" :name="$item->name"
                                title="Delete recommendation?" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-sortable-table>
    </div>
@endsection
