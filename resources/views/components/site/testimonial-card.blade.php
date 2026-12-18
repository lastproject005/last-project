@props(['t'])
<article data-slide {{ $attributes->merge(['class' => 'flex w-[86%] shrink-0 snap-start flex-col rounded-[22px] bg-white p-6 sm:w-[calc(50%-10px)] lg:w-[calc(33.333%-14px)]']) }}>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex text-accent" aria-label="Rating {{ $t->rating }} dari 5">
            @for ($i = 0; $i < 5; $i++)
                <x-icon name="star" class="h-[18px] w-[18px] {{ $i < $t->rating ? 'fill-current' : 'text-line' }}" stroke="1.5" />
            @endfor
        </div>
        <div class="flex gap-1.5">
            <span class="badge whitespace-nowrap bg-[#EEF1F6] text-ink-soft">{{ number_format($t->view_count, 0, ',', '.') }} dilihat</span>
            <span class="badge bg-primary-100 text-primary">{{ $t->platformLabel() }}</span>
        </div>
    </div>
    <blockquote class="mt-5 flex-1 text-[14px] leading-6 text-[#333]">“{{ $t->quote }}”</blockquote>
    @if ($t->video_url || $t->title)
        <button type="button" @click="$store.video.show(@js($t->toModal()))" class="mt-5 flex min-h-[56px] w-full items-center gap-3 rounded-xl bg-cream px-3 text-left">
            <span class="grid h-9 w-9 place-items-center rounded-full bg-accent text-navy"><x-icon name="play" class="h-3.5 w-3.5 fill-current" /></span>
            <span class="flex-1 text-sm font-semibold text-navy">{{ $t->platform === 'instagram' ? 'Lihat Cerita Instagram' : 'Tonton Video Cerita' }}</span>
            <span class="text-xs font-bold text-[#B8860B]">Putar →</span>
        </button>
    @endif
    <div class="mt-4 flex items-center gap-3 border-t border-line pt-4">
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-primary text-sm font-bold text-white">{{ $t->initials() }}</span>
        <div class="min-w-0">
            <p class="flex items-center gap-1.5 text-[15px] font-bold text-navy">{{ $t->name }} <x-icon name="badge-check" class="h-4 w-4 fill-primary text-white" /></p>
            <p class="text-sm font-semibold text-primary">Alumni {{ $t->program?->fullName() ?? 'PKBM MESRA' }}</p>
            @if ($t->graduation_year)<p class="text-xs text-ink-muted">Lulusan {{ $t->graduation_year }}</p>@endif
        </div>
    </div>
</article>
