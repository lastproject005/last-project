<x-layouts.admin title="Pengaturan Website">
    <x-admin.page-header title="Pengaturan Website" subtitle="Kontak, alamat, teks hero, media sosial, dan brosur. Perubahan langsung tampil di website." />
    <form method="POST" action="{{ route('admin.sistem.pengaturan.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')
        <x-admin.card title="Identitas & Kontak">
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.field label="Nama Lembaga" name="site_name" :value="$s['site_name'] ?? ''" required />
                <x-admin.field label="Email" name="email" type="email" :value="$s['email'] ?? ''" required />
                <x-admin.field label="Telepon (tampilan)" name="telepon" :value="$s['telepon'] ?? ''" placeholder="0812-6007-4354" required />
                <x-admin.field label="Nomor WhatsApp (format 62…)" name="whatsapp" :value="$s['whatsapp'] ?? ''" placeholder="6281260074354" required help="Dipakai untuk semua tombol “Chat WhatsApp”." />
                <x-admin.field label="Jam Operasional" name="jam_operasional" :value="$s['jam_operasional'] ?? ''" required />
                <x-admin.field label="Keterangan Hari Tutup" name="jam_tutup" :value="$s['jam_tutup'] ?? ''" />
                <x-admin.field label="Ketua Panitia (untuk PDF bukti)" name="ketua_panitia" :value="$s['ketua_panitia'] ?? ''" />
                <x-admin.field label="Tahun Copyright" name="copyright_tahun" :value="$s['copyright_tahun'] ?? ''" placeholder="{{ now()->year }}" />
            </div>
        </x-admin.card>
        <x-admin.card title="Alamat & Peta">
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.field label="Alamat Lengkap" name="alamat" type="textarea" rows="2" :value="$s['alamat'] ?? ''" required span />
                <x-admin.field label="Alamat Singkat" name="alamat_singkat" :value="$s['alamat_singkat'] ?? ''" placeholder="Kec. Sunggal, Deli Serdang" />
                <x-admin.field label="Koordinat Peta (lat, lng)" name="maps_koordinat" :value="$s['maps_koordinat'] ?? ''" placeholder="3.5952, 98.6122" />
                <x-admin.field label="Tautan Google Maps" name="maps_url" type="url" :value="$s['maps_url'] ?? ''" span />
                <x-admin.field label="Tautan Website Belajar (E-Learning)" name="elearning_url" type="url" :value="setting('elearning_url', 'https://elearning.mesramediacendekia.sch.id/')" span />
            </div>
        </x-admin.card>
        <x-admin.card title="Halaman Utama & SEO">
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.field label="Judul Hero (baris 1)" name="hero_judul_1" :value="$s['hero_judul_1'] ?? ''" placeholder="Wujudkan Impianmu" />
                <x-admin.field label="Judul Hero (baris 2, sebelum nama lembaga)" name="hero_judul_2" :value="$s['hero_judul_2'] ?? ''" placeholder="Bersama" />
                <x-admin.field label="Poin Hero (satu per baris)" name="hero_poin" type="textarea" rows="3" :value="$s['hero_poin'] ?? ''" span />
                <x-admin.field label="Deskripsi Footer" name="footer_deskripsi" type="textarea" rows="2" :value="$s['footer_deskripsi'] ?? ''" span />
                <x-admin.field label="Meta Description (SEO)" name="meta_description" type="textarea" rows="2" :value="$s['meta_description'] ?? ''" span />
            </div>
        </x-admin.card>
        <x-admin.card title="Media Sosial">
            <div class="grid gap-4 md:grid-cols-3">
                <x-admin.field label="Instagram" name="instagram_url" type="url" :value="$s['instagram_url'] ?? ''" />
                <x-admin.field label="YouTube" name="youtube_url" type="url" :value="$s['youtube_url'] ?? ''" />
                <x-admin.field label="Facebook" name="facebook_url" type="url" :value="$s['facebook_url'] ?? ''" />
            </div>
        </x-admin.card>
        <x-admin.card title="Berkas">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-admin.field label="Brosur SPMB (PDF, maks. 10 MB)" name="brosur" type="file" accept="application/pdf" />
                    @if (! empty($s['brosur_path']))<a href="{{ route('public.brosur') }}" target="_blank" class="mt-2 inline-flex items-center gap-1.5 text-sm font-semibold text-primary"><x-icon name="download" class="h-4 w-4" /> Lihat brosur saat ini</a>@endif
                </div>
                <div x-data="imagePreview(@js(logo_url()))">
                    <x-admin.field label="Logo (PNG/JPG/WebP, maks. 2 MB)" name="logo" type="file" data-kompres="tidak" accept="image/*" @change="pick($event)" />
                    <img x-show="src" :src="src" alt="" class="mt-3 h-16 w-auto">
                </div>
            </div>
        </x-admin.card>
        <div class="sticky bottom-0 -mx-4 border-t border-line bg-white/95 px-4 py-3 backdrop-blur md:static md:mx-0 md:border-0 md:bg-transparent md:p-0"><button class="btn-primary h-12 w-full md:w-auto">Simpan Pengaturan</button></div>
    </form>
</x-layouts.admin>
