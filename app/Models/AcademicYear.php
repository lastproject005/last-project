<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    use FlushesPublicCache;

    protected $fillable = ['name', 'start_date', 'is_active'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'is_active' => 'boolean'];
    }

    public function waves(): HasMany
    {
        return $this->hasMany(RegistrationWave::class)->orderBy('opens_at');
    }

    public static function active(): ?self
    {
        return static::where('is_active', true)->latest('start_date')->first() ?? static::latest('start_date')->first();
    }
}
