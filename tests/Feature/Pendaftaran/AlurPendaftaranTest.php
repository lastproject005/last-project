<?php

namespace Tests\Feature\Pendaftaran;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Services\Pendaftaran\NomorPendaftaranService;
use App\Support\PeringatanUsia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Tests\Feature\SpmbTestCase;

class AlurPendaftaranTest extends SpmbTestCase
{
    private function dataFormulir(array $ubah = []): array
    {
        return array_replace_recursive([
            'full_name' => 'Siti Aminah', 'nik' => '1207234101100001', 'gender' => 'P', 'birth_place' => 'Medan',
            'birth_date' => '2010-01-01', 'religion' => 'Islam', 'citizenship' => 'WNI', 'child_order' => 1, 'siblings_total' => 2,
            'address' => 'Jl. Perjuangan No. 1', 'phone' => '0812-3456-7890', 'current_activity' => 'tidak',
            'school' => ['graduated_from' => 'SD Negeri 1'], 'parents' => ['ayah' => ['name' => 'Ayah', 'monthly_income' => 'Rp 2.500.000'], 'ibu' => ['name' => 'Ibu']],
            'signed_place' => 'Medan', 'signed_date' => '2026-12-14', 'signer_name' => 'Siti Aminah', 'statement' => '1',
        ], $ubah);
    }

