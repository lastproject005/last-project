<?php

namespace Tests\Feature\Admin;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\SpmbTestCase;

class PanelAdminTest extends SpmbTestCase
{
    private function admin(): User
    {
        return User::firstOrFail();
    }

    private function pendaftar(RegistrationStatus $status = RegistrationStatus::Submitted): Registration
    {
        $r = Registration::create([
            'program_id' => 1, 'registration_wave_id' => RegistrationWave::first()->id, 'status' => $status,
            'registration_number' => 'MESRA-2026-7K4P-Q9XD', 'nik' => '1207231704080001', 'full_name' => 'Putri', 'submitted_at' => now(),
        ]);
        foreach (['akta', 'kk', 'foto'] as $j) {
            Storage::disk('local')->put("pendaftaran/{$r->uuid}/{$j}.png", 'x');
            $r->documents()->create(['type' => $j, 'path' => "pendaftaran/{$r->uuid}/{$j}.png", 'original_name' => "{$j}.png", 'mime' => 'image/png', 'size_kb' => 1, 'uploaded_at' => now()]);
        }

        return $r;
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/pendaftar')->assertRedirect('/admin/login');
    }

    public function test_login_berhasil_dan_gagal(): void
    {
        $this->post('/admin/login', ['email' => 'admin@pkbmmesra.sch.id', 'password' => 'salah'])->assertSessionHasErrors();
        $this->assertGuest();

        $this->post('/admin/login', ['email' => 'admin@pkbmmesra.sch.id', 'password' => 'MesraAdmin2027'])->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        $this->admin()->update(['is_active' => false]);

        $this->post('/admin/login', ['email' => 'admin@pkbmmesra.sch.id', 'password' => 'MesraAdmin2027']);
        $this->assertGuest();
    }

