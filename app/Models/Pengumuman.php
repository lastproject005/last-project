<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Pengumuman situs: kegiatan, libur, informasi. Bisa dikirim sebagai notifikasi ke semua perangkat. */
class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $guarded = ['id'];

    public const KATEGORI = [
        'kegiatan' => ['Kegiatan', 'calendar', 'bg-primary-100 text-primary'],
        'libur' => ['Libur', 'sun', 'bg-accent-100 text-[#8A6100]'],
        'info' => ['Informasi', 'info', 'bg-success-100 text-success-dark'],
        'penting' => ['Penting', 'alert-triangle', 'bg-danger-50 text-danger'],
    ];

    protected function casts(): array
    {
        return ['terbit' => 'boolean', 'dikirim_at' => 'datetime'];
    }

    public function scopeTerbit(Builder $q): Builder
    {
        return $q->where('terbit', true)->latest('id');
    }

    public function label(): string
    {
        return self::KATEGORI[$this->kategori][0] ?? 'Informasi';
    }

    public function ikon(): string
    {
        return self::KATEGORI[$this->kategori][1] ?? 'info';
    }

    public function warna(): string
    {
        return self::KATEGORI[$this->kategori][2] ?? self::KATEGORI['info'][2];
    }

    public function url(): string
    {
        return $this->tautan ?: route('public.pengumuman').'#p-'.$this->id;
    }

    /** Data ringkas untuk lonceng notifikasi & payload push. */
    public function ringkas(): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'isi' => \Illuminate\Support\Str::limit($this->isi, 160),
            'kategori' => $this->label(),
            'kode' => $this->kategori,
            'url' => $this->url(),
            'waktu' => $this->created_at?->locale('id')->diffForHumans(),
        ];
    }
}
