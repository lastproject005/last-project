<x-layouts.admin title="FAQ">
    <x-admin.page-header title="Pertanyaan Umum (FAQ)" subtitle="Seret baris atau tekan panah untuk mengubah urutan — tersimpan otomatis.">
        <x-slot:actions><a href="{{ route('admin.konten.faq.create') }}" class="btn-primary h-11"><x-icon name="plus" class="h-4 w-4" /> Tambah FAQ</a></x-slot:actions>
    </x-admin.page-header>
    <x-admin.card :padding="false">
        <div x-data="sortable(@js(route('admin.konten.faq.urutan')))">
            <p class="flex h-9 items-center justify-end gap-2 border-b border-line px-4 text-xs text-ink-soft"><span x-show="saving">Menyimpan urutan…</span><span x-show="saved" x-cloak class="text-success-dark">Urutan tersimpan ✓</span></p>
            <ul x-ref="list" class="divide-y divide-line">
                @forelse ($faqs as $f)
                    <li data-id="{{ $f->id }}" draggable="true" @dragstart="start($event, {{ $f->id }})" @dragover="over($event)" @drop="drop($event, {{ $f->id }})" class="flex flex-wrap items-start gap-3 bg-white px-4 py-3.5 md:flex-nowrap">
                        <span class="mt-0.5 hidden cursor-grab md:block text-ink-muted" title="Seret"><x-icon name="grip" class="h-5 w-5" /></span>
                        <x-admin.urutkan :id="$f->id" />
                        <span data-order class="mt-0.5 w-7 text-sm font-bold text-primary">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="min-w-[60%] flex-1 md:min-w-0">
                            <p class="font-semibold text-navy">{{ $f->question }} @unless ($f->is_active)<span class="badge ml-1 bg-[#EEF1F6] text-ink-soft">Disembunyikan</span>@endunless</p>
                            <p class="mt-1 line-clamp-2 text-sm text-ink-soft">{{ $f->answer }}</p>
                        </div>
                        <div class="ml-auto whitespace-nowrap"><x-admin.edit-link :href="route('admin.konten.faq.edit', $f)" /><x-admin.delete :action="route('admin.konten.faq.destroy', $f)" /></div>
                    </li>
                @empty
                    <li><x-admin.empty text="Belum ada FAQ." icon="help-circle" /></li>
                @endforelse
            </ul>
        </div>
    </x-admin.card>
</x-layouts.admin>
