<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/** Pengaturan situs key-value (FR-A13). Dibaca lewat helper setting('kunci'). */
class Setting extends Model
{
    use FlushesPublicCache;

    protected $fillable = ['key', 'value', 'group'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('settings.all'));
    }

    public static function allCached(): array
    {
        return Cache::remember('settings.all', 3600, function () {
            try {
                return Schema::hasTable('settings') ? static::pluck('value', 'key')->all() : [];
            } catch (\Throwable) {
                return [];
            }
        });
    }

    public static function put(string $key, ?string $value, string $group = 'umum'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
    }
}
