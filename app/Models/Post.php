<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    use FlushesPublicCache;

    protected $fillable = [
        'post_category_id', 'user_id', 'title', 'slug', 'excerpt', 'body', 'cover_image',
        'reading_minutes', 'is_featured', 'status', 'published_at', 'view_count',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'published_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (self $p) {
            if (! $p->slug) {
                $base = Str::slug(Str::limit($p->title, 80, ''));
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $p->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $p->slug = $slug;
            }
            // FR-B06: waktu baca = jumlah kata ÷ 200, dibulatkan ke atas
            $words = str_word_count(strip_tags((string) $p->body));
            $p->reading_minutes = max(1, (int) ceil($words / 200));
            if (! $p->excerpt) {
                $p->excerpt = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $p->body))), 160);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published')->where('published_at', '<=', now());
    }

    public function authorName(): string
    {
        return 'Admin PKBM MESRA';
    }
}
