<?php

namespace App\Support;

use Carbon\CarbonInterface;

/** Peringatan usia (PRD 14). Hanya informasi: pendaftaran tetap boleh dilanjutkan. */
class PeringatanUsia
{
    /** @return list<string> */
    public static function untuk(string $kodePaket, ?CarbonInterface $lahir, ?CarbonInterface $mulaiBelajar): array
    {
        if (! $lahir) {
            return [];
        }
        $usia = (int) $lahir->diffInYears($mulaiBelajar ?? now());
        $minimal = config("spmb.usia_minimal.$kodePaket", 0);

        return array_values(array_filter([
            $usia < $minimal ? self::pesanTerlaluMuda($kodePaket) : null,
        ]));
    }

    public static function pesanTerlaluMuda(string $kodePaket): string
    {
        return 'Usia calon siswa di bawah '.config("spmb.usia_minimal.$kodePaket", 0)." tahun saat mulai belajar, sehingga mungkin belum sesuai untuk Paket $kodePaket. Periksa kembali tanggal lahir atau tanyakan ke Admin.";
    }
}
