<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use FlushesPublicCache;

    protected $fillable = [
        'name', 'program_id', 'graduation_year', 'title', 'quote', 'rating', 'platform',
        'video_url', 'thumbnail', 'view_count', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }

    public function platformLabel(): string
    {
        return $this->platform === 'instagram' ? 'Instagram' : 'YouTube';
    }

    /** URL embed iframe dari tautan YouTube / Instagram. */
    public function embedUrl(): ?string
    {
        $url = trim((string) $this->video_url);
        // Semua bentuk tautan YouTube: watch?v=, watch?si=..&v=, youtu.be/, shorts/, live/, embed/, m.youtube.com
        if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:embed/|shorts/|live/|v/)|[?&]v=)([\w-]{11})~', $url, $m)) {
            // autoplay=1: video langsung berputar saat kartu diklik (klik pengguna mengizinkan suara)
            return "https://www.youtube.com/embed/{$m[1]}?autoplay=1&playsinline=1&rel=0&modestbranding=1";
        }
        if (preg_match('~instagram\.com/(?:[\w.]+/)?(?:reels?|p|tv)/([\w-]+)~', $url, $m)) {
            return "https://www.instagram.com/reel/{$m[1]}/embed/";
        }

        return null;
    }

    public function toModal(): array
    {
        return [
            'name' => $this->name,
            'initials' => $this->initials(),
            'title' => $this->title,
            'quote' => $this->quote,
            'platform' => $this->platformLabel(),
            'views' => number_format($this->view_count, 0, ',', '.'),
            'program' => $this->program ? 'Alumni '.$this->program->fullName() : 'Alumni PKBM MESRA',
            'year' => $this->graduation_year ? 'Lulusan '.$this->graduation_year : '',
            'url' => $this->video_url,
            'embed' => $this->embedUrl(),
            'portrait' => $this->platform === 'instagram' || str_contains((string) $this->video_url, '/shorts/'),
        ];
    }
}
