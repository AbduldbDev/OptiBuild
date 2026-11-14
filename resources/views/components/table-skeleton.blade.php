@props([
    'columns' => 5,
    'rows' => 5,
])

@php
    $columns = max(1, (int) $columns);
    $rows = max(1, (int) $rows);

    $widths = [96, 84, 72, 60, 88, 76, 68, 92, 80, 64];
@endphp

@foreach (range(1, $rows) as $row)
    <tr data-table-skeleton aria-hidden="true">
        @foreach (range(1, $columns) as $col)
            <td class="py-4 {{ $loop->first || $loop->last ? 'px-6' : 'px-4' }}">
                <div class="h-3 max-w-[140px] rounded-full bg-surface-container animate-pulse"
                    style="width: {{ $widths[($col + $row) % count($widths)] }}%"></div>
            </td>
        @endforeach
    </tr>
@endforeach

@once
    <script src="{{ asset('/js/table/skeleton.js') }}"></script>
@endonce
