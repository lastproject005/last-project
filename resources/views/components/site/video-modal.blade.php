{{-- Modal video testimoni (FR-H07, desain Desktop - 10). Dibuka via $store.video.show(data) --}}
<div x-data x-cloak x-show="$store.video.open" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @keydown.escape.window="$store.video.close()"
     class="fixed inset-0 z-[70] overflow-y-auto bg-[#0B1B3A]/95" role="dialog" aria-modal="true" aria-label="Video testimoni">
    <button type="button" @click="$store.video.close()" class="fixed right-4 top-4 z-10 grid h-12 w-12 place-items-center rounded-full bg-accent text-navy shadow-lg md:right-7 md:top-6 md:h-12 md:w-12" aria-label="Tutup video">
        <x-icon name="x" class="h-6 w-6" stroke="2.5" />
    </button>
    <div class="flex min-h-full items-center justify-center px-4 py-20 md:py-10" @click.self="$store.video.close()">
        <div class="grid w-full max-w-[1280px] items-center gap-8 md:gap-10"
             :class="$store.video.item.portrait ? 'md:grid-cols-[minmax(0,440px)_minmax(0,1fr)]' : 'lg:grid-cols-[minmax(0,1fr)_320px]'">
            <div class="mx-auto w-full overflow-hidden rounded-[28px] border border-white/10 bg-[#0E1E40] shadow-2xl"
                 :class="$store.video.item.portrait ? 'max-w-[440px]' : 'max-w-[960px]'">
                <div class="flex items-center gap-3 px-4 py-3.5">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-white text-[10px] font-bold text-navy">PM</span>
                    <div class="flex-1"><p class="text-sm font-semibold text-white">pkbmmesra</p><p class="text-[11px] text-white/70"><span x-text="$store.video.item.portrait ? 'Reels' : 'Video'"></span> · <span x-text="$store.video.item.views"></span> ditonton</p></div>
                    <x-icon x-show="$store.video.item.portrait" name="instagram" class="h-5 w-5 text-white" />
                    <x-icon x-show="!$store.video.item.portrait" name="youtube" class="h-5 w-5 text-white" />
                </div>
                <div class="relative bg-[#0B1B3A]" :class="$store.video.item.portrait ? 'aspect-[9/14]' : 'aspect-video'">
                    <template x-if="$store.video.open && $store.video.item.embed">
                        <iframe :src="$store.video.item.embed" class="absolute inset-0 h-full w-full" allow="autoplay; encrypted-media; picture-in-picture; fullscreen; clipboard-write" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen title="Video testimoni"></iframe>
                    </template>
                    <template x-if="!$store.video.item.embed">
                        <div class="absolute inset-0 grid place-items-center text-center">
                            <div>
                                <span class="mx-auto grid h-24 w-24 place-items-center rounded-full border-[3px] border-accent bg-[#2A3550] text-3xl font-bold text-white" x-text="$store.video.item.initials"></span>
                                <p class="mt-3 text-sm font-semibold text-white/90">Video <span x-text="$store.video.item.platform"></span></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
            <div class="text-white">
                <div class="flex flex-wrap gap-2">
                    <span class="badge bg-accent px-3 py-1.5 text-xs text-navy" x-text="$store.video.item.platform"></span>
                    <span class="badge bg-white/15 px-3 py-1.5 text-xs text-white"><span x-text="$store.video.item.views"></span>&nbsp;ditonton</span>
                </div>
                <p class="mt-4 text-xs font-semibold text-accent" x-text="$store.video.item.program"></p>
                <h2 class="mt-2 text-2xl font-bold leading-tight text-white md:text-[26px]" x-text="$store.video.item.title"></h2>
                <p class="mt-4 text-[15px] leading-7 text-white/85">“<span x-text="$store.video.item.quote"></span>”</p>
                <div class="mt-5 flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-primary text-sm font-bold" x-text="$store.video.item.initials"></span>
                    <div><p class="font-bold" x-text="$store.video.item.name"></p><p class="text-xs text-white/70" x-text="$store.video.item.year"></p></div>
                </div>
                <a x-show="$store.video.item.url" :href="$store.video.item.url" target="_blank" rel="noopener" class="mt-6 inline-flex min-h-[44px] items-center gap-2 rounded-lg px-1 text-sm font-semibold text-white hover:text-accent">
                    Lihat di <span x-text="$store.video.item.platform"></span> <x-icon name="external-link" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </div>
</div>
