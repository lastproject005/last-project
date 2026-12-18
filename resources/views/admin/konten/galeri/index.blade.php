<x-layouts.admin title="Galeri">
    <x-admin.page-header title="Galeri Kegiatan" subtitle="Foto ditandai “Beranda” tampil di bagian Galeri halaman utama (1 besar + 4 kecil).">
        <x-slot:actions><a href="{{ route('admin.konten.galeri.create') }}" class="btn-primary h-11"><x-icon name="plus" class="h-4 w-4" /> Tambah Foto</a></x-slot:actions>
    </x-admin.page-header>
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.konten.galeri.index') }}" @class(['pill min-h-[38px] text-xs', 'pill-active' => ! request('kategori')])>Semua</a>
        @foreach ($categories as $c)<a href="{{ route('admin.konten.galeri.index', ['kategori' => $c->id]) }}" @class(['pill min-h-[38px] text-xs', 'pill-active' => request('kategori') == $c->id])>{{ $c->name }}</a>@endforeach
    </div>
    @if ($items->isEmpty())
        <x-admin.card><x-admin.empty text="Belum ada foto." icon="image" /></x-admin.card>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($items as $g)
                <div class="overflow-hidden rounded-[18px] border border-line bg-white">
                    @if ($g->image)<img src="{{ media_url($g->thumbnail ?: $g->image) }}" alt="" class="aspect-[4/3] w-full object-cover" loading="lazy">@else<x-site.placeholder :tone="$g->id % 4" class="aspect-[4/3] w-full" />@endif
                    <div class="p-4">
                        <p class="font-semibold text-navy">{{ $g->title }}</p>
                        <p class="mt-0.5 text-xs text-ink-soft">{{ $g->category?->name }} · {{ tanggal($g->taken_at, 'j M Y') }} · urutan {{ $g->sort_order }}</p>
                        @if ($g->show_on_home)<span class="badge mt-2 bg-accent text-navy">Beranda</span>@endif
                        <div class="mt-2 flex justify-end"><x-admin.edit-link :href="route('admin.konten.galeri.edit', $g)" /><x-admin.delete :action="route('admin.konten.galeri.destroy', $g)" /></div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-5">{{ $items->links() }}</div>
    @endif
</x-layouts.admin>
