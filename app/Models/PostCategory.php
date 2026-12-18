<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PostCategory extends Model
{
    use FlushesPublicCache;

    public const COLORS = ['biru' => 'Biru', 'kuning' => 'Kuning', 'navy' => 'Navy', 'biru_muda' => 'Biru Muda', 'hijau' => 'Hijau'];

    public const ICONS = ['file-text' => 'Dokumen', 'graduation-cap' => 'Toga', 'calendar' => 'Kalender', 'lightbulb' => 'Lampu', 'camera' => 'Kamera', 'megaphone' => 'Pengeras suara'];

    protected $fillable = ['name', 'slug', 'color', 'icon', 'sort_order'];

    protected static function booted(): void
    {
        static::saving(fn (self $c) => $c->slug = $c->slug ?: Str::slug($c->name));
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /** Kelas warna kartu artikel sesuai kategori (FR-B01). */
    public function theme(): array
    {
        return match ($this->color) {
            'kuning' => ['bg' => 'bg-accent', 'circle' => 'bg-white', 'icon' => 'text-navy', 'title' => 'text-navy', 'meta' => 'text-navy/70', 'badge' => 'bg-navy text-white'],
            'navy' => ['bg' => 'bg-navy', 'circle' => 'bg-primary', 'icon' => 'text-accent', 'title' => 'text-white', 'meta' => 'text-white/70', 'badge' => 'bg-accent text-navy'],
            'biru_muda' => ['bg' => 'bg-[#DCE6FF]', 'circle' => 'bg-white', 'icon' => 'text-primary', 'title' => 'text-navy', 'meta' => 'text-navy/70', 'badge' => 'bg-navy text-white'],
            'hijau' => ['bg' => 'bg-[#1FCB3A]', 'circle' => 'bg-accent', 'icon' => 'text-white', 'title' => 'text-white', 'meta' => 'text-white/80', 'badge' => 'bg-white text-[#16A34A]'],
            default => ['bg' => 'bg-primary', 'circle' => 'bg-accent', 'icon' => 'text-white', 'title' => 'text-white', 'meta' => 'text-white/75', 'badge' => 'bg-accent text-navy'],
        };
    }
}
