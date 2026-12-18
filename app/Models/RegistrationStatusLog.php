<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationStatusLog extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['from_status' => RegistrationStatus::class, 'to_status' => RegistrationStatus::class];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
