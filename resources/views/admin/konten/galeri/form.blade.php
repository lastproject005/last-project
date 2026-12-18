<x-layouts.admin :title="$item->exists ? 'Ubah Foto' : 'Tambah Foto'">
    <form method="POST" action="{{ $item->exists ? route('admin.konten.galeri.update', $item) : route('admin.konten.galeri.store') }}" enctype="multipart/form-data" class="max-w-3xl">
        @csrf @if ($item->exists) @method('PUT') @endif
        <x-admin.card>
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.field label="Judul" name="title" :value="$item->title" required span />
                <x-admin.field label="Kategori" name="gallery_category_id" type="select" :options="$categories->pluck('name', 'id')" :value="$item->gallery_category_id" placeholder="Pilih kategori" required />
                <x-admin.field label="Tanggal Kegiatan" name="taken_at" type="date" :value="$item->taken_at" />
                <x-admin.field label="Urutan" name="sort_order" type="number" min="0" :value="$item->sort_order ?? 0" />
                <x-admin.field label="Tampilkan di Beranda" name="show_on_home" type="checkbox" :value="$item->show_on_home" />
                <div x-data="imagePreview(@js(media_url($item->image)))" class="md:col-span-2">
                    <x-admin.field label="Foto (JPG/PNG, maks. 20 MB — dikompres otomatis)" name="image" type="file" accept="image/*" @change="pick($event)" :required="! $item->exists" />
                    <img x-show="src" :src="src" alt="" class="mt-3 max-h-64 rounded-xl object-cover">
                </div>
            </div>
        </x-admin.card>
        <div class="mt-5 flex gap-3"><button class="btn-primary h-11">Simpan</button><a href="{{ route('admin.konten.galeri.index') }}" class="btn-outline h-11">Batal</a></div>
    </form>
</x-layouts.admin>
