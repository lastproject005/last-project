@use('App\Models\PostCategory')
<x-layouts.admin title="Kategori Artikel">
    <x-admin.page-header title="Kategori Artikel" subtitle="Warna kategori menentukan warna kartu artikel di Blog." />
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">
        <x-admin.card :padding="false">
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead><tr><th colspan="6" class="!p-0"><div class="grid grid-cols-[1.5fr_1fr_1.2fr_.6fr_.6fr_170px] items-center gap-2 px-4 py-3"><span>Nama</span><span>Warna</span><span>Ikon</span><span>Urutan</span><span>Artikel</span><span class="text-right">Aksi</span></div></th></tr></thead>
                    <tbody>
                        @foreach ($categories as $c)
                            <tr x-data="{ edit: false }">
                                <td colspan="6" class="!p-0">
                                    <div x-show="!edit" class="grid grid-cols-[1.5fr_1fr_1.2fr_.6fr_.6fr_170px] items-center gap-2 px-4 py-3">
                                        <span class="font-semibold text-navy">{{ $c->name }}</span>
                                        <span class="flex items-center gap-2"><span class="h-4 w-4 rounded {{ $c->theme()['bg'] }}"></span>{{ PostCategory::COLORS[$c->color] ?? $c->color }}</span>
                                        <span class="flex items-center gap-2"><x-icon :name="$c->icon" class="h-4 w-4" />{{ PostCategory::ICONS[$c->icon] ?? $c->icon }}</span>
                                        <span>{{ $c->sort_order }}</span><span>{{ $c->posts_count }}</span>
                                        <span class="whitespace-nowrap text-right"><button type="button" @click="edit = true" class="inline-flex min-h-[36px] items-center gap-1.5 rounded-lg px-2.5 text-xs font-semibold text-primary hover:bg-primary-50"><x-icon name="pencil" class="h-3.5 w-3.5" /> Ubah</button><x-admin.delete :action="route('admin.konten.kategori-artikel.destroy', $c)" /></span>
                                    </div>
                                    <form x-show="edit" x-cloak method="POST" action="{{ route('admin.konten.kategori-artikel.update', $c) }}" class="grid gap-2 bg-surface-soft px-4 py-3 md:grid-cols-[1.5fr_1fr_1fr_.6fr_auto]">
                                        @csrf @method('PUT')
                                        <input name="name" value="{{ $c->name }}" class="input h-10 text-sm" aria-label="Nama" required>
                                        <select name="color" class="input h-10 text-sm" aria-label="Warna">@foreach (PostCategory::COLORS as $k => $v)<option value="{{ $k }}" @selected($c->color === $k)>{{ $v }}</option>@endforeach</select>
                                        <select name="icon" class="input h-10 text-sm" aria-label="Ikon">@foreach (PostCategory::ICONS as $k => $v)<option value="{{ $k }}" @selected($c->icon === $k)>{{ $v }}</option>@endforeach</select>
                                        <input type="number" name="sort_order" value="{{ $c->sort_order }}" class="input h-10 text-sm" aria-label="Urutan">
                                        <div class="flex gap-1"><button class="btn-primary btn-sm h-10">Simpan</button><button type="button" @click="edit = false" class="btn-outline btn-sm h-10">Batal</button></div>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-admin.card>
        <x-admin.card title="Tambah Kategori">
            <form method="POST" action="{{ route('admin.konten.kategori-artikel.store') }}" class="space-y-4">
                @csrf
                <x-admin.field label="Nama" name="name" required />
                <x-admin.field label="Warna kartu" name="color" type="select" :options="PostCategory::COLORS" value="biru" />
                <x-admin.field label="Ikon" name="icon" type="select" :options="PostCategory::ICONS" value="file-text" />
                <button class="btn-primary h-11 w-full">Tambah</button>
            </form>
        </x-admin.card>
    </div>
</x-layouts.admin>