    public function test_semua_halaman_admin_dapat_dibuka(): void
    {
        $r = $this->pendaftar();
        $this->actingAs($this->admin());

        foreach (['/admin', '/admin/pendaftar', '/admin/pendaftar/'.$r->uuid, '/admin/spmb/tahun-pelajaran', '/admin/spmb/program',
            '/admin/konten/artikel', '/admin/konten/artikel/create', '/admin/konten/kategori-artikel', '/admin/konten/galeri',
            '/admin/konten/kategori-galeri', '/admin/konten/testimoni', '/admin/konten/faq', '/admin/konten/alasan',
            '/admin/konten/pesan', '/admin/sistem/pengaturan', '/admin/sistem/akun', '/admin/sistem/log'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/pendaftar/'.$r->uuid.'/formulir-pdf')->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_alur_verifikasi_hingga_daftar_ulang(): void
    {
        $r = $this->pendaftar();
        $this->actingAs($this->admin());

        $this->post("/admin/pendaftar/{$r->uuid}/mulai-verifikasi")->assertRedirect();
        $this->post("/admin/pendaftar/{$r->uuid}/perbaikan", [
            'dokumen' => ['foto' => ['pilih' => '1', 'alasan' => 'Foto buram']], 'batas' => '2026-12-20',
        ])->assertRedirect();
        $this->assertSame(RegistrationStatus::NeedsRevision, $r->fresh()->status);
        $this->assertSame('revision', $r->documents()->where('type', 'foto')->value('review_status'));

        // Kembali diverifikasi setelah pendaftar mengunggah ulang
        app(\App\Services\Shared\StatusPendaftaranService::class)->unggahUlangSelesai($r->fresh());

        $this->post("/admin/pendaftar/{$r->uuid}/verifikasi")->assertRedirect();
        $this->post("/admin/pendaftar/{$r->uuid}/terima")->assertRedirect();
        $this->post("/admin/pendaftar/{$r->uuid}/daftar-ulang")->assertRedirect();

        $this->assertSame(RegistrationStatus::ReRegistered, $r->fresh()->status);
        $this->assertSame(6, $r->statusLogs()->count());
    }

    public function test_transisi_tidak_sah_ditolak(): void
    {
        $r = $this->pendaftar();
        $this->actingAs($this->admin());

        $this->post("/admin/pendaftar/{$r->uuid}/terima")->assertSessionHasErrors('status');
        $this->assertSame(RegistrationStatus::Submitted, $r->fresh()->status);
    }

    public function test_artikel_dibersihkan_dari_skrip(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/konten/artikel', [
            'title' => 'Artikel Uji', 'post_category_id' => 1, 'status' => 'published',
            'body' => '<div>Isi artikel yang cukup panjang untuk lolos validasi.<script>alert(1)</script></div>',
        ])->assertRedirect('/admin/konten/artikel');

        $this->get('/blog/artikel-uji')->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_ekspor_excel(): void
    {
        $this->pendaftar();
        $this->actingAs($this->admin());

        $this->get('/admin/pendaftar/ekspor')->assertOk()->assertDownload();
    }

    public function test_tidak_bisa_menonaktifkan_akun_sendiri(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);

        $this->delete("/admin/sistem/akun/{$admin->id}");
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_ekspor_menulis_semua_sel_sebagai_teks(): void
    {
        $r = $this->pendaftar();
        $r->update(['full_name' => '=HYPERLINK("http://contoh.test")']);

        $isi = \Maatwebsite\Excel\Facades\Excel::raw(new \App\Exports\PendaftarExport(Registration::query()), \Maatwebsite\Excel\Excel::XLSX);
        $file = tempnam(sys_get_temp_dir(), 'ekspor');
        file_put_contents($file, $isi);
        $sheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file)->getActiveSheet();
        unlink($file);

        $this->assertSame('1207231704080001', $sheet->getCell('C2')->getValue());
        $this->assertSame('s', $sheet->getCell('B2')->getDataType(), 'Nama berawalan "=" tidak boleh menjadi rumus.');
    }

    public function test_foto_galeri_disimpan_sebagai_webp_beberapa_ukuran_dan_terhapus_bersama(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->post('/admin/konten/galeri', [
            'title' => 'Belajar Bersama', 'gallery_category_id' => \App\Models\GalleryCategory::first()->id, 'sort_order' => 0,
            'image' => \Illuminate\Http\UploadedFile::fake()->image('foto.jpg', 1200, 800),
        ])->assertSessionHasNoErrors();

        $item = \App\Models\GalleryItem::where('title', 'Belajar Bersama')->firstOrFail();
        $varian = \App\Services\Shared\GambarService::varian($item->image);
        $this->assertSame([480, 960, 1200], array_keys($varian));
        foreach ($varian as $path) {
            Storage::disk('public')->assertExists($path);
        }

        $this->delete(route('admin.konten.galeri.destroy', $item))->assertSessionHasNoErrors();
        foreach ($varian as $path) {
            Storage::disk('public')->assertMissing($path);
        }
    }

    public function test_admin_dapat_mengganti_foto_talent(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->actingAs($this->admin());

        $this->get('/admin/konten/talent')->assertOk()->assertSee('Foto Talent');
        $this->put('/admin/konten/talent', ['talent_hero' => \Illuminate\Http\UploadedFile::fake()->image('talent.png', 600, 1000)])
            ->assertRedirect()->assertSessionHas('sukses');

        $path = setting('talent_hero_path');
        $this->assertNotNull($path);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($path);
        $this->get('/')->assertSee('storage/'.$path, false);

        $this->put('/admin/konten/talent', ['talent_hero_bawaan' => '1'])->assertRedirect();
        $this->assertNull(setting('talent_hero_path'));
    }

    public function test_admin_dapat_mengganti_banner_beranda(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->actingAs($this->admin());

        $this->get('/')->assertSee('images/banner-gedung.webp', false);
        $this->get('/admin/konten/banner')->assertOk()->assertSee('Banner Beranda');
        $this->put('/admin/konten/banner', [
            'banner' => \Illuminate\Http\UploadedFile::fake()->image('gedung.jpg', 1600, 900),
            'opasitas' => 50, 'posisi' => 30, 'tampil' => '1',
        ])->assertRedirect()->assertSessionHas('sukses');

        $path = setting('hero_banner_path');
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($path);
        $this->get('/')->assertSee('storage/'.$path, false)->assertSee('opacity: 0.5', false);

        $this->put('/admin/konten/banner', ['opasitas' => 50, 'posisi' => 30, 'bawaan' => '1'])->assertRedirect();
        $this->assertNull(setting('hero_banner_path'));
        $this->get('/')->assertDontSee('images/banner-gedung.webp', false);
    }
}
