<?php

namespace App\Enums;

use App\Models\Program;

enum DocumentType: string
{
    case Akta = 'akta';
    case Kk = 'kk';
    case Foto = 'foto';
    case Ijazah = 'ijazah';

    public function label(): string
    {
        return config("spmb.dokumen.{$this->value}.label");
    }

    public function shortLabel(): string
    {
        return config("spmb.dokumen.{$this->value}.short");
    }

    public function icon(): string
    {
        return config("spmb.dokumen.{$this->value}.icon");
    }

    /** Catatan di kartu unggah, menyesuaikan paket (warna latar foto, jenjang ijazah). */
    public function description(?Program $program = null): string
    {
        $jenjang = match ($program?->code) {
            'B' => 'SD / sederajat atau Paket A',
            'C' => 'SMP / sederajat atau Paket B',
            default => 'jenjang sebelumnya',
        };

        return str_replace(
            [':warna', ':jenjang'],
            [$program?->photo_background ?? 'biru', $jenjang],
            config("spmb.dokumen.{$this->value}.desc")
        );
    }
}
