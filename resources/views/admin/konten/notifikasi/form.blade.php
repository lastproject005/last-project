<x-layouts.admin :title="$item->exists ? 'Ubah Pengumuman' : 'Buat Pengumuman'">
    <form method="POST" action="{{ $item->exists ? route('admin.konten.notifikasi.update', $item) : route('admin.konten.notifikasi.store') }}" class="grid max-w-5xl gap-5 lg:grid-cols-[1fr_340px]"
          x-data="{ judul: @js(old('judul', $item->judul) ?? ''), isi: @js(old('isi', $item->isi) ?? '') }">
        @csrf @if ($item->exists) @method('PUT') @endif
        <div>
            <x-admin.card>
                <div class="space-y-4">
                    <x-admin.field label="Judul" name="judul" :value="$item->judul" required maxlength="120" placeholder="Contoh: Libur Semester Ganjil" x-model="judul" />
                    <x-admin.field label="Kategori" name="kategori" type="select" :options="collect(\App\Models\Pengumuman::KATEGORI)->map(fn ($k) => $k[0])" :value="$item->kategori" required />
                    <x-admin.field label="Isi pengumuman" name="isi" type="textarea" rows="6" :value="$item->isi" required maxlength="2000" placeholder="Contoh: Kegiatan belajar diliburkan tanggal 24–26 Desember. Masuk kembali Senin, 29 Desember." x-model="isi" />
                    <x-admin.field label="Tautan (opsional)" name="tautan" type="url" :value="$item->tautan" placeholder="https://…" help="Halaman yang dibuka saat notifikasi diklik. Kosongkan untuk membuka halaman Pengumuman." />
                    <x-admin.field label="Tampilkan di website" name="terbit" type="checkbox" :value="$item->terbit" />
                    <x-admin.field label="Kirim notifikasi ke semua perangkat sekarang" name="kirim_push" type="checkbox" :value="! $item->exists" />
                </div>
            </x-admin.card>
            <div class="mt-5 flex gap-3"><button class="btn-primary h-11">Simpan</button><a href="{{ route('admin.konten.notifikasi.index') }}" class="btn-outline h-11">Batal</a></div>
        </div>
        {{-- Pratinjau tampilan notifikasi di HP --}}
        <div>
            <p class="label">Pratinjau di HP</p>
            <div class="rounded-[28px] bg-navy p-4 shadow-soft">
                <div class="rounded-2xl bg-white/95 p-3.5 shadow">
                    <div class="flex items-center gap-2 text-[11px] text-ink-soft"><img src="{{ asset('images/favicon.png') }}" alt="" class="h-4 w-4 rounded"> {{ setting('site_name', 'PKBM MESRA') }} · sekarang</div>
                    <p class="mt-1.5 text-sm font-bold text-navy" x-text="judul || 'Judul pengumuman'"></p>
                    <p class="mt-0.5 line-clamp-3 text-xs text-ink" x-text="isi || 'Isi pengumuman akan tampil di sini.'"></p>
                </div>
            </div>
        </div>
    </form>
</x-layouts.admin>
