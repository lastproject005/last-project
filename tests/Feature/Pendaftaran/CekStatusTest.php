<?php

namespace Tests\Feature\Pendaftaran;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use App\Models\RegistrationWave;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Tests\Feature\SpmbTestCase;

class CekStatusTest extends SpmbTestCase
{
    private function pendaftar(RegistrationStatus $status, array $attr = []): Registration
    {
        return Registration::create($attr + [
            'program_id' => 3, 'registration_wave_id' => RegistrationWave::first()->id, 'status' => $status,
            'registration_number' => 'MESRA-2026-7K4P-Q9XD', 'nik' => '1207231704080001', 'full_name' => 'Ahmad Fauzan',
            'submitted_at' => now(),
        ]);
    }

    public function test_cari_dengan_nomor_dan_nik(): void
    {
        $this->pendaftar(RegistrationStatus::Verifying);

        $this->get('/cek-status?q=mesra-2026-7k4p-q9xd')->assertOk()->assertSee('Ahmad Fauzan')->assertSee('Menunggu Verifikasi');
        $this->get('/cek-status?q=1207231704080001')->assertOk()->assertSee('MESRA-2026-7K4P-Q9XD');
    }

    public function test_data_tidak_ditemukan_dan_format_salah(): void
    {
        $this->get('/cek-status?q=MESRA-2026-ZZZZ-9999')->assertOk()->assertSee('Data tidak ditemukan');
        $this->get('/cek-status?q=abc')->assertSessionHasErrors('q');
    }

    public function test_draf_tidak_dapat_dilacak(): void
    {
        $this->pendaftar(RegistrationStatus::Draft, ['registration_number' => null]);

        $this->get('/cek-status?q=1207231704080001')->assertSee('Data tidak ditemukan');
    }

    public function test_perlu_perbaikan_menampilkan_tautan_unggah_ulang(): void
    {
        $this->pendaftar(RegistrationStatus::NeedsRevision, ['revision_deadline' => '2026-12-20']);

        $this->get('/cek-status?q=MESRA-2026-7K4P-Q9XD')->assertSee('Perlu Perbaikan Berkas')->assertSee('perbaikan?expires=', false);
    }

    public function test_nomor_dinormalkan_dan_halaman_selalu_noindex(): void
    {
        $this->pendaftar(RegistrationStatus::Verifying);

        $this->get('/cek-status')->assertSee('noindex', false);
        $this->get('/cek-status?q='.urlencode(' mesra-2026-7k4p - q9xd '))->assertOk()->assertSee('Ahmad Fauzan');
        $this->get('/cek-status?q=MESRA-2026-1001')->assertSessionHasErrors('q'); // format lama
        $this->get('/cek-status?q=MESRA-2026-0K4P-Q9XD')->assertSessionHasErrors('q'); // angka 0 tidak dipakai
    }

    public function test_ip_diblokir_setelah_20_pencarian_gagal_berturut_turut(): void
    {
        $this->pendaftar(RegistrationStatus::Verifying);
        $this->withoutMiddleware(ThrottleRequests::class);

        foreach (range(1, 19) as $i) {
            $this->get('/cek-status?q=MESRA-2026-ZZZZ-9999')->assertOk();
        }
        $this->get('/cek-status?q=MESRA-2026-7K4P-Q9XD')->assertOk()->assertSee('Ahmad Fauzan'); // berhasil: hitungan mulai lagi
        foreach (range(1, 20) as $i) {
            $this->get('/cek-status?q=MESRA-2026-ZZZZ-9999')->assertOk();
        }
        $this->get('/cek-status?q=MESRA-2026-7K4P-Q9XD')->assertStatus(429)->assertDontSee('Ahmad Fauzan');

        $this->travel(16)->minutes();
        $this->get('/cek-status?q=MESRA-2026-7K4P-Q9XD')->assertOk()->assertSee('Ahmad Fauzan');
    }

    public function test_sepuluh_pencarian_per_menit(): void
    {
        foreach (range(1, 10) as $i) {
            $this->get('/cek-status?q=MESRA-2026-ZZZZ-9999')->assertOk();
        }
        $this->get('/cek-status?q=MESRA-2026-ZZZZ-9999')->assertStatus(429);
        $this->get('/cek-status')->assertOk(); // membuka halaman kosong tidak dihitung
    }

    public function test_unggah_ulang_ditolak_setelah_batas_waktu(): void
    {
        $r = $this->pendaftar(RegistrationStatus::NeedsRevision, ['revision_deadline' => '2026-12-14']);
        $url = URL::temporarySignedRoute('pendaftaran.perbaikan', now()->addDays(3), ['nomor' => $r->registration_number]);

        $this->get($url)->assertOk(); // hari terakhir masih boleh
        Carbon::setTestNow('2026-12-15 00:05:00');
        $this->get($url)->assertRedirect();
        $this->get('/cek-status?q='.$r->registration_number)->assertSee('sudah lewat')->assertDontSee('perbaikan?expires=', false);
    }

    public function test_daftar_kembali_mengisi_formulir_dari_data_lama(): void
    {
        $r = $this->pendaftar(RegistrationStatus::Rejected, ['birth_date' => '2008-04-17', 'address' => 'Jl. Rahasia 9', 'admin_note' => 'Kuota penuh.']);
        $r->parents()->create(['type' => 'ayah', 'name' => 'Bapak Fauzan']);

        $html = $this->get('/cek-status?q='.$r->registration_number)->assertDontSee('Jl. Rahasia 9')->getContent();
        preg_match('~href="([^"]+daftar-kembali[^"]+)"~', $html, $m);
        $url = html_entity_decode($m[1]);

        $this->get($url)->assertOk()->assertDontSee('Jl. Rahasia 9');
        $this->post($url, ['birth_date' => '2000-01-01'])->assertSessionHasErrors('birth_date');
        $this->assertDatabaseCount('registrations', 1);

        $res = $this->post($url, ['birth_date' => '2008-04-17'])->assertRedirect('/daftar/paket-c');
        $baru = Registration::where('status', 'draft')->with('parents')->firstOrFail();
        $this->assertSame('Jl. Rahasia 9', $baru->address);
        $this->assertSame('Bapak Fauzan', $baru->parent('ayah')->name);
        $this->assertNull($baru->registration_number);
        $this->assertNull($baru->statement_agreed_at);

        $this->withCookie(config('spmb.draf_cookie'), $res->getCookie(config('spmb.draf_cookie'))->getValue())
            ->get('/daftar/paket-c')->assertSee('Jl. Rahasia 9');
    }
}
