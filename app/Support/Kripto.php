<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/**
 * Kriptografi data pribadi pendaftar.
 *
 * - kunci()/buka(): enkripsi simetris AES-256-CBC dengan tanda tangan HMAC-SHA256 (Laravel Encrypter).
 *   Data yang diubah orang lain di database ditolak karena tanda tangannya tidak cocok.
 * - indeks(): "blind index" HMAC-SHA256 untuk mencari NIK tanpa menyimpan NIK asli
 *   (dipakai cek status, cek NIK ganda, dan pencarian admin).
 * - kunciBerkas()/bukaBerkas(): enkripsi isi file dokumen (akta, KK, ijazah, pas foto).
 *
 * Semua memakai APP_KEY di .env. JANGAN mengganti APP_KEY (php artisan key:generate) setelah ada data,
 * karena data lama tidak bisa dibuka lagi. Simpan salinan APP_KEY di tempat aman.
 */
class Kripto
{
    /** Penanda awal isi berkas terenkripsi, untuk membedakan dari berkas lama yang belum dienkripsi. */
    public const PENANDA_BERKAS = 'SPMBENC1:';

    public static function kunci(string $polos): string
    {
        return Crypt::encryptString($polos);
    }

    /** Membuka teks terenkripsi. Teks lama yang belum terenkripsi dikembalikan apa adanya. */
    public static function buka(string $sandi): string
    {
        if (! self::terenkripsi($sandi)) {
            return $sandi;
        }
        try {
            return Crypt::decryptString($sandi);
        } catch (DecryptException) {
            return $sandi;
        }
    }

    public static function terenkripsi(?string $nilai): bool
    {
        if (! $nilai || ! str_starts_with($nilai, 'eyJ')) { // payload Laravel = base64(JSON) diawali "eyJ"
            return false;
        }
        $json = json_decode((string) base64_decode($nilai, true), true);

        return is_array($json) && isset($json['iv'], $json['value'], $json['mac']);
    }

    /** HMAC-SHA256 NIK dengan kunci turunan dari APP_KEY (bukan hash biasa, jadi tidak bisa ditebak dengan daftar NIK). */
    public static function indeks(?string $nik): ?string
    {
        $nik = preg_replace('/\D/', '', (string) $nik);
        if ($nik === '') {
            return null;
        }

        return hash_hmac('sha256', $nik, hash_hmac('sha256', 'spmb-indeks-nik', (string) config('app.key'), true));
    }

    public static function kunciBerkas(string $isi): string
    {
        return self::PENANDA_BERKAS.Crypt::encryptString($isi);
    }

    public static function bukaBerkas(string $isi): string
    {
        if (! str_starts_with($isi, self::PENANDA_BERKAS)) {
            return $isi; // berkas lama (belum dienkripsi)
        }

        return Crypt::decryptString(substr($isi, strlen(self::PENANDA_BERKAS)));
    }
}
