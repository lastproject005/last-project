<x-layouts.admin title="Testimoni">
    <x-admin.page-header title="Testimoni Alumni" subtitle="Testimoni “Tampil” muncul di carousel “Cerita Alumni” halaman utama.">
        <x-slot:actions><a href="{{ route('admin.konten.testimoni.create') }}" class="btn-primary h-11"><x-icon name="plus" class="h-4 w-4" /> Tambah Testimoni</a></x-slot:actions>
    </x-admin.page-header>
    <x-admin.card :padding="false">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Nama</th><th>Kutipan</th><th>Platform</th><th>Rating</th><th>Tampil</th><th>Urutan</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($items as $t)
                        <tr>
                            <td><p class="font-semibold text-navy">{{ $t->name }}</p><p class="text-xs text-ink-soft">{{ $t->program ? 'Alumni '.$t->program->name : 'Alumni' }}{{ $t->graduation_year ? ' · '.$t->graduation_year : '' }}</p></td>
                            <td class="max-w-sm text-sm text-ink-soft">“{{ \Illuminate\Support\Str::limit($t->quote, 90) }}”</td>
                            <td class="capitalize">{{ $t->platform }}</td>
                            <td class="whitespace-nowrap text-accent-600">{{ str_repeat('★', $t->rating) }}</td>
                            <td>@if ($t->is_featured)<span class="badge bg-success-100 text-success-dark">Ya</span>@else<span class="badge bg-[#EEF1F6] text-ink-soft">Tidak</span>@endif</td>
                            <td>{{ $t->sort_order }}</td>
                            <td class="whitespace-nowrap text-right"><x-admin.edit-link :href="route('admin.konten.testimoni.edit', $t)" /><x-admin.delete :action="route('admin.konten.testimoni.destroy', $t)" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="7"><x-admin.empty text="Belum ada testimoni." icon="message-circle" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-admin.card>
</x-layouts.admin>
