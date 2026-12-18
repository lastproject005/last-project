<?php

namespace App\Models;

use App\Casts\Terenkripsi;
use App\Enums\RegistrationStatus;
use App\Support\Kripto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/** Pusat data pendaftar (PRD 12.1). Data ortu & riwayat sekolah ada di tabel anak. */
class Registration extends Model
{
    use SoftDeletes;

    /** Kolom isian formulir yang boleh diisi pendaftar. */
    public const FORM_COLUMNS = [
        'nik', 'kk_number', 'full_name', 'nickname', 'gender', 'birth_place', 'birth_date', 'religion', 'citizenship',
        'child_order', 'siblings_total', 'sibling_count', 'step_siblings', 'adopted_siblings', 'orphan_status',
        'daily_language', 'blood_type', 'address', 'phone', 'living_with', 'distance_km', 'height_cm', 'weight_kg',
        'illness', 'physical_abnormality', 'physical_skill', 'hobby', 'ambition', 'art', 'sport',
        'current_activity', 'activity_started_at', 'institution_name', 'institution_address',
        'social_facebook', 'social_instagram', 'social_tiktok', 'signed_place', 'signed_date', 'signer_name',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => RegistrationStatus::class,
            'birth_date' => 'date', 'activity_started_at' => 'date', 'signed_date' => 'date', 'revision_deadline' => 'date',
            'statement_agreed_at' => 'datetime', 'submitted_at' => 'datetime', 'verification_started_at' => 'datetime',
            'verified_at' => 'datetime', 'announced_at' => 'datetime', 're_registered_at' => 'datetime',
            'distance_km' => 'decimal:2', 'height_cm' => 'decimal:1', 'weight_kg' => 'decimal:1',
            // Data pribadi terenkripsi di database (lihat App\Support\Kripto)
            'nik' => Terenkripsi::class, 'kk_number' => Terenkripsi::class, 'address' => Terenkripsi::class,
            'phone' => Terenkripsi::class, 'illness' => Terenkripsi::class, 'physical_abnormality' => Terenkripsi::class,
            'institution_address' => Terenkripsi::class, 'social_facebook' => Terenkripsi::class,
            'social_instagram' => Terenkripsi::class, 'social_tiktok' => Terenkripsi::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $r) {
            $r->uuid ??= (string) Str::uuid();
        });
        // Indeks buta NIK: mencari NIK tanpa menyimpan NIK asli.
        static::saving(function (self $r) {
            $r->nik_hash = Kripto::indeks($r->nik);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function wave(): BelongsTo
    {
        return $this->belongsTo(RegistrationWave::class, 'registration_wave_id');
    }

    public function school(): HasOne
    {
        return $this->hasOne(RegistrationSchool::class);
    }

    public function parents(): HasMany
    {
        return $this->hasMany(RegistrationParent::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(RegistrationDocument::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(RegistrationStatusLog::class)->latest('id');
    }

    public function scopeSubmitted(Builder $q): Builder
    {
        return $q->where('status', '!=', RegistrationStatus::Draft->value);
    }

    /** Satu NIK satu pendaftaran aktif per gelombang (PRD 14); yang ditolak boleh mendaftar lagi. */
    public static function nikTerdaftar(?string $nik, ?int $waveId): bool
    {
        return $nik && static::where('nik_hash', Kripto::indeks($nik))->where('registration_wave_id', $waveId)
            ->whereNotIn('status', [RegistrationStatus::Draft->value, RegistrationStatus::Rejected->value])->exists();
    }

    public function parent(string $type): ?RegistrationParent
    {
        return $this->parents->firstWhere('type', $type);
    }

    public function document(string $type): ?RegistrationDocument
    {
        return $this->documents->first(fn (RegistrationDocument $d) => $d->type->value === $type);
    }

    /** Data bersarang untuk mengisi ulang formulir & ringkasan: kolom utama + parents.{tipe}.* + school.* */
    public function formData(): array
    {
        $data = [];
        foreach (self::FORM_COLUMNS as $col) {
            $v = $this->getAttribute($col);
            $data[$col] = $v instanceof \DateTimeInterface ? $v->format('Y-m-d') : $v;
        }
        $data['school'] = $this->school ? collect($this->school->attributesToArray())
            ->map(fn ($v, $k) => in_array($k, ['transfer_accepted_date', 'accepted_date', 'left_date']) && $v ? substr($v, 0, 10) : $v)
            ->all() : [];
        foreach (['ayah', 'ibu', 'wali'] as $t) {
            $p = $this->parent($t);
            $data['parents'][$t] = $p ? array_merge($p->attributesToArray(), [
                'birth_date' => $p->birth_date?->format('Y-m-d'),
                'is_alive' => is_null($p->is_alive) ? null : (string) (int) $p->is_alive,
            ]) : [];
        }

        return $data;
    }

    /** Dokumen wajib yang sudah terunggah. */
    public function uploadedCount(): int
    {
        $req = collect($this->program->documentTypes())->map->value;

        return $this->documents->filter(fn (RegistrationDocument $d) => $req->contains($d->type->value))->count();
    }

    public function documentsComplete(): bool
    {
        return $this->uploadedCount() === count($this->program->documentTypes());
    }

    /** Batas unggah ulang sudah lewat, walaupun scheduler harian belum berjalan. */
    public function batasPerbaikanLewat(): bool
    {
        return $this->revision_deadline !== null && $this->revision_deadline->copy()->endOfDay()->isPast();
    }

    public function revisionDocuments()
    {
        return $this->documents->where('review_status', 'revision');
    }

    public function initials(): string
    {
        return collect(explode(' ', (string) $this->full_name))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: '?';
    }

    public function ageOn(?\DateTimeInterface $date = null): ?int
    {
        return $this->birth_date ? (int) $this->birth_date->diffInYears($date ?? now()) : null;
    }
}
