<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'program_interest', 'message', 'is_handled', 'ip_address'];

    protected function casts(): array
    {
        return ['is_handled' => 'boolean'];
    }
}
