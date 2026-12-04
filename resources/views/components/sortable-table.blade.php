@props([
    'columns' => [],
    'perPage' => 10,
    'perPageOptions' => [5, 10, 25, 50],
    'searchable' => true,
    'searchPlaceholder' => 'Search…',
    'empty' => 'No results found.',
    'skeleton' => true,
    'skeletonRows' => 5,
    'mobileCards' => true,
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
    // Mobile card layout (below the sm breakpoint)
    $tableClasses = !$mobileCards
        ? []
        : [
            // Layout
            'max-sm:block max-sm:[&_tbody]:block max-sm:[&_tbody]:p-3',

            // Header is hidden, sorting uses the dropdown
            'max-sm:[&_thead]:hidden!',

            // Rows become cards
            'max-sm:[&_tbody_tr:not(.hidden):not([hidden])]:block max-sm:[&_tbody_tr]:mb-3 max-sm:[&_tbody_tr:last-child]:mb-0',
            'max-sm:[&_tbody_tr]:px-4 max-sm:[&_tbody_tr]:py-2 max-sm:[&_tbody_tr]:border max-sm:[&_tbody_tr]:border-border max-sm:[&_tbody_tr]:rounded-2xl',

            // Cells
            'max-sm:[&_tbody_td:not(.hidden):not([hidden])]:flex max-sm:[&_tbody_td]:items-center max-sm:[&_tbody_td]:justify-end max-sm:[&_tbody_td]:gap-2',
            'max-sm:[&_tbody_td]:w-auto! max-sm:[&_tbody_td]:min-w-0 max-sm:[&_tbody_td]:px-0! max-sm:[&_tbody_td]:py-2! max-sm:[&_tbody_td]:text-right max-sm:[&_tbody_td]:wrap-anywhere',
            'max-sm:[&_tbody_td[colspan]]:justify-center! max-sm:[&_tbody_td[colspan]]:text-center! max-sm:[&_tbody_td[colspan]]:before:hidden!',

            // Label style
            'max-sm:[&_tbody_td]:before:mr-auto max-sm:[&_tbody_td]:before:pr-3 max-sm:[&_tbody_td]:before:shrink-0 max-sm:[&_tbody_td]:before:text-left',
            'max-sm:[&_tbody_td]:before:uppercase max-sm:[&_tbody_td]:before:tracking-wider max-sm:[&_tbody_td]:before:text-[11px] max-sm:[&_tbody_td]:before:font-semibold max-sm:[&_tbody_td]:before:text-text-muted',

            // Label text per column, written out in full so Tailwind detects them (max 12)
            'max-sm:[&_tbody_td:not([colspan]):nth-child(1)]:before:content-[var(--lt-label-1)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(2)]:before:content-[var(--lt-label-2)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(3)]:before:content-[var(--lt-label-3)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(4)]:before:content-[var(--lt-label-4)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(5)]:before:content-[var(--lt-label-5)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(6)]:before:content-[var(--lt-label-6)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(7)]:before:content-[var(--lt-label-7)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(8)]:before:content-[var(--lt-label-8)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(9)]:before:content-[var(--lt-label-9)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(10)]:before:content-[var(--lt-label-10)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(11)]:before:content-[var(--lt-label-11)]',
            'max-sm:[&_tbody_td:not([colspan]):nth-child(12)]:before:content-[var(--lt-label-12)]',
        ];

    $labelVars = $columns
        ->map(fn($c, $i) => '--lt-label-' . ($i + 1) . ': "' . addcslashes($c['label'], '"\\') . '";')
        ->implode(' ');
@endphp

<div data-live-table data-per-page="{{ $perPage }}"
    {{ $attributes->merge(['style' => $labelVars, 'class' => 'bg-surface rounded-[20px] shadow-[0_4px_20px_rgba(23,69,121,0.06)] overflow-hidden']) }}>

    @if ($searchable)
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm p-4 border-b border-border/60">

            <x-form.input data-lt-search name="name" type="text" placeholder="{{ $searchPlaceholder }}"
                wrapper-class="w-full md:w-75 " />

        </div>
    @endif

    @if ($mobileCards && $columns->contains('sortable', true))
        <div class="sm:hidden p-4 border-b border-border/60">
            <label class="flex items-center gap-2 font-caption text-caption text-text-muted">
                <span class="shrink-0">Sort by</span>
                <select data-lt-sort
                    class="w-full h-10 px-3 rounded-lg bg-surface-container-lowest border border-border text-text-primary font-body-md text-[13px] focus:outline-none focus:ring-1 focus:border-primary focus:ring-primary transition-colors">
                    <option value="" disabled selected>Select…</option>
                    @foreach ($columns as $i => $col)
                        @if ($col['sortable'])
                            <option value="{{ $i }}:ascending">{{ $col['label'] }} ▲</option>
                            <option value="{{ $i }}:descending">{{ $col['label'] }} ▼</option>
                        @endif
                    @endforeach
                </select>
            </label>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table @class(['w-full text-left border-collapse', ...$tableClasses])>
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
    <script>
        // Mobile sort dropdown: clicks the hidden header until it reaches the chosen direction
        document.addEventListener('change', (e) => {
            const select = e.target.closest('[data-lt-sort]');
            if (!select) return;

            const [index, direction] = select.value.split(':');
            const th = select.closest('[data-live-table]').querySelectorAll('thead th')[index];

            for (let i = 0; i < 3 && th.getAttribute('aria-sort') !== direction; i++) {
                th.click();
            }
        });
    </script>
@endonce
