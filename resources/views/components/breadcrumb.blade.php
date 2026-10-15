
@props(['items' => []])

<nav aria-label="Breadcrumb" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-1 font-caption text-caption text-text-muted">
        @foreach ($items as $item)
            <li class="flex items-center gap-1">
                @unless ($loop->first)
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                @endunless

                @if (! $loop->last && ! empty($item['url']))
                    <a href="{{ $item['url'] }}" class="hover:text-primary-light hover:underline transition-colors">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span @if ($loop->last) aria-current="page" @endif
                        class="{{ $loop->last ? 'text-text-primary font-semibold' : '' }}">
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>