<?php

namespace App\Models;

use App\Casts\Terenkripsi;
use Illuminate\Database\Eloquent\Model;

/** Perangkat (browser HP/laptop) yang mengizinkan notifikasi. Alamat & kuncinya disimpan terenkripsi. */
class LanggananPush extends Model
{
    protected $table = 'langganan_push';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['endpoint' => Terenkripsi::class, 'kunci_p256dh' => Terenkripsi::class, 'kunci_auth' => Terenkripsi::class];
    }

    public static function hashEndpoint(string $endpoint): string
    {
        return hash('sha256', $endpoint);
    }
}
