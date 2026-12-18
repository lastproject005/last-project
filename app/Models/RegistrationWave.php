<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegistrationWave extends Model
{
    use FlushesPublicCache;

    protected $fillable = [
        'academic_year_id', 'name', 'opens_at', 'closes_at', 'announcement_date',
        're_registration_deadline', 'classes_start_date', 'quota', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'opens_at' => 'date', 'closes_at' => 'date', 'announcement_date' => 'date',
            're_registration_deadline' => 'date', 'classes_start_date' => 'date', 'is_active' => 'boolean',
        ];
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function scopeOpen(Builder $q): Builder
    {
        $today = now()->toDateString();

        return $q->where('is_active', true)->whereDate('opens_at', '<=', $today)->whereDate('closes_at', '>=', $today);
    }

    /** Gelombang yang sedang dibuka hari ini (FR-F02). */
    public static function current(): ?self
    {
        return static::open()->with('academicYear')->orderBy('opens_at')->first();
    }

    /** Gelombang berikutnya yang belum dibuka. */
    public static function next(): ?self
    {
        return static::where('is_active', true)->whereDate('opens_at', '>', now()->toDateString())->orderBy('opens_at')->first();
    }

    public function isOpen(): bool
    {
        return $this->is_active && now()->startOfDay()->betweenIncluded($this->opens_at, $this->closes_at);
    }

    /** selesai | dibuka | akan_datang — dihitung dari tanggal hari ini (FR-H02). */
    public function phase(): string
    {
        $today = now()->startOfDay();
        if ($today->gt($this->closes_at)) {
            return 'selesai';
        }

        return $today->lt($this->opens_at) ? 'akan_datang' : 'dibuka';
    }

    public function rangeLabel(string $fmt = 'j M Y'): string
    {
        return tanggal($this->opens_at, $fmt).' – '.tanggal($this->closes_at, $fmt);
    }
}
