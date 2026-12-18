<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryItem extends Model
{
    use FlushesPublicCache;

    protected $fillable = ['gallery_category_id', 'title', 'image', 'thumbnail', 'taken_at', 'show_on_home', 'sort_order'];

    protected function casts(): array
    {
        return ['taken_at' => 'date', 'show_on_home' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    /** Data untuk lightbox Alpine. */
    public function toLightbox(): array
    {
        return [
            'title' => $this->title,
            'category' => $this->category?->name,
            'date' => tanggal($this->taken_at),
            'image' => media_url($this->image),
            'tone' => $this->id % 4,
        ];
    }
}
