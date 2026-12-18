<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationSchool extends Model
{
    public const COLUMNS = [
        'new_school_name', 'kindergarten_name', 'transfer_grade', 'transfer_accepted_date', 'graduation_year', 'continued_to',
        'graduated_from', 'study_length', 'transfer_reason', 'accepted_grade', 'accepted_group', 'accepted_date',
        'graduation_status', 'sttb_date_number', 'transfer_school', 'left_date', 'left_reason', 'certificate_number', 'scholarship',
    ];

    protected $guarded = ['id'];

    protected $hidden = ['id', 'registration_id', 'created_at', 'updated_at'];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }
}
