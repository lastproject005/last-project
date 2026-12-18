<?php

namespace App\Console\Commands;

use App\Enums\RegistrationStatus;
use App\Models\Registration;
use App\Services\Shared\StatusPendaftaranService;
use Illuminate\Console\Command;

/** UC20 — tolak otomatis pendaftaran yang tidak mengunggah perbaikan hingga batas waktu. */
class TolakPerbaikanKedaluwarsa extends Command
{
    protected $signature = 'spmb:tolak-perbaikan-kedaluwarsa';

    protected $description = 'Menolak pendaftaran berstatus Perlu Perbaikan yang melewati batas waktu unggah ulang';

    public function handle(StatusPendaftaranService $status): int
    {
        $n = 0;
        Registration::where('status', RegistrationStatus::NeedsRevision->value)
            ->whereDate('revision_deadline', '<', now()->toDateString())
            ->chunkById(100, function ($rows) use ($status, &$n) {
                foreach ($rows as $r) {
                    $status->tolakOtomatis($r);
                    $n++;
                }
            });

        $this->info("$n pendaftaran ditolak otomatis.");

        return self::SUCCESS;
    }
}
