<?php

namespace App\Models;

use App\Enums\DocumentType;
use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    use FlushesPublicCache;

    protected $fillable = [
        'code', 'slug', 'name', 'level_label', 'short_description', 'description', 'study_duration', 'method',
        'facilities', 'requirements', 'required_documents', 'photo_background', 'theme_color', 'image',
        'whatsapp_group_url', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array', 'requirements' => 'array', 'required_documents' => 'array', 'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** "Paket A (Setara SD)" */
    public function fullName(): string
    {
        return "{$this->name} ({$this->level_label})";
    }

    /** Kunci formulir di config/spmb.php: Paket A memakai "a", Paket B & C memakai "bc". */
    public function formKey(): string
    {
        return $this->code === 'A' ? 'a' : 'bc';
    }

    public function formSections(): array
    {
        return config('spmb.formulir.'.$this->formKey());
    }

    /** @return DocumentType[] */
    public function documentTypes(): array
    {
        $types = $this->required_documents ?: ($this->code === 'A' ? ['akta', 'kk', 'foto'] : ['akta', 'kk', 'foto', 'ijazah']);

        return array_values(array_filter(array_map(fn ($t) => DocumentType::tryFrom($t), $types)));
    }

    /** Tema visual per paket (PRD 6 — warna per paket). */
    public function theme(): array
    {
        return match ($this->code) {
            'A' => ['header' => 'bg-primary-100', 'title' => 'text-navy', 'sub' => 'text-navy', 'letter' => 'text-primary/10', 'icon' => 'book-open',
                'badge' => 'bg-accent text-navy', 'dot' => 'bg-primary', 'text' => 'text-primary', 'num' => 'text-primary', 'button' => 'btn-primary', 'solid' => 'bg-primary'],
            'B' => ['header' => 'bg-primary', 'title' => 'text-white', 'sub' => 'text-white', 'letter' => 'text-white/10', 'icon' => 'school',
                'badge' => 'bg-accent text-navy', 'dot' => 'bg-primary', 'text' => 'text-primary', 'num' => 'text-primary', 'button' => 'btn-primary', 'solid' => 'bg-primary'],
            default => ['header' => 'bg-accent', 'title' => 'text-navy', 'sub' => 'text-navy', 'letter' => 'text-[#C99700]/45', 'icon' => 'graduation-cap',
                'badge' => 'bg-white text-navy', 'dot' => 'bg-accent', 'text' => 'text-[#B8860B]', 'num' => 'text-[#D97706]', 'button' => 'btn-accent', 'solid' => 'bg-accent'],
        };
    }
}
