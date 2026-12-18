<?php

namespace Tests\Feature\Keamanan;

use App\Models\LanggananPush;
use App\Models\Pengumuman;
use App\Models\Registration;
use App\Models\User;
use App\Support\Kripto;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KeamananDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_data_pribadi_tersimpan_terenkripsi_dan_tetap_bisa_dicari(): void
    {
        $r = Registration::submitted()->firstOrFail();
        $mentah = DB::table('registrations')->where('id', $r->id)->first();

        $this->assertStringStartsWith('eyJ', $mentah->nik);
        $this->assertStringNotContainsString($r->nik, $mentah->nik);
        $this->assertStringStartsWith('eyJ', $mentah->phone);
        $this->assertSame(Kripto::indeks($r->nik), $mentah->nik_hash);
        $this->assertMatchesRegularExpression('/^\d{16}$/', $r->nik); // terbaca normal lewat aplikasi

        // Cek status dengan NIK tetap berfungsi
        $this->get('/cek-status?q='.$r->nik)->assertOk()->assertSee($r->registration_number);
    }

    public function test_dokumen_terenkripsi_di_disk(): void
    {
        $doc = \App\Models\RegistrationDocument::first();
        if (! $doc) {
            $this->markTestSkipped('Seeder tanpa dokumen');
        }
        $isi = \Illuminate\Support\Facades\Storage::disk($doc->disk)->get($doc->path);
        $this->assertStringStartsWith(Kripto::PENANDA_BERKAS, (string) $isi);
    }

    public function test_header_keamanan(): void
    {
        $this->get('/')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_pengumuman_dan_langganan_notifikasi(): void
    {
        $admin = User::firstOrFail();
        $this->actingAs($admin)->post('/admin/konten/notifikasi', [
            'judul' => 'Libur Semester', 'isi' => 'Libur 24–26 Desember.', 'kategori' => 'libur', 'terbit' => '1', 'kirim_push' => '0',
        ])->assertRedirect('/admin/konten/notifikasi');
        $this->get('/admin/konten/notifikasi')->assertOk()->assertSee('Libur Semester');
        auth()->logout();

        $this->getJson('/notifikasi/terbaru')->assertOk()->assertJsonPath('items.0.judul', 'Libur Semester');
        $this->get('/pengumuman')->assertOk()->assertSee('Libur 24–26 Desember.');

        $sub = ['endpoint' => 'https://fcm.googleapis.com/fcm/send/abc123', 'keys' => ['p256dh' => 'BKey', 'auth' => 'AuthKey']];
        $this->postJson('/notifikasi/langganan', $sub)->assertOk();
        $this->postJson('/notifikasi/langganan', $sub)->assertOk(); // tidak ganda
        $this->assertSame(1, LanggananPush::count());
        $this->assertStringStartsWith('eyJ', DB::table('langganan_push')->value('endpoint'));
        $this->postJson('/notifikasi/langganan', ['endpoint' => 'http://tidak-aman.test/x', 'keys' => $sub['keys']])->assertStatus(422);

        $this->postJson('/notifikasi/berhenti', ['endpoint' => $sub['endpoint']])->assertOk();
        $this->assertSame(0, LanggananPush::count());
        $this->assertSame(1, Pengumuman::count());
    }
}
