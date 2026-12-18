<?php

namespace App\Casts;

use App\Support\Kripto;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * Kolom data pribadi disimpan terenkripsi di database (AES-256-CBC + HMAC-SHA256, kunci APP_KEY).
 * Bila database bocor, isinya hanya teks acak tanpa kunci di file .env.
 *
 * Pemakaian di model:  'nik' => Terenkripsi::class,  'monthly_income' => Terenkripsi::class.':int'
 */
class Terenkripsi implements CastsAttributes
{
    public function __construct(private ?string $jenis = null) {}

    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }
        $polos = Kripto::buka((string) $value);

        return $this->jenis === 'int' ? (int) $polos : $polos;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Kripto::kunci((string) $value);
    }
}
