@extends('Layout.app')

@php
    $badge = [
        'emerald' => 'bg-emerald-100 text-emerald-700',
        'lime' => 'bg-lime-100 text-lime-700',
        'amber' => 'bg-amber-100 text-amber-700',
        'orange' => 'bg-orange-100 text-orange-700',
        'red' => 'bg-red-100 text-red-700',
        'sky' => 'bg-sky-100 text-sky-700',
        'gray' => 'bg-gray-100 text-gray-700',
    ];

    $columns = [
        ['label' => 'Range (%)'],
        ['label' => 'Level'],
        ['label' => 'Interpretation'],
        ['label' => 'Overall Summary'],
        ['label' => 'Action', 'class' => 'px-4', 'align' => 'right', 'sortable' => false, 'searchable' => false],
    ];
@endphp

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Settings', 'url' => url('/configurations')],
                ['label' => 'Risk Levels'],
            ]" />
            <x-page-title title="Risk Levels"
                subtitle="The risk interpretation scale. A risk score belongs to the first level whose upper limit it does not exceed."
                button-text="Add Risk Level" button-route="risk-levels.create" :access="['admin']" />
        </div>

        <x-sortable-table :columns="$columns" :per-page="10" search-placeholder="Search risk level…"
            empty="No risk level match your search.">
            @foreach ($items as $item)
                @php
                    $created = $item->created_at ? \Carbon\Carbon::parse($item->created_at) : null;
                @endphp
                <tr class="hover:bg-bg-app transition-colors group">
                    <td class="whitespace-nowrap px-4 py-3 font-semibold">{{ $item->range_from }} -
                        {{ $item->max_score }}</td>
                    </td>
                    <td class="px-4 py-4">
                        <span
                            class="inline-flex whitespace-nowrap shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badge[$item->color] ?? $badge['gray'] }}">
                            {{ $item->label }}
                        </span>
                    </td>
                    <td class="max-w-xl px-4 py-4">{{ $item->interpretation }}</td>
                    <td class="max-w-xl px-4 py-4">{{ $item->summary }}</td>
                    <td class="py-4 px-4 text-right">
                        <div class="inline-flex items-center gap-1.5">

                            <a href="{{ url('/risk-levels/' . $item->id . '/edit') }}" title="Edit"
                                aria-label="Edit {{ $item->name }}"
                                class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-surface hover:bg-risk-moderate-tint text-risk-moderate shadow-sm transition-colors">
                                <i class="fa-solid fa-pen-to-square text-[13px]"></i>
                            </a>

                            <x-alert.delete-confirmation :action="url('/risk-levels/delete/' . $item->id)" :name="$item->label" title="Delete level?" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-sortable-table>
    </div>
@endsection
