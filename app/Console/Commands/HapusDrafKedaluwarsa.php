<?php

namespace App\Console\Commands;

use App\Services\Pendaftaran\DrafService;
use Illuminate\Console\Command;

/** UC21 — hapus draf yang tidak diubah selama 30 hari beserta filenya. */
class HapusDrafKedaluwarsa extends Command
{
    protected $signature = 'spmb:hapus-draf-kedaluwarsa';

    protected $description = 'Menghapus draf pendaftaran yang tidak diubah lebih dari 30 hari';

    public function handle(DrafService $draf): int
    {
        $n = $draf->hapusKedaluwarsa();
        $this->info("$n draf kedaluwarsa dihapus.");

        return self::SUCCESS;
    }
}
