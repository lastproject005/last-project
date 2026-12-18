<?php

namespace App\Services\Admin;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use App\Models\User;
use App\Services\Shared\StatusPendaftaranService;
use Illuminate\Support\Carbon;

/** Terima / tolak banyak pendaftar terverifikasi sekaligus (FR-A05). */
class PengumumanService
{
    public function __construct(private StatusPendaftaranService $status) {}

    /** @return array{0:int,1:int} [berhasil, dilewati] */
    public function umumkan(array $uuids, string $aksi, User $user, ?Carbon $tanggal = null, ?string $alasan = null): array
    {
        $ok = 0;
        $skip = 0;
        Registration::whereIn('uuid', $uuids)->get()->each(function (Registration $r) use ($aksi, $user, $tanggal, $alasan, &$ok, &$skip) {
            if ($r->status !== RegistrationStatus::Verified) {
                $skip++;

                return;
            }
            $aksi === 'terima'
                ? $this->status->terima($r, $user, null, $tanggal)
                : $this->status->tolak($r, $user, $alasan ?: 'Belum memenuhi kriteria seleksi gelombang ini.', $tanggal);
            $ok++;
        });

        return [$ok, $skip];
    }
}