    public function test_alur_lengkap_dari_formulir_hingga_sukses(): void
    {
        // 1. Simpan formulir
        $res = $this->post('/daftar/paket-b', $this->dataFormulir())->assertRedirect('/daftar/paket-b/dokumen');
        $token = $res->getCookie(config('spmb.draf_cookie'))->getValue();
        $this->withCookie(config('spmb.draf_cookie'), $token)->withCredentials();

        $r = Registration::firstOrFail();
        $this->assertSame(RegistrationStatus::Draft, $r->status);
        $this->assertSame(2500000, (int) $r->parents()->where('type', 'ayah')->value('monthly_income'));

        // 2. Konfirmasi ditolak sebelum dokumen lengkap
        $this->get('/daftar/paket-b/konfirmasi')->assertRedirect('/daftar/paket-b/dokumen');

        // 3. Unggah dokumen (Paket B: akta, kk, foto, ijazah)
        foreach (['akta', 'kk', 'foto', 'ijazah'] as $jenis) {
            $this->postJson("/daftar/paket-b/dokumen/{$jenis}", ['file' => UploadedFile::fake()->image("{$jenis}.jpg", 800, 600)])
                ->assertOk()->assertJsonPath('document.uploaded', true);
        }
        $this->postJson('/daftar/paket-b/dokumen/akta', ['file' => UploadedFile::fake()->create('virus.exe', 10)])->assertStatus(422);
        // Foto besar (mis. 9 MB dari HP) diterima lalu dikecilkan; PDF di atas 4 MB ditolak.
        $besar = UploadedFile::fake()->image('akta.jpg', 3000, 2200)->size(9000); // dilaporkan 9 MB
        $this->postJson('/daftar/paket-b/dokumen/akta', ['file' => $besar])->assertOk();
        $this->postJson('/daftar/paket-b/dokumen/akta', ['file' => UploadedFile::fake()->create('akta.pdf', 9000, 'application/pdf')])->assertStatus(422);
        $this->postJson('/daftar/paket-b/dokumen/akta', ['file' => UploadedFile::fake()->create('foto.jpg', 9000, 'image/jpeg')])->assertStatus(422); // rusak, bukan karena ukuran

        // 4. Konfirmasi & kirim
        $this->get('/daftar/paket-b/konfirmasi')->assertOk()->assertSee('Siti Aminah');
        $res = $this->post('/daftar/paket-b/kirim', ['signed_place' => 'Medan', 'signed_date' => '2026-12-14', 'signer_name' => 'Siti Aminah', 'confirm' => '1']);

        $r->refresh();
        $this->assertSame(RegistrationStatus::Submitted, $r->status);
        $nomor = $r->registration_number;
        $this->assertMatchesRegularExpression(NomorPendaftaranService::POLA, $nomor);
        $this->assertStringStartsWith('MESRA-2026-', $nomor);
        $res->assertRedirectContains("/daftar/selesai/{$nomor}");

        $this->get($res->headers->get('Location'))->assertOk()->assertSee($nomor);
        $this->get("/daftar/selesai/{$nomor}")->assertForbidden();

        // 5. Kirim kedua kali tidak membuat pendaftaran baru
        $this->post('/daftar/paket-b/kirim', ['signed_place' => 'Medan', 'signed_date' => '2026-12-14', 'signer_name' => 'Siti Aminah', 'confirm' => '1'])->assertRedirect();
        $this->assertSame($nomor, $r->fresh()->registration_number);
        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_draf_gelombang_lama_dikirim_ke_gelombang_yang_sedang_dibuka(): void
    {
        $res = $this->post('/daftar/paket-a', $this->dataFormulir());
        $this->withCookie(config('spmb.draf_cookie'), $res->getCookie(config('spmb.draf_cookie'))->getValue())->withCredentials();
        foreach (['akta', 'kk', 'foto'] as $jenis) {
            $this->postJson("/daftar/paket-a/dokumen/{$jenis}", ['file' => UploadedFile::fake()->image("{$jenis}.png")])->assertOk();
        }

        Carbon::setTestNow('2027-03-05 09:00:00'); // Gelombang 2
        $this->post('/daftar/paket-a/kirim', ['signed_place' => 'Medan', 'signed_date' => '2027-03-05', 'signer_name' => 'Ibu', 'confirm' => '1'])->assertRedirectContains('/daftar/selesai/');

        $r = Registration::firstOrFail();
        $this->assertSame('Gelombang 2', $r->wave->name);
        $this->assertStringStartsWith('MESRA-2027-', $r->registration_number);
    }

    public function test_peringatan_usia_di_halaman_konfirmasi(): void
    {
        $usia = fn (string $kode, string $lahir) => PeringatanUsia::untuk($kode, Carbon::parse($lahir), Carbon::parse('2027-07-12'));

        $this->assertSame([], $usia('C', '2006-07-12')); // 21 tahun: tidak ada lagi peringatan biaya
        $this->assertSame([], $usia('C', '2006-07-13')); // masih 20 tahun
        $this->assertStringContainsString('Paket A', $usia('A', '2020-07-13')[0]); // 6 tahun
    }

    public function test_simpan_draf_dengan_isian_berlebihan_tidak_galat(): void
    {
        $this->post('/daftar/paket-b/draf', [
            'full_name' => str_repeat('a', 400), 'living_with' => str_repeat('b', 200), 'siblings_total' => '9999', 'birth_date' => 'kemarin',
        ])->assertRedirect();

        $r = Registration::firstOrFail();
        $this->assertSame([150, 50, 30], [mb_strlen($r->full_name), mb_strlen($r->living_with), (int) $r->siblings_total]);
        $this->assertNull($r->birth_date);
    }

    public function test_validasi_formulir_kosong(): void
    {
        $this->post('/daftar/paket-c', [])->assertSessionHasErrors(['full_name', 'nik', 'gender', 'birth_date', 'phone', 'statement']);
    }

    public function test_simpan_draf_tanpa_validasi_wajib(): void
    {
        $this->post('/daftar/paket-a/draf', ['full_name' => 'Draf Saja'])->assertRedirect();
        $this->assertDatabaseHas('registrations', ['full_name' => 'Draf Saja', 'status' => 'draft']);
    }

    public function test_nik_ganda_pada_gelombang_yang_sama_ditolak(): void
    {
        Registration::create([
            'program_id' => 2, 'registration_wave_id' => RegistrationWave::first()->id, 'status' => RegistrationStatus::Submitted,
            'registration_number' => 'MESRA-2026-2222-3333', 'nik' => '1207234101100001', 'full_name' => 'Orang Lain',
        ]);

        $this->post('/daftar/paket-b', $this->dataFormulir())->assertSessionHasErrors('nik');
    }

    public function test_pendaftaran_ditutup_di_luar_gelombang(): void
    {
        Carbon::setTestNow('2027-06-15');

        $this->get('/daftar/paket-a')->assertOk()->assertSee('Pendaftaran Ditutup');
        $this->post('/daftar/paket-a', $this->dataFormulir())->assertOk()->assertSee('Pendaftaran Ditutup');
        $this->assertDatabaseCount('registrations', 0);
    }
}
