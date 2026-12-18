@props(['t', 'i' => 0, 'besar' => false])
@php $bg = ['bg-primary', 'bg-navy', 'bg-[#1E3A8A]'][$i % 3]; @endphp
<article data-slide {{ $attributes->merge(['class' => 'flex shrink-0 snap-start flex-col overflow-hidden rounded-[22px] border border-line bg-white '.($besar ? 'w-[92%] md:w-[calc(50%-10px)]' : 'w-[86%] sm:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)]')]) }}>
    <button type="button" @click="$store.video.show(@js($t->toModal()))" class="group/video relative block {{ $besar ? 'min-h-[300px] px-6 pb-6 pt-5 md:min-h-[380px]' : 'min-h-[232px] px-4 pb-4 pt-4' }} text-left {{ $bg }}" aria-label="Putar video {{ $t->title }}">
        @if ($t->thumbnail)
            <x-gambar :path="$t->thumbnail" sizes="(min-width: 1024px) 380px, 86vw" class="absolute inset-0 h-full w-full object-cover opacity-40 transition duration-700 group-hover/video:scale-105 group-hover/video:opacity-55" />
        @endif
        <span class="relative flex items-center justify-between">
            <span class="badge bg-white px-3 py-1.5 text-xs text-navy">{{ $t->platformLabel() }}</span>
            <span class="badge {{ $i % 3 === 1 ? 'bg-transparent' : 'bg-navy/80' }} px-3 py-1.5 text-xs text-white">{{ number_format($t->view_count, 0, ',', '.') }} ditonton</span>
        </span>
        <span class="relative mx-auto {{ $besar ? 'mt-12 h-24 w-24 md:mt-16' : 'mt-5 h-16 w-16' }} grid place-items-center rounded-full bg-accent text-navy shadow-lg transition duration-300 group-hover/video:scale-110">
            <span class="absolute inset-0 animate-ping rounded-full bg-accent/60" aria-hidden="true"></span>
            <x-icon name="play" class="relative {{ $besar ? 'h-9 w-9' : 'h-5 w-5' }} fill-current" />
        </span>
        <span class="relative {{ $besar ? 'mt-10 text-sm' : 'mt-6 text-xs' }} block font-semibold text-accent">Alumni {{ $t->program?->fullName() ?? 'PKBM MESRA' }}</span>
        <span class="relative mt-1 block {{ $besar ? 'text-xl leading-7 md:text-2xl' : 'text-[17px] leading-6' }} font-bold text-white">{{ $t->title }}</span>
    </button>
    <div class="flex flex-1 flex-col p-5">
        <p class="line-clamp-2 text-sm leading-6 text-[#333]">“{{ $t->quote }}”</p>
        <div class="mt-4 flex items-center justify-between gap-3">
            <div class="flex min-w-0 items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-primary-100 text-xs font-bold text-primary">{{ $t->initials() }}</span>
                <div class="min-w-0"><p class="text-sm font-bold text-navy">{{ $t->name }}</p>@if ($t->graduation_year)<p class="text-xs text-ink-muted">Lulusan {{ $t->graduation_year }}</p>@endif</div>
            </div>
            <button type="button" @click="$store.video.show(@js($t->toModal()))" class="btn-primary btn-sm h-10 shrink-0 rounded-lg px-3.5">Putar Video</button>
        </div>
    </div>
</article>
