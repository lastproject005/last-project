<?php

namespace App\Models;

use App\Enums\DocumentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistrationDocument extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['type' => DocumentType::class, 'uploaded_at' => 'datetime'];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }

    public function sizeLabel(): string
    {
        return $this->size_kb >= 1024 ? number_format($this->size_kb / 1024, 1, ',', '.').' MB' : $this->size_kb.' KB';
    }

    /** Ringkasan aman untuk JSON unggah (tanpa path privat). */
    public function toUploadArray(): array
    {
        return [
            'uploaded' => true,
            'name' => $this->original_name,
            'size' => $this->sizeLabel(),
            'is_image' => $this->isImage(),
            'review_status' => $this->review_status,
        ];
    }
}
