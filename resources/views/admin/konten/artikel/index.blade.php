<x-layouts.admin title="Artikel">
    <x-admin.page-header title="Artikel Blog" subtitle="Kelola artikel, status terbit, dan artikel unggulan.">
        <x-slot:actions><a href="{{ route('admin.konten.artikel.create') }}" class="btn-primary h-11"><x-icon name="plus" class="h-4 w-4" /> Tulis Artikel</a></x-slot:actions>
    </x-admin.page-header>
    <form method="GET" class="mb-4 flex flex-wrap gap-2.5">
        <input name="q" value="{{ request('q') }}" placeholder="Cari judul…" class="input h-11 w-64 text-sm" aria-label="Cari judul">
        <select name="status" class="input h-11 w-44 text-sm" aria-label="Status"><option value="">Semua status</option><option value="published" @selected(request('status') === 'published')>Terbit</option><option value="draft" @selected(request('status') === 'draft')>Draf</option></select>
        <button class="btn-outline h-11">Terapkan</button>
    </form>
    <x-admin.card :padding="false">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Terbit</th><th>Dilihat</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($posts as $p)
                        <tr>
                            <td class="max-w-md"><p class="font-semibold text-navy">{{ $p->title }} @if ($p->is_featured)<span class="badge ml-1 bg-accent text-navy">Unggulan</span>@endif</p><p class="text-xs text-ink-soft">/blog/{{ $p->slug }} · {{ $p->reading_minutes }} menit baca</p></td>
                            <td>{{ $p->category?->name }}</td>
                            <td>@if ($p->status === 'published')<span class="badge bg-success-100 text-success-dark">Terbit</span>@else<span class="badge bg-[#EEF1F6] text-ink-soft">Draf</span>@endif</td>
                            <td class="whitespace-nowrap">{{ tanggal($p->published_at, 'j M Y') }}</td>
                            <td>{{ number_format($p->view_count, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap text-right">
                                @if ($p->status === 'published')<a href="{{ route('public.blog.show', $p) }}" target="_blank" class="inline-flex min-h-[36px] items-center rounded-lg px-2.5 text-xs font-semibold text-ink-soft hover:bg-surface-soft"><x-icon name="eye" class="h-3.5 w-3.5" /></a>@endif
                                <x-admin.edit-link :href="route('admin.konten.artikel.edit', $p)" /><x-admin.delete :action="route('admin.konten.artikel.destroy', $p)" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-admin.empty text="Belum ada artikel." icon="file-text" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line px-4 py-4">{{ $posts->links() }}</div>
    </x-admin.card>
</x-layouts.admin>
