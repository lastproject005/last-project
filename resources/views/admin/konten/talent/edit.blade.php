<x-layouts.admin title="Foto Talent">
    <x-admin.page-header title="Foto Talent" subtitle="Ganti foto orang yang tampil di Beranda. Gunakan PNG berlatar transparan agar menyatu dengan desain." />
    <form method="POST" action="{{ route('admin.konten.talent.update') }}" enctype="multipart/form-data" class="max-w-4xl space-y-5">
        @csrf @method('PUT')
        <x-site.alert type="info">
            Klik <strong>Pilih foto baru</strong> atau <strong>Edit foto ini</strong>, lalu di editor tekan <strong>Hapus latar</strong> untuk membuang latar secara otomatis,
            potong/putar seperlunya, klik <strong>Pakai foto ini</strong>, lalu <strong>Simpan</strong>. Foto besar dikecilkan otomatis (maks. 20 MB).
        </x-site.alert>
        <div class="grid gap-5 md:grid-cols-2">
            @foreach ($slot as $key => [$judul, $ket, $bawaan])
                @php $sekarang = setting("{$key}_path") ? media_url(setting("{$key}_path")) : asset($bawaan); @endphp
                <x-admin.card :title="$judul">
                    <div>
                        <p class="mb-4 text-sm text-ink-soft">{{ $ket }}</p>
                        <x-admin.editor-foto :name="$key" :src="$sekarang" hapus-latar />
                        @if (setting("{$key}_path"))
                            <label class="mt-3 flex items-center gap-2 text-sm text-ink"><input type="checkbox" name="{{ $key }}_bawaan" value="1" class="rounded border-line text-primary"> Kembalikan ke foto bawaan</label>
                        @endif
                    </div>
                </x-admin.card>
            @endforeach
        </div>
        <div><button class="btn-primary h-12">Simpan Foto Talent</button></div>
    </form>
</x-layouts.admin>
