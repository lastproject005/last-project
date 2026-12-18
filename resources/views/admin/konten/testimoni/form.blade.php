<x-layouts.admin :title="$t->exists ? 'Ubah Testimoni' : 'Tambah Testimoni'">
    <form method="POST" action="{{ $t->exists ? route('admin.konten.testimoni.update', $t) : route('admin.konten.testimoni.store') }}" enctype="multipart/form-data" class="max-w-3xl">
        @csrf @if ($t->exists) @method('PUT') @endif
        <x-admin.card>
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.field label="Nama Alumni" name="name" :value="$t->name" required />
                <x-admin.field label="Paket" name="program_id" type="select" :options="$programs->pluck('name', 'id')" :value="$t->program_id" placeholder="— Tanpa paket —" />
                <x-admin.field label="Tahun Lulus" name="graduation_year" type="number" :value="$t->graduation_year" placeholder="2024" />
                <x-admin.field label="Rating" name="rating" type="select" :options="[5 => '★★★★★ (5)', 4 => '★★★★ (4)', 3 => '★★★ (3)', 2 => '★★ (2)', 1 => '★ (1)']" :value="$t->rating" required />
                <x-admin.field label="Kutipan" name="quote" type="textarea" rows="3" :value="$t->quote" required span />
                <x-admin.field label="Judul Video" name="title" :value="$t->title" placeholder="Dari Putus Sekolah hingga Kuliah" span />
                <x-admin.field label="Platform Video" name="platform" type="select" :options="['youtube' => 'YouTube', 'instagram' => 'Instagram']" :value="$t->platform" required />
                <x-admin.field label="URL Video" name="video_url" type="url" :value="$t->video_url" placeholder="https://www.youtube.com/watch?v=…" />
                <x-admin.field label="Jumlah Dilihat (ditampilkan)" name="view_count" type="number" min="0" :value="$t->view_count" />
                <x-admin.field label="Urutan" name="sort_order" type="number" min="0" :value="$t->sort_order" />
                <div x-data="imagePreview(@js(media_url($t->thumbnail)))" class="md:col-span-2">
                    <x-admin.field label="Thumbnail Video (opsional)" name="thumbnail" type="file" accept="image/*" @change="pick($event)" help="Tanpa thumbnail, kartu memakai latar warna." />
                    <img x-show="src" :src="src" alt="" class="mt-3 max-h-48 rounded-xl object-cover">
                </div>
                <x-admin.field label="Tampilkan di halaman utama" name="is_featured" type="checkbox" :value="$t->is_featured" />
            </div>
        </x-admin.card>
        <div class="mt-5 flex gap-3"><button class="btn-primary h-11">Simpan</button><a href="{{ route('admin.konten.testimoni.index') }}" class="btn-outline h-11">Batal</a></div>
    </form>
</x-layouts.admin>
