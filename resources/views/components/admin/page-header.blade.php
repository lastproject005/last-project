@props(['title', 'subtitle' => null])
<div {{ $attributes->merge(['class' => 'mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div>
        <h2 class="text-xl font-bold text-navy md:text-2xl">{{ $title }}</h2>
        @if ($subtitle)<p class="mt-1 text-sm text-ink-soft">{{ $subtitle }}</p>@endif
    </div>
    @isset($actions)<div class="flex flex-wrap gap-2.5">{{ $actions }}</div>@endisset
</div>
