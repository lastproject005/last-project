@props(['title' => null, 'padding' => true])
<section {{ $attributes->merge(['class' => 'rounded-[20px] border border-line bg-white'.($padding ? '' : ' overflow-hidden')]) }}>
    @if ($title || isset($actions))
        <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-2 border-b border-line px-5 py-4">
            <h3 class="text-[15px] font-bold text-navy">{{ $title }}</h3>
            {{ $actions ?? '' }}
        </div>
    @endif
    <div @class(['p-5' => $padding])>{{ $slot }}</div>
</section>
