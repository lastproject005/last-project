@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="grid h-11 w-11 place-items-center rounded-xl border border-line text-[#B4BCCB]" aria-disabled="true"><x-icon name="chevron-left" class="h-4 w-4" /></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid h-11 w-11 place-items-center rounded-xl border border-line bg-white text-navy hover:border-primary" aria-label="Sebelumnya"><x-icon name="chevron-left" class="h-4 w-4" /></a>
        @endif
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1 text-ink-soft">…</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="grid h-11 min-w-[44px] place-items-center rounded-xl bg-primary px-3 text-sm font-semibold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="grid h-11 min-w-[44px] place-items-center rounded-xl border border-line bg-white px-3 text-sm font-semibold text-navy hover:border-primary">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid h-11 w-11 place-items-center rounded-xl border border-line bg-white text-navy hover:border-primary" aria-label="Berikutnya"><x-icon name="chevron-right" class="h-4 w-4" /></a>
        @else
            <span class="grid h-11 w-11 place-items-center rounded-xl border border-line text-[#B4BCCB]" aria-disabled="true"><x-icon name="chevron-right" class="h-4 w-4" /></span>
        @endif
    </nav>
@endif
