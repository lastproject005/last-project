<x-layouts.admin title="Alasan Memilih">
    <x-admin.page-header title="Alasan Memilih PKBM MESRA" subtitle="Tampil di halaman utama. Seret untuk mengubah urutan; nomor mengikuti urutan.">
        <x-slot:actions><a href="{{ route('admin.konten.alasan.create') }}" class="btn-primary h-11"><x-icon name="plus" class="h-4 w-4" /> Tambah Alasan</a></x-slot:actions>
    </x-admin.page-header>
    <x-admin.card :padding="false">
        <div x-data="sortable(@js(route('admin.konten.alasan.urutan')))">
            <p class="flex h-9 items-center justify-end gap-2 border-b border-line px-4 text-xs text-ink-soft"><span x-show="saving">Menyimpan urutan…</span><span x-show="saved" x-cloak class="text-success-dark">Urutan tersimpan ✓</span></p>
            <ul x-ref="list" class="divide-y divide-line">
                @forelse ($reasons as $a)
                    <li data-id="{{ $a->id }}" draggable="true" @dragstart="start($event, {{ $a->id }})" @dragover="over($event)" @drop="drop($event, {{ $a->id }})" class="flex flex-wrap items-start gap-3 bg-white px-4 py-3.5 md:flex-nowrap">
                        <span class="mt-0.5 hidden cursor-grab md:block text-ink-muted" title="Seret"><x-icon name="grip" class="h-5 w-5" /></span>
                        <x-admin.urutkan :id="$a->id" />
                        <span data-order class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-primary-100 text-sm font-bold text-primary">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="min-w-[60%] flex-1 md:min-w-0"><p class="font-semibold text-navy">{{ $a->title }}</p><p class="mt-0.5 text-sm text-ink-soft">{{ $a->description }}</p></div>
                        <div class="ml-auto whitespace-nowrap"><x-admin.edit-link :href="route('admin.konten.alasan.edit', $a)" /><x-admin.delete :action="route('admin.konten.alasan.destroy', $a)" /></div>
                    </li>
                @empty
                    <li><x-admin.empty text="Belum ada data." icon="award" /></li>
                @endforelse
            </ul>
        </div>
    </x-admin.card>
</x-layouts.admin>
