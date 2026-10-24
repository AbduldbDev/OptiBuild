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
    $classic = [
        'Very Low' => 'emerald',
        'Low' => 'lime',
        'Moderate' => 'amber',
        'High' => 'orange',
        'Very High' => 'red',
    ];
    $badgeFor = fn($label) => $badge[$riskColors[$label] ?? ($classic[$label] ?? 'gray')] ?? $badge['gray'];

    $columns = [
        ['label' => 'Project Name', 'class' => 'px-6'],
        ['label' => 'Project Type'],
        ['label' => 'Total Budget'],
        ['label' => 'Assessments'],
        ['label' => 'Latest Risk'],
        ['label' => 'Status'],
    ];

    if ($status === 'archived') {
        $columns[] = ['label' => 'Archived At'];
        $columns[] = ['label' => 'Archive Reason'];
    }

    if ($status === 'deleted') {
        $columns[] = ['label' => 'Deleted At'];
    }

    $columns[] = ['label' => 'Created At'];

    $columns[] = [
        'label' => 'Action',
        'class' => 'px-6',
        'align' => 'right',
        'sortable' => false,
        'searchable' => false,
    ];
@endphp

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-page-title :title="match ($status) {
                'active' => 'Active Projects',
                'archived' => 'Archived Projects',
                'deleted' => 'Deleted Projects',
                default => 'Projects',
            }" :subtitle="match ($status) {
                'active' => 'View and manage ongoing projects and their risk assessment progress.',
                'archived' => 'Review and manage your archived projects.',
                'deleted' => 'Review your deleted projects.',
                default => 'Manage your projects.',
            }" :button-text="$status === 'active' ? 'Add New Project' : null" :button-route="$status === 'active' ? 'projects.create' : null" :access="$status === 'active' ? ['user', 'admin'] : []" />
        </div>

        <x-sortable-table :columns="$columns" :per-page="10" search-placeholder="Search project…"
            empty="No project match your search.">
            @foreach ($items as $item)
                @php
                    $created = $item->created_at ? \Carbon\Carbon::parse($item->created_at) : null;
                    $latest = $item->latestAssessment;
                @endphp
                <tr class="hover:bg-bg-app transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span
                                class="font-label-md text-label-md text-text-primary font-bold group-hover:text-primary-light transition-colors">
                                {{ $item->name }}
                            </span>

                            <span class="font-caption text-caption text-text-muted mt-0.5 flex items-center -ml-1">
                                <span class="material-symbols-outlined !text-[16px]">
                                    pin_drop
                                </span>

                                {{ $item->location ?: 'Location not specified' }}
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
                        ₱{{ number_format($item->total_budget, 2) }}
                    </td>

                    <td class="py-3 pr-3 text-center tabular-nums">{{ $item->assessments_count }}</td>

                    <td class="py-3 pr-3">
                        @if ($latest)
                            <span
                                class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeFor($latest->overall_level) }}">
                                {{ $latest->overall_level }} · {{ number_format($latest->overall_risk, 1) }}%
                            </span>
                        @else
                            <span class="text-xs text-muted pl-2">Not assessed</span>
                        @endif
                    </td>

                    <td class="py-3 pr-3">{{ $item->statusLabel() }}</td>

                    {{-- Archived project information --}}
                    @if ($status === 'archived')
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="flex flex-col gap-0.5">
                                <span class="font-caption text-caption text-text-primary">
                                    {{ $item->archived_at?->format('M d, Y') ?? '—' }}
                                </span>

                                @if ($item->archived_at)
                                    <span class="font-caption text-caption text-text-muted">
                                        {{ $item->archived_at->format('h:i A') }}
                                    </span>
                                @endif
                            </div>
                        </td>

                        <td class="px-4 py-4 min-w-48">
                            {{ $item->archive_reason ?: 'No reason provided' }}
                        </td>
                    @endif

                    {{-- Deleted project information --}}
                    @if ($status === 'deleted')
                        {{-- <td class="px-4 py-4">
                            <div class="flex flex-col gap-0.5">
                                <span class="font-label-md text-label-md text-text-primary">
                                    {{ $item->deletedBy?->name ?? 'Unknown user' }}
                                </span>

                                <span class="font-caption text-caption text-text-muted">
                                    {{ $item->deletedBy?->email ?? '—' }}
                                </span>
                            </div>
                        </td> --}}

                        <td class="px-4 py-4">
                            <div class="flex flex-col gap-0.5">
                                <span class="font-caption text-caption text-text-primary">
                                    {{ $item->deleted_at?->format('M d, Y') ?? '—' }}
                                </span>

                                <span class="font-caption text-caption text-text-muted">
                                    {{ $item->deleted_at->format('h:i A') }}
                                </span>
                            </div>
                        </td>
                    @endif

                    <td class="py-4 px-4" data-sort="{{ $created?->timestamp }}">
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

                    <td class="py-4 px-6 text-right">
                        <div class="inline-flex items-center gap-1.5">
                            <a href="{{ url('/projects/' . $item->id . '/details') }}" title="View"
                                aria-label="View {{ $item->name }}"
                                class="w-8 h-8 inline-flex items-center justify-center rounded-full bg-surface hover:bg-primary-tint text-primary-light shadow-sm transition-colors">
                                <i class="fa-solid fa-eye text-[13px]"></i>
                            </a>

                        </div>
                    </td>
                </tr>
            @endforeach
        </x-sortable-table>
    </div>
@endsection
