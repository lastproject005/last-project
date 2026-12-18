<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class GalleryCategory extends Model
{
    use FlushesPublicCache;

    protected $fillable = ['name', 'slug', 'sort_order'];

    protected static function booted(): void
    {
        static::saving(fn (self $c) => $c->slug = $c->slug ?: Str::slug($c->name));
    }

    public function items(): HasMany
    {
        return $this->hasMany(GalleryItem::class);
    }
}
