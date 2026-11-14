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

    $eventStyle = [
        'created' => 'bg-emerald-500',
        'updated' => 'bg-blue-500',
        'archived' => 'bg-amber-500',
        'unarchived' => 'bg-sky-500',
        'deleted' => 'bg-red-500',
        'restored' => 'bg-emerald-500',
        'assessed' => 'bg-violet-500',
    ];

    $trashed = $project->trashed();
    $archived = $project->isArchived();
    $card = 'rounded-[20px] border border-border/60 bg-surface p-space-lg shadow-[0_4px_24px_rgba(23,69,121,0.06)]';

    $details = [
        'Project Type' => config('risk.options.project_type.' . $project->project_type, $project->project_type),
        'Location' => $project->location,
        'Contractor' => $project->contractor,
        'Project Manager' => $project->project_manager,
        'Start Date' => $project->start_date->format('M d, Y'),
        'Target Completion' => $project->target_completion_date->format('M d, Y'),
        'Total Budget' => '₱' . number_format($project->total_budget, 2),
        'Status' => $project->statusLabel(),
    ];

    $metricsFor = fn($a) => [
        'Overall' => [$a->overall_risk, $a->overall_level],
        'Disruption' => [$a->disruption_risk, $a->disruption_level],
        'Cost overrun' => [$a->cost_overrun_risk, $a->cost_overrun_level],
    ];
@endphp

