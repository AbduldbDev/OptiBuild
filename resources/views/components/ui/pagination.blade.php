@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-wrap items-center justify-between gap-2 text-xs">

        <p class="text-muted">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>

        <ul class="flex items-center gap-1">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <li aria-disabled="true">
                    <span
                        class="inline-flex size-7 items-center justify-center rounded-lg border border-border text-muted opacity-50">
                        <i class="fa-solid fa-chevron-left text-[10px]"></i>
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page"
                        class="inline-flex size-7 items-center justify-center rounded-lg border border-border transition hover:bg-black/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <i class="fa-solid fa-chevron-left text-[10px]"></i>
                    </a>
                </li>
            @endif

            {{-- Page numbers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li aria-disabled="true">
                        <span
                            class="inline-flex h-7 min-w-7 items-center justify-center px-1 text-muted">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li aria-current="page">
                                <span
                                    class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg bg-primary px-2 font-semibold text-white">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" aria-label="Go to page {{ $page }}"
                                    class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg border border-border px-2 font-medium transition hover:bg-black/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page"
                        class="inline-flex size-7 items-center justify-center rounded-lg border border-border transition hover:bg-black/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </li>
            @else
                <li aria-disabled="true">
                    <span
                        class="inline-flex size-7 items-center justify-center rounded-lg border border-border text-muted opacity-50">
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
