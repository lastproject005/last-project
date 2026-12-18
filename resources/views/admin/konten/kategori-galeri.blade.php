<x-layouts.admin title="Kategori Galeri">
    <x-admin.page-header title="Kategori Galeri" subtitle="Dipakai sebagai filter pill di halaman Galeri." />
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">
        <x-admin.card :padding="false">
            <ul class="divide-y divide-line">
                @forelse ($categories as $c)
                    <li x-data="{ edit: false }" class="px-4 py-3">
                        <div x-show="!edit" class="flex items-center justify-between gap-3">
                            <div><p class="font-semibold text-navy">{{ $c->name }}</p><p class="text-xs text-ink-soft">{{ $c->items_count }} foto · urutan {{ $c->sort_order }}</p></div>
                            <div class="whitespace-nowrap"><button type="button" @click="edit = true" class="inline-flex min-h-[36px] items-center gap-1.5 rounded-lg px-2.5 text-xs font-semibold text-primary hover:bg-primary-50"><x-icon name="pencil" class="h-3.5 w-3.5" /> Ubah</button><x-admin.delete :action="route('admin.konten.kategori-galeri.destroy', $c)" /></div>
                        </div>
                        <form x-show="edit" x-cloak method="POST" action="{{ route('admin.konten.kategori-galeri.update', $c) }}" class="flex flex-wrap gap-2">
                            @csrf @method('PUT')
                            <input name="name" value="{{ $c->name }}" class="input h-10 flex-1 text-sm" aria-label="Nama" required>
                            <input type="number" name="sort_order" value="{{ $c->sort_order }}" class="input h-10 w-24 text-sm" aria-label="Urutan">
                            <button class="btn-primary btn-sm h-10">Simpan</button><button type="button" @click="edit = false" class="btn-outline btn-sm h-10">Batal</button>
                        </form>
                    </li>
                @empty
                    <li><x-admin.empty text="Belum ada kategori." /></li>
                @endforelse
            </ul>
        </x-admin.card>
        <x-admin.card title="Tambah Kategori">
            <form method="POST" action="{{ route('admin.konten.kategori-galeri.store') }}" class="space-y-4">@csrf<x-admin.field label="Nama" name="name" required /><button class="btn-primary h-11 w-full">Tambah</button></form>
        </x-admin.card>
    </div>
</x-layouts.admin>