@section('content')
    <div class="flex flex-col w-full gap-space-lg">
        <div class="flex flex-col gap-space-sm">
            <x-breadcrumb :items="[['label' => 'Projects', 'url' => route('projects.active')], ['label' => $project->name]]" />
            @if ($archived)
                <x-page-title :title="$project->name" back="true" subtitle="Project details, risk assessments and history." />
            @else
                <x-page-title :title="$project->name" back="true" subtitle="Project details, risk assessments and history."
                    button-text="New Assessment" button-route="risk-assessment.create" :button-params="[$project->id]" :access="['admin', 'user']" />
            @endif
        </div>

        @if ($project->trashed())
            <x-alert.status-banner tone="red" :action="route('projects.restore', $project->id)" button="Restore project">
                <strong>Deleted</strong> on {{ $project->deleted_at->format('M d, Y h:i A') }}
                @if ($project->deletedBy)
                    by {{ $project->deletedBy->name }}
                @endif.
                It is hidden from the lists but can be restored.
            </x-alert.status-banner>
        @elseif ($project->archived_at)
            <x-alert.status-banner tone="amber" :action="route('projects.unarchive', $project->id)" button="Unarchive">
                <strong>Archived</strong> on {{ $project->archived_at->format('M d, Y h:i A') }}
                @if ($project->archivedBy)
                    by {{ $project->archivedBy->name }}
                @endif.
                @if ($project->archive_reason)
                    Reason: {{ $project->archive_reason }}
                @endif
                New assessments and edits are disabled while archived.
            </x-alert.status-banner>
        @endif


        <section class="{{ $card }} flex flex-col gap-space-md">
            {{-- Header --}}
            <header class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-center gap-2">
                    <h3 class="text-base font-semibold">Project Details</h3>

                    @if ($trashed)
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700">
                            <i class="fa-solid fa-trash text-[10px]"></i> Deleted
                        </span>
                    @elseif ($archived)
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700">
                            <i class="fa-solid fa-box-archive text-[10px]"></i> Archived
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span> Active
                        </span>
                    @endif
                </div>

                @unless ($trashed)
                    <div class="flex flex-wrap items-center gap-2 text-sm">

                        {{-- Actions dropdown --}}
                        <details class="group relative" data-dropdown>
                            <summary
                                class="inline-flex cursor-pointer list-none items-center gap-1.5 rounded-lg border border-border px-3 py-1.5 font-medium transition hover:bg-black/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 group-open:bg-black/5 [&::-webkit-details-marker]:hidden"
                                aria-haspopup="menu">
                                Actions
                                <i class="fa-solid fa-chevron-down text-[10px] text-muted transition group-open:rotate-180"></i>
                            </summary>

                            <div role="menu"
                                class="absolute right-0 z-20 mt-2 w-72 rounded-[20px] border border-border bg-surface p-1 shadow-lg">

                                @unless ($archived)
                                    {{-- Edit --}}
                                    <a role="menuitem" href="{{ route('projects.edit', $project->id) }}"
                                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm transition hover:bg-black/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                                        <i class="fa-solid fa-pen w-4 text-xs text-muted"></i>
                                        <span>Edit project</span>
                                    </a>

                                    {{-- Archive (expands inline to ask for a reason) --}}
                                    <details class="group/archive">
                                        <summary role="menuitem"
                                            class="flex cursor-pointer list-none items-center gap-2 rounded-lg px-3 py-2 text-sm transition hover:bg-black/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 [&::-webkit-details-marker]:hidden">
                                            <i class="fa-solid fa-box-archive w-4 text-xs text-amber-600"></i>
                                            <span>Archive project</span>
                                            <i
                                                class="fa-solid fa-chevron-right ml-auto text-[10px] text-muted transition group-open/archive:rotate-90"></i>
                                        </summary>

                                        <form method="POST" action="{{ route('projects.archive', $project->id) }}"
                                            class="flex flex-col gap-2 px-3 pb-3 pt-2">
                                            @csrf @method('PATCH')
                                            <label class="text-xs font-medium text-muted" for="archive_reason">
                                                Reason (optional)
                                            </label>
                                            <input id="archive_reason" name="archive_reason" maxlength="255"
                                                class="rounded-lg border border-border px-3 py-1.5 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200"
                                                placeholder="e.g. Project completed and closed out">
                                            <button
                                                class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-amber-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-amber-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2">
                                                <i class="fa-solid fa-box-archive"></i> Confirm archive
                                            </button>
                                        </form>
                                    </details>

                                    <div class="my-1 h-px bg-border" aria-hidden="true"></div>
                                @endunless

                                {{-- Delete (destructive, separated) --}}
                                <x-delete-form :action="route('projects.destroy', $project->id)" title="Delete this project?"
                                    message="It can be restored later from the Deleted tab.">
                                    <button type="submit" role="menuitem"
                                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium text-red-600 transition hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400">
                                        <i class="fa-solid fa-trash-can w-4 text-xs"></i>
                                        <span>Delete project</span>
                                    </button>
                                </x-delete-form>
                            </div>
                        </details>
                    </div>
                @endunless
            </header>

            {{-- Details grid --}}
            <dl class="grid grid-cols-2 gap-2 sm:grid-cols-2 sm:gap-3 lg:grid-cols-4">
                @foreach ($details as $label => $value)
                    <div
                        class="min-w-0 rounded-lg border border-border/60 bg-black/3 px-2.5 py-2 transition hover:bg-black/[0.05] sm:px-4 sm:py-3">
                        <dt class="text-[10px] font-medium uppercase tracking-wide text-muted sm:text-[11px]">
                            {{ $label }}
                        </dt>
                        <dd class="mt-0.5 truncate text-xs font-semibold sm:mt-1 sm:text-sm" title="{{ $value }}">
                            {{ $value ?: '—' }}
                        </dd>
                    </div>
                @endforeach
            </dl>

            {{-- Description --}}
            @if ($project->description)
                <div class="rounded-md border border-border/60 bg-black/3 hover:bg-black/[0.05]   px-4 py-3">
                    <h4 class="mb-1 flex items-center gap-1.5 text-[11px] font-medium uppercase tracking-wide text-muted">
                        <i class="fa-solid fa-align-left text-[10px]"></i> Description
                    </h4>
                    <p class="text-sm leading-relaxed text-muted">{{ $project->description }}</p>
                </div>
            @endif

            {{-- Meta footer --}}
            <footer class="flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-border pt-3 text-xs text-muted">
                <span class="inline-flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar"></i>
                    Created {{ $project->created_at->format('M d, Y') }}
                    @if ($project->creator)
                        by <span class="font-medium text-foreground">{{ $project->creator->name }}</span>
                    @endif
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <i class="fa-regular fa-clock"></i>
                    Updated {{ $project->updated_at->format('M d, Y h:i A') }}
                </span>
            </footer>
        </section>

        <section class="{{ $card }} flex flex-col gap-space-md">
            <header class="flex items-start gap-3">
                <span
                    class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-black/[0.04] text-xs text-muted">
                    <i class="fa-solid fa-shield-halved"></i>
                </span>
                <div class="flex flex-1 flex-wrap items-center gap-2">
                    <h3 class="text-sm font-semibold">Risk Assessments</h3>
                    <span class="rounded-full bg-black/[0.05] px-2 py-0.5 text-[11px] font-medium tabular-nums text-muted">
                        {{ $assessments->count() }}
                    </span>
                </div>
            </header>

            @if ($assessments->isEmpty())
                <div
                    class="mt-3 flex flex-1 flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-border px-3 py-6 text-center">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-black/5 text-muted">
                        <i class="fa-solid fa-clipboard-list text-sm"></i>
                    </span>
                    <p class="text-sm font-medium">No assessments yet</p>
                    <p class="text-xs text-muted">No risk assessments have been recorded for this project.</p>
                </div>
            @else
                {{-- Mobile: cards --}}
                <ul class="flex flex-col gap-3 md:hidden">
                    @foreach ($assessments as $a)
                        <li class="flex flex-col gap-3 rounded-md border border-border/60 bg-black/[0.02] p-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-medium uppercase tracking-wider text-muted">As of</span>
                                    <span class="text-xs font-semibold tabular-nums">
                                        {{ ($a->assessment_date ?? $a->created_at)->format('M d, Y') }}
                                    </span>
                                </div>

                                @if ($a->isClosed())
                                    <span class="inline-flex items-center gap-1 text-[11px] text-emerald-700">
                                        <i class="fa-solid fa-circle-check text-[10px]"></i> Recorded
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] text-amber-700">
                                        <i class="fa-regular fa-clock text-[10px]"></i> Pending
                                    </span>
                                @endif
                            </div>

                            <div
                                class="flex flex-col gap-1.5 border-t border-border/40 pt-3 sm:grid sm:grid-cols-3 sm:gap-2">
                                @foreach ($metricsFor($a) as $label => [$score, $level])
                                    <div
                                        class="flex items-center justify-between gap-2 sm:flex-col sm:items-start sm:justify-start">
                                        <span class="text-[11px] text-muted">{{ $label }}</span>
                                        <span
                                            class="inline-flex items-center whitespace-nowrap rounded-full px-2 py-0.5 text-[11px] font-semibold tabular-nums {{ $badgeFor($level) }}">
                                            {{ number_format($score, 1) }}% · {{ $level }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>

                            <div
                                class="grid gap-2 border-t border-border/40 pt-3 text-xs {{ $archived || $trashed ? 'grid-cols-1' : 'grid-cols-2' }}">
                                <a href="{{ route('risk-assessment.show', $a->id) }}"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-md border border-border px-3 py-2 font-medium text-blue-600 transition hover:bg-blue-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                                    <i class="fa-regular fa-eye text-[10px]"></i> View
                                </a>
                                @unless ($archived || $trashed)
                                    <x-delete-form :action="route('risk-assessment.delete', $a->id)" variant="block" title="Delete this assessment?"
                                        message="It can be restored from this page." />
                                @endunless
                            </div>
                        </li>
                    @endforeach
                </ul>

                {{-- Desktop: table --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-left text-xs">
                        <thead class="text-[10px] font-medium uppercase tracking-wider text-muted">
                            <tr class="border-b border-border">
                                <th class="whitespace-nowrap py-2 pr-3">As of</th>
                                <th class="whitespace-nowrap py-2 pr-3">Overall</th>
                                <th class="whitespace-nowrap py-2 pr-3">Disruption</th>
                                <th class="whitespace-nowrap py-2 pr-3">Cost overrun</th>
                                <th class="whitespace-nowrap py-2 pr-3">Outcome</th>
                                <th class="py-2"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border/40">
                            <x-table-skeleton :columns="6" :rows="4" />

                            @foreach ($assessments as $a)
                                <tr class="transition hover:bg-black/[0.02]">
                                    <td class="whitespace-nowrap py-2.5 pr-3 tabular-nums">
                                        {{ ($a->assessment_date ?? $a->created_at)->format('M d, Y') }}
                                    </td>

                                    @foreach ($metricsFor($a) as [$score, $level])
                                        <td class="py-2.5 pr-3">
                                            <span
                                                class="inline-flex items-center whitespace-nowrap rounded-full px-2 py-0.5 text-[11px] font-semibold tabular-nums {{ $badgeFor($level) }}">
                                                {{ number_format($score, 1) }}% · {{ $level }}
                                            </span>
                                        </td>
                                    @endforeach

                                    <td class="whitespace-nowrap py-2.5 pr-3">
                                        @if ($a->isClosed())
                                            <span class="inline-flex items-center gap-1 text-[11px] text-emerald-700">
                                                <i class="fa-solid fa-circle-check text-[10px]"></i> Recorded
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-[11px] text-amber-700">
                                                <i class="fa-regular fa-clock text-[10px]"></i> Pending
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-2.5 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('risk-assessment.show', $a->id) }}"
                                                class="inline-flex items-center gap-1 rounded-md border border-border px-2 py-1 font-medium text-blue-600 transition hover:bg-blue-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                                                <i class="fa-regular fa-eye text-[10px]"></i> View
                                            </a>
                                            @unless ($archived || $trashed)
                                                <x-delete-form :action="route('risk-assessment.delete', $a->id)" title="Delete this assessment?"
                                                    message="It can be restored from this page." />
                                            @endunless
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if ($deletedAssessments->isNotEmpty())
                <details class="group rounded-[20px] border border-border/60 bg-black/[0.02]">
                    <summary
                        class="flex cursor-pointer list-none items-center justify-between gap-2 px-3 py-2 text-xs font-medium text-muted transition hover:text-foreground [&::-webkit-details-marker]:hidden">
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-trash-can-arrow-up text-[10px]"></i>
                            Deleted assessments ({{ $deletedAssessments->count() }})
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] transition group-open:rotate-180"></i>
                    </summary>

                    <ul class="flex flex-col divide-y divide-border/40 border-t border-border/60 text-xs">
                        @foreach ($deletedAssessments as $a)
                            <li class="flex flex-wrap items-center justify-between gap-2 px-3 py-2">
                                <span class="min-w-0">
                                    <span
                                        class="tabular-nums">{{ ($a->assessment_date ?? $a->created_at)->format('M d, Y') }}</span>
                                    <span class="text-muted">·</span>
                                    <span class="font-medium tabular-nums">{{ number_format($a->overall_risk, 1) }}%
                                        {{ $a->overall_level }}</span>
                                    <span class="text-[11px] text-muted">
                                        (deleted {{ $a->deleted_at->format('M d, Y') }})
                                    </span>
                                </span>
                                @unless ($trashed)
                                    <form method="POST" action="{{ route('risk-assessment.restore', $a->id) }}">
                                        @csrf @method('PATCH')
                                        <button
                                            class="inline-flex items-center gap-1 rounded-md border border-border px-2 py-1 font-medium text-blue-600 transition hover:bg-blue-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                                            <i class="fa-solid fa-rotate-left text-[10px]"></i> Restore
                                        </button>
                                    </form>
                                @endunless
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </section>

        <section class="{{ $card }} flex flex-col gap-space-md">
            <header class="flex items-start gap-3">
                <span
                    class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-black/[0.04] text-xs text-muted">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </span>
                <div>
                    <h3 class="text-sm font-semibold">Project History</h3>
                    <p class="text-[11px] text-muted">Every create, edit, archive, delete and restore is recorded here.</p>
                </div>
            </header>

            <ol class="flex flex-col">
                @forelse ($histories as $h)
                    <li class="relative flex gap-3 pb-5 last:pb-0">
                        {{-- Connector line --}}
                        @unless ($loop->last)
                            <span class="absolute left-[4px] top-4 -bottom-1.5 w-px bg-border" aria-hidden="true"></span>
                        @endunless

                        {{-- Event dot --}}
                        <span
                            class="relative mt-1 h-[9px] w-[9px] shrink-0 rounded-full ring-4 ring-surface {{ $eventStyle[$h->event] ?? 'bg-gray-400' }}"
                            aria-hidden="true"></span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-0.5">
                                <p class="text-xs font-semibold">
                                    {{ $h->eventLabel() }}
                                    <span class="font-normal text-muted">
                                        by <span
                                            class="font-medium text-foreground">{{ $h->user?->name ?? 'System' }}</span>
                                    </span>
                                </p>
                                <time class="text-[11px] tabular-nums text-muted"
                                    datetime="{{ $h->created_at->toIso8601String() }}"
                                    title="{{ $h->created_at->format('M d, Y h:i:s A') }}">
                                    {{ $h->created_at->diffForHumans() }}
                                    <span class="hidden sm:inline">· {{ $h->created_at->format('M d, Y h:i A') }}</span>
                                </time>
                            </div>

                            @if ($h->description)
                                <p class="mt-0.5 text-xs text-muted">{{ $h->description }}</p>
                            @endif

                            @if ($h->changes)
                                <ul
                                    class="mt-2 flex flex-col divide-y divide-border/60 overflow-hidden rounded-md border border-border/60 bg-black/[0.03] text-[11px]">
                                    @foreach ($h->changes as $c)
                                        <li class="flex flex-wrap items-center gap-x-2 gap-y-1 px-2.5 py-1.5">
                                            <span
                                                class="w-full font-medium sm:w-28 sm:shrink-0">{{ $c['label'] }}</span>
                                            <span
                                                class="max-w-full truncate rounded bg-red-50 px-1.5 py-0.5 text-red-700 line-through"
                                                title="{{ $c['old'] ?? '—' }}">{{ $c['old'] ?? '—' }}</span>
                                            <i class="fa-solid fa-arrow-right text-[9px] text-muted"></i>
                                            <span
                                                class="max-w-full truncate rounded bg-emerald-50 px-1.5 py-0.5 font-medium text-emerald-700"
                                                title="{{ $c['new'] ?? '—' }}">{{ $c['new'] ?? '—' }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="flex flex-col items-center gap-1.5 py-6 text-center">
                        <i class="fa-regular fa-folder-open text-xl text-muted"></i>
                        <p class="text-xs text-muted">No history recorded yet.</p>
                    </li>
                @endforelse
            </ol>

            @if ($histories->hasPages())
                <div class="border-t border-border pt-3">
                    {{ $histories->links('components.ui.pagination') }}
                </div>
            @endif
        </section>
    </div>

    {{-- Delete confirmation dialog (safe to keep here; it is wrapped in @once.
         Move it to Layout.app once so every page gets it.) --}}
    <x-delete-confirm />
@endsection
