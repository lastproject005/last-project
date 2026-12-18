<x-layouts.admin title="Program Paket">
    <x-admin.page-header title="Program Paket" subtitle="Isi kartu paket di halaman Program, persyaratan, dan dokumen wajib." />
    <div class="grid gap-5 md:grid-cols-3">
        @foreach ($programs as $p)
            <div class="overflow-hidden rounded-[20px] border border-line bg-white">
                <img src="{{ media_url($p->image ?: 'images/kelas-tka.jpg') }}" alt="" class="aspect-[16/9] w-full object-cover">
                <div class="p-5">
                    <div class="flex items-center justify-between"><h3 class="text-lg font-bold text-navy">{{ $p->fullName() }}</h3>@unless ($p->is_active)<span class="badge bg-[#EEF1F6] text-ink-soft">Nonaktif</span>@endunless</div>
                    <p class="mt-1 text-sm text-ink-soft">{{ $p->registrations_count }} pendaftar · latar foto {{ $p->photo_background }}</p>
                    <p class="mt-2 text-xs text-ink-soft">Dokumen wajib: {{ collect($p->documentTypes())->map->shortLabel()->implode(', ') }}</p>
                    <a href="{{ route('admin.spmb.program.edit', $p) }}" class="btn-outline mt-4 h-10 w-full text-sm"><x-icon name="pencil" class="h-4 w-4" /> Ubah</a>
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.admin>
