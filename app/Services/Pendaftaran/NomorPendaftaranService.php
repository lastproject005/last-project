<?php

namespace App\Services\Pendaftaran;

use App\Models\Registration;
use RuntimeException;

/**
 * Nomor pendaftaran acak MESRA-{TAHUN}-{XXXX}-{XXXX}, mis. MESRA-2026-7K4P-Q9XD (PRD 14).
 *
 * - 8 karakter dari 31 huruf/angka yang tidak mudah tertukar (tanpa 0, 1, I, L, O).
 * - random_int() memakai generator acak kriptografis, jadi nomor lain tidak bisa ditebak.
 * - Panggil di dalam transaksi yang sama dengan perubahan status ke "submitted";
 *   unique index pada registrations.registration_number menjadi pengaman terakhir.
 */
class NomorPendaftaranService
{
    public const ALFABET = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

    /** Pola untuk validasi; input sudah dijadikan huruf kapital dan tanpa spasi. */
    public const POLA = '/^MESRA-[0-9]{4}-[2-9A-HJKMNP-Z]{4}-[2-9A-HJKMNP-Z]{4}$/';

    public const CONTOH = 'MESRA-2026-7K4P-Q9XD';

    private const MAKS_PERCOBAAN = 5;

    public function generate(?int $tahun = null): string
    {
        $tahun ??= (int) now('Asia/Jakarta')->format('Y');

        for ($i = 0; $i < self::MAKS_PERCOBAAN; $i++) {
            $acak = $this->acak();
            $nomor = sprintf('MESRA-%04d-%s-%s', $tahun, substr($acak, 0, 4), substr($acak, 4));

            if (! Registration::withTrashed()->where('registration_number', $nomor)->exists()) {
                return $nomor;
            }
        }

        throw new RuntimeException('Nomor pendaftaran gagal dibuat. Silakan coba kirim kembali.');
    }

    /** 8 karakter acak. Protected agar tes bisa mensimulasikan nomor bentrok. */
    protected function acak(): string
    {
        $hasil = '';
        for ($i = 0; $i < 8; $i++) {
            $hasil .= self::ALFABET[random_int(0, strlen(self::ALFABET) - 1)];
        }

        return $hasil;
    }
}
