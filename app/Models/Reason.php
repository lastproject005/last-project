<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Model;

class Reason extends Model
{
    use FlushesPublicCache;

    protected $fillable = ['number', 'title', 'description', 'sort_order'];
}
