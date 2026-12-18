<?php

namespace Tests\Unit;

use App\Models\Registration;
use App\Services\Pendaftaran\NomorPendaftaranService;
use Illuminate\Support\Carbon;
use RuntimeException;
use Tests\Feature\SpmbTestCase;

class NomorPendaftaranTest extends SpmbTestCase
{
    public function test_format_dan_karakter_nomor(): void
    {
        $svc = app(NomorPendaftaranService::class);
        $nomor = collect(range(1, 300))->map(fn () => $svc->generate());

        $this->assertSame(31, strlen(NomorPendaftaranService::ALFABET));
        $nomor->each(function ($n) {
            $this->assertSame(20, strlen($n));
            $this->assertMatchesRegularExpression(NomorPendaftaranService::POLA, $n);
            $this->assertDoesNotMatchRegularExpression('/[01ILO]/', substr($n, 11));
        });
        $this->assertCount(300, $nomor->unique());
    }

    public function test_tahun_mengikuti_waktu_jakarta(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-31 18:30:00', 'UTC')); // 1 Januari 2027 01.30 WIB

        $this->assertStringStartsWith('MESRA-2027-', app(NomorPendaftaranService::class)->generate());
    }

    public function test_nomor_bentrok_dibuat_ulang(): void
    {
        $this->pakai('MESRA-2026-AAAA-AAAA');

        $this->assertSame('MESRA-2026-BBBB-BBBB', $this->layanan(['AAAAAAAA', 'BBBBBBBB'])->generate());
    }

    public function test_gagal_setelah_lima_kali_bentrok(): void
    {
        $this->pakai('MESRA-2026-AAAA-AAAA');
        $this->expectException(RuntimeException::class);

        $this->layanan(array_fill(0, 5, 'AAAAAAAA'))->generate();
    }

    private function pakai(string $nomor): void
    {
        Registration::create(['program_id' => 1, 'registration_wave_id' => 1, 'status' => 'submitted', 'registration_number' => $nomor]);
    }

    private function layanan(array $acak): NomorPendaftaranService
    {
        return new class($acak) extends NomorPendaftaranService
        {
            public function __construct(private array $antre) {}

            protected function acak(): string
            {
                return array_shift($this->antre) ?? throw new \LogicException('Lebih dari 5 percobaan.');
            }
        };
    }
}
