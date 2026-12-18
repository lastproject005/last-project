<?php

namespace App\Services\Pendaftaran;

use Illuminate\Support\Facades\Cache;

/**
 * Pelindung Cek Status dari tebakan nomor/NIK (PRD 14): IP diblokir 15 menit
 * setelah 20 pencarian gagal berturut-turut. Satu pencarian berhasil mengulang hitungan.
 */
class PembatasCekStatus
{
    public function diblokir(?string $ip): bool
    {
        return Cache::has($this->kunci('blokir', $ip));
    }

    public function gagal(?string $ip): void
    {
        $kunci = $this->kunci('gagal', $ip);
        Cache::add($kunci, 0, now()->addDay());

        if (Cache::increment($kunci) >= config('spmb.cek_status.maks_gagal')) {
            Cache::put($this->kunci('blokir', $ip), true, now()->addMinutes(config('spmb.cek_status.blokir_menit')));
            Cache::forget($kunci);
        }
    }

    public function berhasil(?string $ip): void
    {
        Cache::forget($this->kunci('gagal', $ip));
    }

    private function kunci(string $jenis, ?string $ip): string
    {
        return "cek-status:{$jenis}:".sha1((string) $ip);
    }
}
