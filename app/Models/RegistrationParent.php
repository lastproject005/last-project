<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationParent extends Model
{
    public const COLUMNS = [
        'name', 'relationship', 'birth_place', 'birth_date', 'religion', 'citizenship', 'education',
        'occupation', 'monthly_income', 'address', 'phone', 'is_alive',
    ];

    protected $guarded = ['id'];

    protected $hidden = ['id', 'registration_id', 'type', 'created_at', 'updated_at'];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date', 'is_alive' => 'boolean',
            // Data pribadi terenkripsi (lihat App\Support\Kripto)
            'monthly_income' => \App\Casts\Terenkripsi::class.':int', 'address' => \App\Casts\Terenkripsi::class, 'phone' => \App\Casts\Terenkripsi::class,
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }
}
