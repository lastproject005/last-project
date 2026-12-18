<x-layouts.public title="Galeri Kegiatan" description="Momen kebersamaan warga belajar, tutor, dan keluarga besar PKBM MESRA dalam kegiatan belajar, ujian, hingga perayaan.">
    <x-site.page-hero title="Galeri Kegiatan" subtitle="Momen kebersamaan warga belajar, tutor, dan keluarga besar PKBM MESRA dalam kegiatan belajar, ujian, hingga perayaan." :crumbs="['Galeri Kegiatan' => null]" />

    @php $lb = $items->getCollection()->map->toLightbox()->values(); @endphp
    <section class="bg-surface-soft pb-20 pt-9" x-data="lightbox(@js($lb))" @keydown.window="onKey($event)">
        <div class="container-site">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <nav class="no-scrollbar -mx-4 flex gap-2.5 overflow-x-auto px-4 lg:mx-0 lg:px-0" aria-label="Filter kategori galeri">
                    <a href="{{ route('public.galeri') }}" @class(['pill shrink-0', 'pill-active' => ! $aktif]) @if (! $aktif) aria-current="page" @endif>Semua <span class="{{ $aktif ? 'text-ink-soft' : 'text-white/75' }}">({{ $total }})</span></a>
                    @foreach ($kategori as $k)
                        <a href="{{ route('public.galeri', ['kategori' => $k->slug]) }}" @class(['pill shrink-0', 'pill-active' => $aktif?->is($k)]) @if ($aktif?->is($k)) aria-current="page" @endif>{{ $k->name }} <span class="{{ $aktif?->is($k) ? 'text-white/75' : 'text-ink-soft' }}">({{ $k->items_count }})</span></a>
                    @endforeach
                </nav>
                <p class="text-[13px] text-ink-soft">Menampilkan {{ $items->count() }} foto · klik foto untuk memperbesar</p>
            </div>

            @if ($items->isEmpty())
                <div class="mt-10 rounded-[22px] border border-dashed border-line bg-white px-6 py-16 text-center">
                    <x-icon name="image" class="mx-auto h-10 w-10 text-ink-muted" />
                    <p class="mt-3 font-semibold text-navy">Belum ada foto pada kategori ini.</p>
                </div>
            @else
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($items as $i => $item)
                        <button type="button" @click="show({{ $i }})" class="group rounded-[22px] border border-line bg-white p-2.5 text-left transition hover:-translate-y-0.5 hover:shadow-card">
                            <span class="relative block aspect-[355/230] overflow-hidden rounded-2xl">
                                @if ($item->image)
                                    <x-gambar :path="$item->image" :alt="$item->title" sizes="(min-width: 1024px) 355px, 50vw" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" />
                                @else
                                    <x-site.placeholder :tone="$item->id % 4" class="h-full w-full" />
                                @endif
                                <span class="badge absolute left-3 top-3 bg-white px-2.5 py-1.5 text-[11px] text-navy">{{ $item->category?->name }}</span>
                                <span class="absolute right-3 top-3 grid h-8 w-8 place-items-center rounded-full bg-navy text-accent"><x-icon name="maximize" class="h-3.5 w-3.5" /></span>
                            </span>
                            <span class="block px-2 pb-2 pt-4">
                                <span class="block text-lg font-bold text-navy">{{ $item->title }}</span>
                                <span class="mt-1 block text-[13px] text-ink-soft">{{ tanggal($item->taken_at) }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
                <div class="mt-10">{{ $items->links() }}</div>
            @endif
        </div>

        {{-- Lightbox (FR-G03, desain Group 20) --}}
        <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-[70] overflow-y-auto bg-[#F5F8FF]/80 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Pratinjau foto">
            <div class="flex min-h-full items-center justify-center p-3 md:p-10" @click.self="close()">
                <div class="relative w-full max-w-[1120px] rounded-[26px] bg-white p-3 shadow-2xl md:p-4" @touchstart="touchStart($event)" @touchend="touchEnd($event)">
                    <button type="button" @click="close()" class="absolute -right-2 -top-3 z-10 grid h-12 w-12 place-items-center rounded-full border-2 border-white bg-navy text-white shadow md:-right-4 md:-top-4" aria-label="Tutup"><x-icon name="x" class="h-5 w-5" stroke="2.5" /></button>
                    <div class="relative aspect-[4/3] overflow-hidden rounded-[18px] md:aspect-[1088/600]">
                        <template x-if="items[index]?.image"><img :src="items[index].image" :alt="items[index].title" class="h-full w-full bg-navy object-contain"></template>
                        <template x-if="!items[index]?.image">
                            <div class="relative h-full w-full overflow-hidden" :class="['bg-primary','bg-accent','bg-navy','bg-[#DCE6FF]'][items[index]?.tone ?? 0]">
                                <span class="absolute -bottom-[35%] -right-[8%] aspect-square w-[50%] rounded-full" :class="['bg-accent','bg-white','bg-primary','bg-white'][items[index]?.tone ?? 0]"></span>
                                <span class="absolute inset-0 grid place-items-center"><x-icon name="image" class="h-24 w-24 text-white" stroke="1.5" /></span>
                            </div>
                        </template>
                        <button type="button" @click="prev()" class="absolute left-3 top-1/2 grid h-12 w-12 -translate-y-1/2 place-items-center rounded-full bg-white text-navy shadow md:left-4" aria-label="Foto sebelumnya"><x-icon name="chevron-left" class="h-5 w-5" /></button>
                        <button type="button" @click="next()" class="absolute right-3 top-1/2 grid h-12 w-12 -translate-y-1/2 place-items-center rounded-full text-navy md:right-4" :class="items[index]?.image ? 'bg-white shadow' : ''" aria-label="Foto berikutnya"><x-icon name="chevron-right" class="h-5 w-5" /></button>
                        <span class="absolute bottom-4 left-4 rounded-full bg-navy px-3 py-1.5 text-xs font-bold text-white" x-text="(index + 1) + ' / ' + items.length"></span>
                    </div>
                    <div class="px-2 pb-2 pt-4">
                        <p class="flex items-center gap-3"><span class="badge bg-primary-100 text-primary" x-text="items[index]?.category"></span><span class="text-[13px] text-ink-soft" x-text="items[index]?.date"></span></p>
                        <h2 class="mt-2 text-xl font-bold text-navy md:text-2xl" x-text="items[index]?.title"></h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
