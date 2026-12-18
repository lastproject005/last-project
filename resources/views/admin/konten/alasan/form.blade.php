<x-layouts.admin :title="$reason->exists ? 'Ubah Alasan' : 'Tambah Alasan'">
    <form method="POST" action="{{ $reason->exists ? route('admin.konten.alasan.update', $reason) : route('admin.konten.alasan.store') }}" class="max-w-2xl">
        @csrf @if ($reason->exists) @method('PUT') @endif
        <x-admin.card>
            <div class="space-y-4">
                <x-admin.field label="Judul" name="title" :value="$reason->title" required />
                <x-admin.field label="Deskripsi singkat (maks. 255 karakter)" name="description" type="textarea" rows="3" :value="$reason->description" required />
            </div>
        </x-admin.card>
        <div class="mt-5 flex gap-3"><button class="btn-primary h-11">Simpan</button><a href="{{ route('admin.konten.alasan.index') }}" class="btn-outline h-11">Batal</a></div>
    </form>
</x-layouts.admin>
