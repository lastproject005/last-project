<x-layouts.admin title="Banner Beranda">
    <x-admin.page-header title="Banner Beranda" subtitle="Foto latar di bagian paling atas Beranda (di belakang judul dan foto talent). Foto dibuat transparan kebiruan agar tulisan tetap jelas." />
    <form method="POST" action="{{ route('admin.konten.banner.update') }}" enctype="multipart/form-data" class="max-w-5xl space-y-5"
          x-data="{ opasitas: {{ $opasitas }}, posisi: {{ $posisi }}, tampil: @js($tampil) }">
        @csrf @method('PUT')
        <x-admin.card title="Foto banner">
            <x-admin.editor-foto name="banner" :src="$sekarang" tinggi="h-64 md:h-80" :kotak="false" :rasio="16/9">
                {{-- Pratinjau persis seperti di Beranda --}}
                <div class="relative h-full w-full overflow-hidden bg-primary">
                    <img x-show="tampil" :src="src" alt="" class="absolute inset-0 h-full w-full object-cover mix-blend-luminosity" :style="`opacity:${opasitas / 100};object-position:center ${posisi}%`">
                    <div class="absolute inset-0 bg-gradient-to-r from-primary/75 via-primary/30 to-transparent"></div>
                    <div class="relative p-6 md:p-10">
                        <p class="text-2xl font-extrabold leading-tight text-white md:text-4xl">Wujudkan Impianmu<br>Bersama <span class="text-accent">PKBM MESRA</span></p>
                        <span class="mt-4 inline-block rounded-md bg-accent px-4 py-2 text-xs font-bold text-navy">Daftar Sekarang</span>
                    </div>
                </div>
            </x-admin.editor-foto>
            <p class="mt-3 text-xs text-ink-muted">Saran: foto mendatar (landscape) minimal 1440 px. Pakai <strong>Edit foto ini</strong> untuk memotong bagian yang ingin ditampilkan.</p>
        </x-admin.card>

        <x-admin.card title="Tampilan">
            <div class="grid gap-6 md:grid-cols-2">
                <label class="block text-sm font-semibold text-navy">Kejelasan foto: <span x-text="opasitas"></span>%
                    <input type="range" name="opasitas" min="5" max="100" x-model.number="opasitas" class="mt-2 w-full accent-primary">
                    <span class="mt-1 block text-xs font-normal text-ink-muted">Kecil = lebih transparan (tulisan lebih jelas). Bawaan 42%.</span>
                </label>
                <label class="block text-sm font-semibold text-navy">Posisi foto (atas ↔ bawah): <span x-text="posisi"></span>%
                    <input type="range" name="posisi" min="0" max="100" x-model.number="posisi" class="mt-2 w-full accent-primary">
                    <span class="mt-1 block text-xs font-normal text-ink-muted">Geser untuk memilih bagian gedung yang terlihat.</span>
                </label>
            </div>
            <div class="mt-5 space-y-2">
                <label class="flex items-center gap-2 text-sm text-ink"><input type="checkbox" name="tampil" value="1" x-model="tampil" class="rounded border-line text-primary"> Tampilkan foto banner (matikan untuk latar biru polos)</label>
                @if ($diganti)
                    <label class="flex items-center gap-2 text-sm text-ink"><input type="checkbox" name="bawaan" value="1" class="rounded border-line text-primary"> Kembalikan ke foto gedung bawaan</label>
                @endif
            </div>
        </x-admin.card>
        <div><button class="btn-primary h-12">Simpan Banner</button></div>
    </form>
</x-layouts.admin>
