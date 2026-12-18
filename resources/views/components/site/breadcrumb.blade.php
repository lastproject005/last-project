@props(['items' => [], 'light' => false])
<nav aria-label="Breadcrumb" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-1.5 text-[13px] {{ $light ? 'text-white/80' : 'text-ink-soft' }}">
        <li><a href="{{ route('public.beranda') }}" class="{{ $light ? 'hover:text-white' : 'hover:text-primary' }}">Beranda</a></li>
        @foreach ($items as $label => $url)
            <li aria-hidden="true">›</li>
            <li>
                @if ($url)
                    <a href="{{ $url }}" class="{{ $light ? 'hover:text-white' : 'hover:text-primary' }}">{{ $label }}</a>
                @else
                    <span class="font-semibold {{ $light ? 'text-white' : 'text-navy' }}" aria-current="page">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
