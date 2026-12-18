<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Cache;

/** Menghapus cache beranda (10 menit) setiap kali konten diubah admin. */
trait FlushesPublicCache
{
    protected static function bootFlushesPublicCache(): void
    {
        $flush = fn () => Cache::forget('beranda.data');
        static::saved($flush);
        static::deleted($flush);
    }
}
