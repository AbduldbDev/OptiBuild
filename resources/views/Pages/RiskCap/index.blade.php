@extends('Layout.app')

@php
    $columns = [
        ['label' => 'Parameter'],
        ['label' => 'Cap Value'],
        ['label' => 'Description'],
        ['label' => 'Action', 'class' => 'px-4', 'align' => 'right', 'sortable' => false, 'searchable' => false],
    ];
@endphp

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[
                ['label' => 'Settings', 'url' => url('/configurations')],
                ['label' => 'Risk Caps'],
            ]" />
            <x-page-title title="Risk Caps"
                subtitle="The value at or above which an indicator counts as 100% risk. Lower caps make the system more sensitive."
                :access="['admin']" />
        </div>

        <x-sortable-table :columns="$columns" :per-page="10" search-placeholder="Search parameter…"
            empty="No cap matches your search.">
            @foreach ($items as $item)
                <tr class="hover:bg-bg-app transition-colors group">
                    <td class="whitespace-nowrap px-4 py-3 font-semibold">{{ $item->label }}</td>
                    <td class="whitespace-nowrap px-4 py-4">
                        {{ rtrim(rtrim(number_format($item->value, 2, '.', ''), '0'), '.') }}
                        <span class="text-text-muted">{{ $item->unit }}</span>
                    </td>
                    <td class="max-w-xl px-4 py-4">{{ $item->description }}</td>
                    <td class="py-4 px-4 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <a href="{{ route('risk-caps.edit', $item) }}" title="Edit"
                                aria-label="Edit {{ $item->label }}"
                                class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-surface hover:bg-risk-moderate-tint text-risk-moderate shadow-sm transition-colors">
                                <i class="fa-solid fa-pen-to-square text-[13px]"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-sortable-table>
    </div>
@endsection
