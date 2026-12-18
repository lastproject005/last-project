<?php

namespace App\Enums;

/**
 * Status pendaftaran (PRD bagian 9). Hanya admin yang memindahkan status,
 * kecuali Kirim Pendaftaran (pendaftar) dan tolak otomatis (scheduler).
 */
enum RegistrationStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case Verifying = 'verifying';
    case NeedsRevision = 'needs_revision';
    case Verified = 'verified';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case ReRegistered = 're_registered';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Submitted => 'Pendaftaran Terkirim',
            self::Verifying => 'Menunggu Verifikasi',
            self::NeedsRevision => 'Perlu Perbaikan Berkas',
            self::Verified => 'Berkas Terverifikasi',
            self::Accepted => 'Diterima',
            self::Rejected => 'Belum Dapat Diterima',
            self::ReRegistered => 'Daftar Ulang Selesai',
        };
    }

    /** Judul kartu di halaman Cek Status (sesuai desain). */
    public function cardTitle(): string
    {
        return match ($this) {
            self::Accepted => 'Selamat, Anda Diterima!',
            default => $this->label(),
        };
    }

    /** Tema warna: dipakai kartu status dan badge admin. */
    public function tone(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Submitted, self::Verified => 'blue',
            self::Verifying => 'yellow',
            self::NeedsRevision => 'orange',
            self::Accepted, self::ReRegistered => 'green',
            self::Rejected => 'red',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Submitted => 'send',
            self::Verifying => 'clock',
            self::NeedsRevision => 'alert-triangle',
            self::Verified => 'check-circle',
            self::Accepted => 'star',
            self::ReRegistered => 'badge-check',
            self::Rejected => 'x-circle',
            self::Draft => 'file-text',
        };
    }

    /** Transisi yang diizinkan (diagram status PRD 9). */
    public function canTransitionTo(self $to): bool
    {
        return in_array($to, match ($this) {
            self::Draft => [self::Submitted],
            self::Submitted => [self::Verifying],
            self::Verifying => [self::NeedsRevision, self::Verified],
            self::NeedsRevision => [self::Verifying, self::Rejected],
            self::Verified => [self::Accepted, self::Rejected],
            self::Accepted => [self::ReRegistered],
            self::Rejected, self::ReRegistered => [],
        }, true);
    }

    /** @return array<string,string> */
    public static function options(bool $withDraft = false): array
    {
        $out = [];
        foreach (self::cases() as $c) {
            if (! $withDraft && $c === self::Draft) {
                continue;
            }
            $out[$c->value] = $c->label();
        }

        return $out;
    }
}
