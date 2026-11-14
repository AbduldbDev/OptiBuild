@props([
    'columns' => [],
    'perPage' => 10,
    'perPageOptions' => [5, 10, 25, 50],
    'searchable' => true,
    'searchPlaceholder' => 'Search…',
    'empty' => 'No results found.',
    'skeleton' => true,
    'skeletonRows' => 5,
])

@php
    $columns = collect($columns)
        ->map(
            fn($c) => array_merge(
                [
                    'label' => '',
                    'class' => 'px-4',
                    'align' => 'left',
                    'sortable' => true,
                    'searchable' => true,
                ],
                $c,
            ),
        )
        ->values();

    $perPageOptions = collect($perPageOptions)->push($perPage)->unique()->sort()->values();
@endphp

<div data-live-table data-per-page="{{ $perPage }}"
    {{ $attributes->merge(['class' => 'bg-surface rounded-[20px] shadow-[0_4px_20px_rgba(23,69,121,0.06)] overflow-hidden']) }}>

    @if ($searchable)
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm p-4 border-b border-border/60">

            <x-form.input data-lt-search name="name" type="text" placeholder="{{ $searchPlaceholder }}"
                wrapper-class="w-full md:w-75 " />

        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr
                    class="bg-surface-container-low text-text-muted font-overline text-overline uppercase tracking-wider">
                    @foreach ($columns as $col)
                        <th @if ($col['sortable']) data-sortable tabindex="0" aria-sort="none" @endif
                            @unless ($col['searchable']) data-nosearch @endunless
                            class="py-4 {{ $col['class'] }} {{ $col['align'] === 'right' ? 'text-right' : '' }} {{ $col['sortable'] ? 'cursor-pointer select-none hover:text-text-primary' : '' }}">
                            <span
                                class="inline-flex items-center gap-1.5 {{ $col['align'] === 'right' ? 'justify-end' : '' }}">
                                {{ $col['label'] }}
                                @if ($col['sortable'])
                                    <span class="inline-flex flex-col text-[8px] leading-2.25" aria-hidden="true">
                                        <span data-asc class="opacity-30">▲</span>
                                        <span data-desc class="opacity-30">▼</span>
                                    </span>
                                @endif
                            </span>
                        </th>
                    @endforeach
                </tr>
            </thead>

            <tbody class="divide-y divide-border/60 font-body-md text-body-md">
                @if ($skeleton)
                    <x-table-skeleton :columns="$columns->count()" :rows="$skeletonRows" />
                @endif

                {{ $slot }}

                <tr data-empty class="hidden">
                    <td colspan="{{ $columns->count() }}"
                        class="py-10 px-6 text-center text-text-muted font-caption text-caption">
                        {{ $empty }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="flex flex-col sm:flex-row items-center justify-between gap-space-sm p-4 border-t border-border/60">
        <p data-lt-info class="font-caption text-caption text-text-muted" aria-live="polite"></p>
        <nav data-lt-pages aria-label="Pagination" class="flex flex-wrap items-center gap-1"></nav>

        <label class="flex items-center gap-2 font-caption text-caption text-text-muted">
            Rows
            <select data-lt-per-page
                class="h-10 px-3 rounded-lg bg-surface-container-lowest border border-border text-text-primary font-body-md text-[13px] focus:outline-none focus:ring-1 focus:border-primary focus:ring-primary transition-colors">
                @foreach ($perPageOptions as $opt)
                    <option value="{{ $opt }}" @selected($opt == $perPage)>{{ $opt }}</option>
                @endforeach
            </select>
        </label>
    </div>
</div>

@once
    <script src="{{ asset('/js/table/main.js') }}"></script>
@endonce
