<x-layouts.admin :title="$post->exists ? 'Ubah Artikel' : 'Tulis Artikel'">
    <form method="POST" action="{{ $post->exists ? route('admin.konten.artikel.update', $post) : route('admin.konten.artikel.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
        @csrf @if ($post->exists) @method('PUT') @endif
        <div class="space-y-5">
            <x-admin.card>
                <div class="space-y-4">
                    <x-admin.field label="Judul" name="title" :value="$post->title" required />
                    <x-admin.field label="Slug URL (kosongkan untuk otomatis)" name="slug" :value="$post->slug" placeholder="judul-artikel" />
                    <x-admin.field label="Ringkasan (kosongkan untuk otomatis dari isi)" name="excerpt" type="textarea" rows="2" :value="$post->excerpt" />
                    <div @error('body') data-has-error @enderror>
                        <label for="body" class="label">Isi Artikel <span class="text-danger">*</span></label>
                        <input id="body" type="hidden" name="body" value="{{ old('body', $post->body) }}">
                        <trix-editor input="body" class="prose-artikel min-h-[360px] rounded-xl border {{ $errors->has('body') ? 'border-danger' : 'border-line' }} bg-white px-4 py-3"></trix-editor>
                        @error('body')<p class="field-error">{{ $message }}</p>@enderror
                        <p class="mt-1.5 text-xs text-ink-soft">Waktu baca dihitung otomatis (jumlah kata ÷ 200).</p>
                    </div>
                </div>
            </x-admin.card>
        </div>
        <div class="space-y-5">
            <x-admin.card title="Terbitkan">
                <div class="space-y-4">
                    <x-admin.field label="Status" name="status" type="select" :options="['draft' => 'Draf', 'published' => 'Terbit']" :value="$post->status" required />
                    <x-admin.field label="Tanggal Terbit" name="published_at" type="datetime-local" :value="$post->published_at" />
                    <x-admin.field label="Kategori" name="post_category_id" type="select" :options="$categories->pluck('name', 'id')" :value="$post->post_category_id" placeholder="Pilih kategori" required />
                    <x-admin.field label="Jadikan artikel unggulan" name="is_featured" type="checkbox" :value="$post->is_featured" />
                </div>
            </x-admin.card>
            <x-admin.card title="Gambar Sampul">
                <div x-data="imagePreview(@js(media_url($post->cover_image)))">
                    <img x-show="src" :src="src" alt="" class="mb-3 aspect-[16/9] w-full rounded-xl object-cover">
                    <x-admin.field label="Unggah gambar (maks. 20 MB — dikompres otomatis)" name="cover_image" type="file" accept="image/*" @change="pick($event)" help="Tanpa sampul, kartu memakai warna kategori." />
                </div>
            </x-admin.card>
            <div class="flex gap-3"><button class="btn-primary h-11 flex-1">Simpan</button><a href="{{ route('admin.konten.artikel.index') }}" class="btn-outline h-11">Batal</a></div>
        </div>
    </form>
</x-layouts.admin>
