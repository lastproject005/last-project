<x-layouts.public title="Pengumuman" description="Pengumuman kegiatan, hari libur, dan informasi terbaru PKBM MESRA." body-class="bg-surface">
    <section class="bg-primary pb-16 pt-12">
        <div class="container-site">
            <span class="section-badge">Pengumuman</span>
            <h1 class="mt-4 text-3xl font-bold text-white md:text-[44px]">Info Terbaru {{ setting('site_name', 'PKBM MESRA') }}</h1>
            <p class="mt-3 max-w-[640px] text-base text-white/90">Kegiatan, hari libur, dan informasi penting. Aktifkan notifikasi agar langsung tahu saat ada pengumuman baru.</p>
            <div class="mt-6" x-data><button type="button" class="btn-accent h-12" @click="$dispatch('buka-notifikasi')"><x-icon name="bell" class="h-5 w-5" /> Aktifkan Notifikasi</button></div>
        </div>
    </section>
    <section class="py-12">
        <div class="container-site max-w-[860px] space-y-5">
            @forelse ($items as $p)
                <article id="p-{{ $p->id }}" class="scroll-mt-28 rounded-[22px] border border-line bg-white p-6 md:p-7">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-xl {{ $p->warna() }}"><x-icon :name="$p->ikon()" class="h-5 w-5" /></span>
                        <span class="badge {{ $p->warna() }}">{{ $p->label() }}</span>
                        <span class="text-xs text-ink-muted">{{ tanggal($p->created_at, 'l, j F Y') }}</span>
                    </div>
                    <h2 class="mt-4 text-xl font-bold text-navy md:text-2xl">{{ $p->judul }}</h2>
                    <p class="mt-3 whitespace-pre-line text-[15px] leading-7 text-ink">{{ $p->isi }}</p>
                    @if ($p->tautan)<a href="{{ $p->tautan }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:underline">Selengkapnya <x-icon name="external-link" class="h-4 w-4" /></a>@endif
                </article>
            @empty
                <div class="rounded-[22px] border border-dashed border-line bg-white px-6 py-16 text-center text-ink-soft"><x-icon name="bell" class="mx-auto h-10 w-10 text-ink-muted" /><p class="mt-3">Belum ada pengumuman.</p></div>
            @endforelse
            <div>{{ $items->links() }}</div>
        </div>
    </section>
</x-layouts.public>
