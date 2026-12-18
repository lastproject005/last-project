<?php

namespace Tests\Feature\Public;

use App\Models\Post;
use Tests\Feature\SpmbTestCase;

class HalamanPublikTest extends SpmbTestCase
{
    public function test_halaman_publik_dapat_dibuka(): void
    {
        foreach (['/', '/program-paket', '/galeri', '/galeri?kategori=wisuda', '/blog', '/blog?kategori=panduan', '/blog?q=paket', '/hubungi-kami', '/cek-status', '/sitemap.xml'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_beranda_menampilkan_konten_utama(): void
    {
        $this->get('/')
            ->assertSee('Wujudkan Impianmu')
            ->assertSee('Paket A (Setara SD)')
            ->assertSee('Kenapa Harus')
            ->assertSee('Muhammad Rizky Pratama')
            ->assertSee('Pertanyaan yang Sering Diajukan');
    }

    public function test_detail_artikel_dan_penghitung_dilihat(): void
    {
        $post = Post::where('title', 'like', 'Senin, 5 Oktober 2026%')->firstOrFail();
        $awal = $post->view_count;

        $this->get(route('public.blog.show', $post))->assertOk()->assertSee('Gladi Bersih TKA')->assertSee('Baca Juga');
        $this->assertSame($awal + 1, $post->fresh()->view_count);
    }

    public function test_artikel_draf_tidak_tampil(): void
    {
        $post = Post::first();
        $post->update(['status' => 'draft']);

        $this->get(route('public.blog.show', $post))->assertNotFound();
    }

    public function test_form_kontak_menyimpan_pesan_dan_mengalihkan_ke_whatsapp(): void
    {
        $this->post(route('public.kontak.kirim'), ['name' => 'Budi', 'message' => 'Saya ingin mendaftar Paket C.'])
            ->assertRedirectContains('https://wa.me/6281260074354');

        $this->get(route('public.kontak'))->assertDontSee('Program yang diminati');
        $this->assertDatabaseHas('contact_messages', ['name' => 'Budi', 'message' => 'Saya ingin mendaftar Paket C.']);
    }

    public function test_halaman_tidak_ditemukan_memakai_tampilan_situs(): void
    {
        $this->get('/tidak-ada')->assertNotFound()->assertSee('PKBM MESRA');
    }

    public function test_kartu_jadwal_hanya_tampil_saat_pendaftaran_dibuka(): void
    {
        $this->get('/')->assertOk()->assertSee('Jadwal SPMB TA');

        \App\Models\RegistrationWave::query()->get()->each->update(['is_active' => false]);
        $this->get('/')->assertOk()->assertDontSee('Jadwal SPMB TA')->assertDontSee('Pendaftaran Ditutup');
    }

    public function test_robots_dan_sitemap(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Sitemap: ');
        $this->get('/sitemap.xml')->assertOk()->assertSee(route('public.beranda'))->assertDontSee('/admin');
    }

    public function test_seeder_contoh_pendaftar_berjalan(): void
    {
        $this->seed(\Database\Seeders\PendaftarDemoSeeder::class);

        $r = \App\Models\Registration::whereNotNull('submitted_at')->get();
        $this->assertGreaterThan(5, $r->count());
        $this->assertTrue($r->every(fn ($x) => $x->submitted_at->isPast() && $x->submitted_at->diffInDays(now()) < 60));
    }

    public function test_foto_unggahan_tetap_tampil_tanpa_storage_link(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Storage::disk('public')->put('artikel/uji-480.webp', 'isi');

        $this->get('/storage/artikel/uji-480.webp')->assertOk();
        $this->get('/storage/artikel/tidak-ada.webp')->assertNotFound();
        $this->get('/storage/../.env')->assertNotFound();
    }
}
